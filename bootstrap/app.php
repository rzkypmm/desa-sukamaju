<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'citizen.auth'  => \App\Http\Middleware\CitizenAuth::class,
            'citizen.guest' => \App\Http\Middleware\CitizenGuest::class,
            'admin.auth'    => \App\Http\Middleware\AdminAuth::class,
        ]);

        // Global security headers
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // Rate limiter khusus OTP
        $middleware->throttleApi();
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
