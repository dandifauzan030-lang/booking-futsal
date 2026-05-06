<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsAppNotification;
use App\Models\Booking;
use App\Models\Field;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    /**
     * Daftar semua booking (admin) — dengan filter, pencarian, paginasi.
     */
    public function index(Request $request): View
    {
        $query = Booking::with('user', 'field');

        // ── Filter: status ───────────────────────────────────
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // ── Filter: lapangan ─────────────────────────────────
        if ($request->filled('field_id')) {
            $query->where('field_id', $request->field_id);
        }

        // ── Filter: rentang tanggal ──────────────────────────
        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        // ── Pencarian: kode booking atau nama user ───────────
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $bookings = $query->latest()->paginate(20)->withQueryString();
        $fields = Field::where('status', 'active')->orderBy('name')->get();

        return view('admin.bookings.index', compact('bookings', 'fields'));
    }

    /**
     * Detail booking (admin view).
     */
    public function show(Booking $booking): View
    {
        $booking->load('user', 'field', 'payments', 'latestPayment');

        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Konfirmasi pembayaran.
     */
    public function confirmPayment(Booking $booking): RedirectResponse
    {
        if ($booking->status !== Booking::STATUS_PENDING_CONFIRMATION) {
            return back()->with('error', 'Booking tidak dalam status menunggu konfirmasi.');
        }

        $payment = $booking->latestPayment;
        if (!$payment || $payment->status !== Payment::STATUS_PENDING) {
            return back()->with('error', 'Tidak ada pembayaran yang menunggu konfirmasi.');
        }

        // Update payment status
        $payment->update([
            'status'       => Payment::STATUS_APPROVED,
            'confirmed_by' => auth()->id(),
            'confirmed_at' => now(),
        ]);

        // Update booking status
        $booking->update([
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        SendWhatsAppNotification::dispatch($booking, 'booking_confirmed');

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    /**
     * Tolak pembayaran.
     */
    public function rejectPayment(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        if ($booking->status !== Booking::STATUS_PENDING_CONFIRMATION) {
            return back()->with('error', 'Booking tidak dalam status menunggu konfirmasi.');
        }

        $payment = $booking->latestPayment;
        if (!$payment || $payment->status !== Payment::STATUS_PENDING) {
            return back()->with('error', 'Tidak ada pembayaran yang menunggu konfirmasi.');
        }

        // Update payment status
        $payment->update([
            'status'           => Payment::STATUS_REJECTED,
            'confirmed_by'     => auth()->id(),
            'confirmed_at'     => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Update booking status (kembali ke pending_payment)
        // Set payment deadline baru: now + 10 menit agar user punya waktu untuk upload ulang
        $booking->update([
            'status'           => Booking::STATUS_PENDING_PAYMENT,
            'payment_deadline' => now()->addMinutes(10),
        ]);

        SendWhatsAppNotification::dispatch($booking, 'payment_rejected', $request->rejection_reason);

        return back()->with('success', 'Pembayaran berhasil ditolak.');
    }

    /**
     * Batalkan booking oleh admin.
     */
    public function cancelBooking(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'cancel_reason' => ['required', 'string', 'max:500'],
        ]);

        if ($booking->status === Booking::STATUS_CANCELLED) {
            return back()->with('error', 'Booking sudah dibatalkan sebelumnya.');
        }

        if ($booking->status === Booking::STATUS_COMPLETED) {
            return back()->with('error', 'Booking yang sudah selesai tidak bisa dibatalkan.');
        }

        $booking->update([
            'status'        => Booking::STATUS_CANCELLED,
            'cancelled_at'  => now(),
            'cancel_reason' => 'Dibatalkan oleh admin: ' . $request->cancel_reason,
        ]);

        SendWhatsAppNotification::dispatch($booking, 'booking_cancelled');

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
