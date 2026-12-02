<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * CitizenGuest
 * Mencegah warga yang sudah login mengakses halaman login/register lagi.
 * Jika sudah login → redirect ke citizen.dashboard
 */
class CitizenGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Session::has('citizen_logged_in')) {
            return redirect()->route('citizen.dashboard');
        }

        // Pastikan halaman login juga tidak bisa di-back setelah logout
        $response = $next($request);

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}
