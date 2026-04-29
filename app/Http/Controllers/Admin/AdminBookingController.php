<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsAppNotification;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    /**
     * Daftar semua booking (untuk admin).
     */
    public function index(): View
    {
        $bookings = Booking::with('user', 'field')
            ->latest()
            ->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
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
        // Set payment deadline baru: now + 2 jam agar user punya waktu untuk upload ulang
        $booking->update([
            'status'           => Booking::STATUS_PENDING_PAYMENT,
            'payment_deadline' => now()->addHours(2),
        ]);

        SendWhatsAppNotification::dispatch($booking, 'payment_rejected', $request->rejection_reason);

        return back()->with('success', 'Pembayaran berhasil ditolak.');
    }
}
