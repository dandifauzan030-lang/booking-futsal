<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Services\WhatsAppMessages;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWhatsAppNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Jumlah percobaan maksimal sebelum job dianggap failed.
     */
    public $tries = 3;

    public function __construct(
        public Booking $booking,
        public string $eventType,
        public ?string $reason = null
    ) {}

    /**
     * Tentukan jeda waktu antar percobaan (backoff) dalam detik.
     * Coba ulang setelah 1 menit, lalu 5 menit, lalu 10 menit.
     */
    public function backoff(): array
    {
        return [60, 300, 600];
    }

    public function handle(WhatsAppService $waService): void
    {
        $this->booking->loadMissing('user', 'field');
        $phone = $this->booking->user->phone;

        // Tentukan isi pesan berdasarkan eventType
        $message = match ($this->eventType) {
            'booking_created'          => WhatsAppMessages::bookingCreated($this->booking),
            'payment_received'         => WhatsAppMessages::paymentReceived($this->booking),
            'booking_confirmed'        => WhatsAppMessages::bookingConfirmed($this->booking),
            'payment_rejected'         => WhatsAppMessages::paymentRejected($this->booking, $this->reason ?? ''),
            'booking_auto_cancelled'   => WhatsAppMessages::bookingAutoCancelled($this->booking),
            'booking_cancelled_admin'  => WhatsAppMessages::bookingCancelledByAdmin($this->booking, $this->reason ?? ''),
            default                    => null,
        };

        if (!$message) {
            Log::warning("WhatsApp Notification: Unknown event type '{$this->eventType}'");
            return;
        }

        // Kirim via Fonnte
        $isSuccess = $waService->send($phone, $message, $this->booking->id);

        if (!$isSuccess) {
            // Lempar exception agar queue tahu bahwa job ini gagal dan perlu di-retry
            throw new \Exception("Gagal mengirim WhatsApp via Fonnte untuk booking {$this->booking->booking_code}");
        }
    }
}
