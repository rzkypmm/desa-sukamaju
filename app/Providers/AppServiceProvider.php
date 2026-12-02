<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use App\Http\OtpRateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Daftarkan rate limiter OTP
        RateLimiter::for('otp', OtpRateLimiter::limiter(...));

        // Daftarkan rate limiter pembuatan antrean live chat (10 request per 1 menit per IP)
        RateLimiter::for('livechat', function ($request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(10)->by($request->ip());
        });

        // Rate limiter longgar untuk polling status & pengiriman pesan realtime live chat (180 request per 1 menit per IP)
        RateLimiter::for('livechat-poll', function ($request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(180)->by($request->ip());
        });

        // Daftarkan rate limiter submission (10 request per 1 menit per IP)
        RateLimiter::for('submission', function ($request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(10)->by($request->ip());
        });

        // Auto-cleanup stale public/hot: Solusi otomatis saat Ctrl+C di terminal
        // Hanya bersihkan jika file hot sudah berumur > 5 detik (menghindari terhapus saat Vite baru booting)
        // dan port server Vite benar-benar tidak merespons.
        $hotFile = public_path('hot');
        if (file_exists($hotFile)) {
            if ((time() - filemtime($hotFile)) > 5) {
                $hotUrl = trim(@file_get_contents($hotFile));
                $parts  = parse_url($hotUrl);
                $host   = $parts['host'] ?? '127.0.0.1';
                $port   = (int) ($parts['port'] ?? 5173);

                $socket = @fsockopen($host, $port, $errno, $errstr, 0.3);
                if (is_resource($socket)) {
                    fclose($socket);
                } else {
                    @unlink($hotFile);
                }
            }
        }
    }
}
