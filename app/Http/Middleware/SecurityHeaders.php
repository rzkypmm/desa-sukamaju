<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * SecurityHeaders middleware
 * Menambahkan HTTP security headers pada setiap response.
 * Dipasang di bootstrap/app.php sebagai global middleware.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // --- Content Security Policy (CSP) ---
        // Izinkan sumber eksternal yang legitimate: Google Fonts, Font Awesome CDN, dll
        // Sesuaikan dengan dependency proyek Anda.
        $csp = "default-src 'self'; "
            . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; "
            . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; "
            . "img-src 'self' data: https: blob:; "
            . "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com; "
            . "connect-src 'self' https://api.fonnte.com; "
            . "frame-ancestors 'none'; "
            . "form-action 'self'; "
            . "base-uri 'self'; "
            . "upgrade-insecure-requests;";

        $response->headers->set('Content-Security-Policy', $csp);

        // --- X-Content-Type-Options ---
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // --- X-Frame-Options (legacy browser) ---
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // --- X-XSS-Protection (legacy, deprecated tapi masih dipakai browser lama) ---
        $response->headers->set('X-XSS-Protection', '0');

        // --- Referrer-Policy ---
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // --- Permissions-Policy (control browser features) ---
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=(), payment=(), usb=(), magnetometer=(), gyroscope=(), accelerometer=()'
        );

        // --- Cache-Control untuk halaman yang mengandung data sensitif ---
        // Halaman yang sudah di-set middleware sendiri (CitizenAuth) tidak perlu di-override,
        // tapi kita pastikan halaman publik yang mengandung info pribadi juga aman.
        // Tidak di-set secara global karena halaman statis (home, dll) boleh di-cache browser.

        return $response;
    }
}
