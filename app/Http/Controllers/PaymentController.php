<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Jobs\SendWhatsAppNotification;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Halaman upload bukti pembayaran.
     */
    public function show(Booking $booking): View|RedirectResponse
    {
        // Pastikan kepemilikan
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // Hanya bisa bayar jika pending_payment & belum kadaluarsa
        if ($booking->status !== Booking::STATUS_PENDING_PAYMENT) {
            return redirect()->route('booking.show', $booking)
                ->with('error', 'Booking ini tidak memerlukan pembayaran.');
        }

        if ($booking->isPaymentExpired()) {
            return redirect()->route('booking.show', $booking)
                ->with('error', 'Batas waktu pembayaran telah lewat.');
        }

        $booking->load('field', 'payments');

        return view('payment.show', compact('booking'));
    }

    /**
     * Upload bukti pembayaran.
     */
    public function store(StorePaymentRequest $request, Booking $booking): RedirectResponse
    {
        // Pastikan kepemilikan
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status !== Booking::STATUS_PENDING_PAYMENT) {
            return back()->with('error', 'Booking ini tidak memerlukan pembayaran.');
        }

        if ($booking->isPaymentExpired()) {
            return back()->with('error', 'Batas waktu pembayaran telah lewat.');
        }

        $paymentMethod = $request->input('payment_method', 'transfer');

        if ($paymentMethod === 'cash') {
            Payment::create([
                'booking_id'  => $booking->id,
                'proof_image' => 'CASH',
                'status'      => Payment::STATUS_PENDING,
            ]);
        } else {
            // Upload file
            $path = Storage::disk('public')->putFile('payments', $request->file('proof_image'));

            // Simpan payment
            Payment::create([
                'booking_id'  => $booking->id,
                'proof_image' => $path,
                'status'      => Payment::STATUS_PENDING,
            ]);
        }

        // Update status booking
        $booking->update([
            'status' => Booking::STATUS_PENDING_CONFIRMATION,
        ]);

        SendWhatsAppNotification::dispatch($booking, 'payment_received');

        return redirect()
            ->route('booking.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diupload! Menunggu konfirmasi admin.');
    }
}
