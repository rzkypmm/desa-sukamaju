<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    private string $token;
    private string $baseUrl;

    public function __construct()
    {
        $this->token = config('services.fonnte.token');
        $this->baseUrl = config('services.fonnte.base_url', 'https://api.fonnte.com');
    }

    /**
     * Kirim OTP ke nomor WhatsApp.
     *
     * @param string $phone Nomor WhatsApp (format 08xx atau 628xx)
     * @param string $otpCode Kode OTP 6 digit
     * @return bool
     */
    public function sendOtp(string $phone, string $otpCode): bool
    {
        if (empty($this->token)) {
            Log::warning('Fonnte token tidak diatur, OTP tidak dikirim.');
            return false;
        }

        $message = "Kode OTP Portaldesa: {$otpCode}. Kode ini berlaku selama 10 menit.";

        try {
            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => $this->token])
                ->post("{$this->baseUrl}/send", [
                    'target'   => $phone,
                    'message'  => $message,
                ]);

            if ($response->successful()) {
                $body = $response->json();

                // Fonnte return structure:
                // success: {"detail":"success! message in queue","status":true,...}
                // fail:    {"reason":"...","status":false,...}
                if (!empty($body['status'])) {
                    Log::info("OTP berhasil dikirim ke {$phone}");
                    return true;
                }

                Log::warning("Fonnte API gagal mengirim ke {$phone}: " . ($body['reason'] ?? json_encode($body)));
                return false;
            }

            Log::error("Fonnte API gagal: HTTP {$response->status()} — {$response->body()}");
            return false;
        } catch (\Throwable $e) {
            Log::error("Gagal menghubungi Fonnte: {$e->getMessage()}");
            return false;
        }
    }
}
