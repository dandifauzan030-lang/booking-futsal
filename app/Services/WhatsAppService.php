<?php

namespace App\Services;

use App\Models\WhatsappLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Kirim pesan WhatsApp menggunakan Fonnte API.
     * Mengembalikan true jika sukses, false jika gagal.
     */
    public function send(string $phone, string $message, ?int $bookingId = null): bool
    {
        // Catat attempt baru di log
        $log = WhatsappLog::create([
            'booking_id'      => $bookingId,
            'recipient_phone' => $phone,
            'message'         => $message,
            'status'          => 'pending',
            'attempts'        => 1, // Akan di-increment jika retry
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => env('WA_API_TOKEN')
            ])
            ->timeout(15)
            ->post(env('WA_API_URL', 'https://api.fonnte.com/send'), [
                'target'  => $phone,
                'message' => $message,
            ]);

            if ($response->successful() && isset($response->json()['status']) && $response->json()['status'] == true) {
                $log->update([
                    'status'  => 'sent',
                    'sent_at' => now(),
                ]);
                return true;
            }

            // API merespon dengan error / false status
            $errorMsg = $response->body();
            $log->update([
                'status'        => 'failed',
                'error_message' => 'Fonnte Error: ' . $errorMsg,
            ]);
            Log::error("Fonnte API Error: {$errorMsg}");
            
            return false;

        } catch (\Exception $e) {
            // Error koneksi / timeout
            $log->update([
                'status'        => 'failed',
                'error_message' => 'Exception: ' . $e->getMessage(),
            ]);
            Log::error("WhatsAppService Exception: " . $e->getMessage());
            
            return false;
        }
    }
}
