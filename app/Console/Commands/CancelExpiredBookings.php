<?php

namespace App\Console\Commands;

use App\Jobs\SendWhatsAppNotification;
use App\Models\Booking;
use Illuminate\Console\Command;

class CancelExpiredBookings extends Command
{
    protected $signature = 'bookings:cancel-expired';

    protected $description = 'Batalkan booking yang melewati batas waktu pembayaran';

    public function handle(): int
    {
        $expiredBookings = Booking::where('status', Booking::STATUS_PENDING_PAYMENT)
            ->where('payment_deadline', '<', now())
            ->get();

        if ($expiredBookings->isEmpty()) {
            $this->info('Tidak ada booking kadaluarsa.');
            return self::SUCCESS;
        }

        $count = 0;

        /** @var \App\Models\Booking $booking */
        foreach ($expiredBookings as $booking) {
            $booking->update([
                'status'        => Booking::STATUS_CANCELLED,
                'cancelled_at'  => now(),
                'cancel_reason' => 'Otomatis dibatalkan: melewati batas waktu pembayaran',
            ]);

            SendWhatsAppNotification::dispatch($booking, 'booking_auto_cancelled');

            $count++;
        }

        $this->info("Berhasil membatalkan {$count} booking kadaluarsa.");

        return self::SUCCESS;
    }
}
