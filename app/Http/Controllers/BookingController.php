<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Jobs\SendWhatsAppNotification;
use App\Models\Booking;
use App\Models\Field;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    /**
     * Form booking — pilih tanggal & slot jam.
     */
    public function create(Request $request, Field $field): View
    {
        $date = $request->query('date', now()->toDateString());

        // Pastikan lapangan aktif
        abort_if($field->status !== 'active', 404, 'Lapangan tidak tersedia.');

        $field->load('prices', 'photos');
        $slots = $this->bookingService->getAvailableSlots($field, $date);

        // Harga untuk tanggal yang dipilih
        $pricePerHour = $field->getPriceForDate($date);

        return view('booking.create', [
            'field'        => $field,
            'slots'        => $slots['all'],
            'date'         => $date,
            'pricePerHour' => $pricePerHour,
            'minDate'      => now()->toDateString(),
            'maxDate'      => now()->addDays(30)->toDateString(),
        ]);
    }

    /**
     * Simpan booking baru — dilindungi DB transaction + lock.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $field = Field::findOrFail($validated['field_id']);

        // Urutkan slot agar berurutan
        $slots = collect($validated['slots'])->sort()->values();

        // Validasi: slot harus berurutan (contiguous)
        for ($i = 1; $i < $slots->count(); $i++) {
            if ($slots[$i] - $slots[$i - 1] !== 1) {
                return back()->withInput()->withErrors([
                    'slots' => 'Slot waktu yang dipilih harus berurutan.',
                ]);
            }
        }

        $startHour     = $slots->first();
        $endHour       = $slots->last() + 1;
        $startTime     = sprintf('%02d:00', $startHour);
        $endTime       = sprintf('%02d:00', $endHour);
        $durationHours = $slots->count();
        $pricePerHour  = $field->getPriceForDate($validated['date']);
        $totalPrice    = $pricePerHour * $durationHours;

        try {
            $booking = DB::transaction(function () use ($field, $validated, $startTime, $endTime, $durationHours, $pricePerHour, $totalPrice) {
                // Cek konflik dengan lock — mencegah race condition
                if ($this->bookingService->hasConflict($field, $validated['date'], $startTime, $endTime)) {
                    throw new \Exception('Slot yang dipilih sudah tidak tersedia.');
                }

                return Booking::create([
                    'user_id'        => auth()->id(),
                    'field_id'       => $field->id,
                    'booking_date'   => $validated['date'],
                    'start_time'     => $startTime,
                    'end_time'       => $endTime,
                    'duration_hours' => $durationHours,
                    'price_per_hour' => $pricePerHour,
                    'total_price'    => $totalPrice,
                    'status'         => Booking::STATUS_PENDING_PAYMENT,
                    'notes'          => $validated['notes'] ?? null,
                ]);
            });
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['slots' => $e->getMessage()]);
        }

        // Dispatch notifikasi WA
        SendWhatsAppNotification::dispatch($booking, 'booking_created');

        return redirect()
            ->route('booking.show', $booking)
            ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');
    }

    /**
     * Detail booking.
     */
    public function show(Booking $booking): View
    {
        // Pastikan user hanya bisa lihat booking miliknya (kecuali admin)
        if (! auth()->user()->isAdmin() && $booking->user_id !== auth()->id()) {
            abort(403);
        }

        $booking->load('field.photos', 'user');

        return view('booking.show', compact('booking'));
    }

    /**
     * Batalkan booking.
     * User: hanya bisa batalkan booking pending_payment miliknya.
     * Admin: bisa batalkan booking status apapun.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $user = auth()->user();

        // Cek kepemilikan
        if (! $user->isAdmin() && $booking->user_id !== $user->id) {
            abort(403);
        }

        // User biasa hanya bisa batalkan pending_payment
        if (! $user->isAdmin() && $booking->status !== Booking::STATUS_PENDING_PAYMENT) {
            return back()->with('error', 'Booking ini tidak dapat dibatalkan.');
        }

        // Tidak bisa batalkan yang sudah cancelled/completed
        if (in_array($booking->status, [Booking::STATUS_CANCELLED, Booking::STATUS_COMPLETED])) {
            return back()->with('error', 'Booking ini sudah ' . ($booking->status === Booking::STATUS_CANCELLED ? 'dibatalkan' : 'selesai') . '.');
        }

        $reason = $request->input('cancel_reason', 'Dibatalkan oleh ' . ($user->isAdmin() ? 'admin' : 'user'));

        $booking->update([
            'status'        => Booking::STATUS_CANCELLED,
            'cancelled_at'  => now(),
            'cancel_reason' => $reason,
        ]);

        SendWhatsAppNotification::dispatch($booking, 'booking_cancelled_admin', $reason);

        return redirect()
            ->route('booking.show', $booking)
            ->with('success', 'Booking berhasil dibatalkan.');
    }
}
