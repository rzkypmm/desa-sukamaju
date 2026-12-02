<?php

namespace App\Http;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;

class OtpRateLimiter
{
    /**
     * Membatasi jumlah request OTP per IP dalam jendela waktu tertentu.
     * Digunakan untuk:
     *   - sendOtp (register)
     *   - verifyOtp (register)
     *   - resendOtp (register)
     *   - sendForgotOtp (forgot-password)
     *   - verifyForgotOtp (forgot-password)
     *   - resendForgotOtp (forgot-password)
     *
     * Batas: 5 request per 1 menit per IP.
     * Lebih ketat dari umum agar mencegah brute-force OTP 5 digit.
     */
    public static function limiter(Request $request): Limit
    {
        $key = 'otp.' . $request->ip();

        return Limit::perMinute(5)->by($key);
    }

    /**
     * Cek rate limit secara manual (bisa dipanggil di controller).
     * Mengembalikan true jika masih diperbolehkan, false jika sudah melampaui batas.
     */
    public static function check(string $ip): bool
    {
        $key = 'otp.' . $ip;
        $attempts = RateLimiter::attempts($key);
        $limit = 5 * 60; // 5 per menit dalam hitungan detik... bukan, kita pakai perMinute

        // Limit::perMinute(5) → maxAttempts = 5, decay = 60 detik
        // RateLimiter::tooMany akan return true kalau melebihi.
        return ! RateLimiter::tooMany($key, 5);
    }

    /**
     * Increment counter manual (dipakai setelah OTP terkirim / verifikasi gagal).
     */
    public static function hit(string $ip): void
    {
        $key = 'otp.' . $ip;
        RateLimiter::hit($key, 60);
    }

    /**
     * Reset counter (dipakai setelah OTP berhasil verifikasi).
     */
    public static function clear(string $ip): void
    {
        RateLimiter::clear('otp.' . $ip);
    }
}
