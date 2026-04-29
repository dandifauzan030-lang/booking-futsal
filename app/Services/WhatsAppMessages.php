<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;

class WhatsAppMessages
{
    public static function bookingCreated(Booking $booking): string
    {
        return sprintf(
            "Halo %s!\n\nBooking Anda telah dibuat.\n\nKode: %s\nLapangan: %s\nTanggal: %s\nJam: %s - %s\nTotal: Rp %s\n\nSilakan lakukan pembayaran sebelum %s.\n\nTerima kasih! ⚽",
            $booking->user->name,
            $booking->booking_code,
            $booking->field->name,
            Carbon::parse($booking->booking_date)->format('d M Y'),
            $booking->start_time,
            $booking->end_time,
            number_format((float) $booking->total_price, 0, ',', '.'),
            Carbon::parse($booking->payment_deadline)->format('d M Y H:i')
        );
    }

    public static function paymentReceived(Booking $booking): string
    {
        return sprintf(
            "Halo %s,\n\nBukti pembayaran untuk booking %s telah kami terima dan sedang menunggu konfirmasi admin.\n\nKami akan segera menginformasikan status selanjutnya. Terima kasih! ⏳",
            $booking->user->name,
            $booking->booking_code
        );
    }

    public static function bookingConfirmed(Booking $booking): string
    {
        return sprintf(
            "Halo %s! ✅\n\nPembayaran untuk booking Anda telah DIKONFIRMASI.\n\nKode: %s\nLapangan: %s\nTanggal: %s\nJam: %s - %s\n\nSelamat bermain dan sampai jumpa di lapangan! ⚽",
            $booking->user->name,
            $booking->booking_code,
            $booking->field->name,
            Carbon::parse($booking->booking_date)->format('d M Y'),
            $booking->start_time,
            $booking->end_time
        );
    }

    public static function paymentRejected(Booking $booking, string $reason): string
    {
        return sprintf(
            "Halo %s,\n\nMohon maaf, pembayaran untuk booking %s DITOLAK.\n\nAlasan: %s\n\nSilakan upload ulang bukti pembayaran yang benar sebelum batas waktu habis.\n\nTerima kasih.",
            $booking->user->name,
            $booking->booking_code,
            $reason
        );
    }

    public static function bookingAutoCancelled(Booking $booking): string
    {
        return sprintf(
            "Halo %s,\n\nBooking %s telah DIBATALKAN otomatis karena melewati batas waktu pembayaran.\n\nSilakan lakukan booking ulang jika Anda masih ingin bermain. ⏰",
            $booking->user->name,
            $booking->booking_code
        );
    }

    public static function bookingCancelledByAdmin(Booking $booking, string $reason): string
    {
        return sprintf(
            "Halo %s,\n\nBooking %s telah DIBATALKAN.\n\nAlasan: %s\n\nJika ada pertanyaan, silakan hubungi admin. Terima kasih.",
            $booking->user->name,
            $booking->booking_code,
            $reason
        );
    }
}
