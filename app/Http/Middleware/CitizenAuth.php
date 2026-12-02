<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * CitizenAuth
 * Melindungi route yang membutuhkan login warga.
 * Jika belum login → redirect ke citizen.login
 */
class CitizenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Session::has('citizen_logged_in')) {
            return redirect()->route('citizen.login')
                ->with('info', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        // Cegah tombol back browser setelah login membuka halaman terproteksi
        $response = $next($request);

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}
