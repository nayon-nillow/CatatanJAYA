<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Percayai reverse proxy Vercel agar Laravel mengenali koneksi HTTPS.
        $middleware->trustProxies(at: '*');

        // Karena aplikasi ini tanpa login dan hanya dipanggil lewat AJAX dari halaman sendiri,
        // kecualikan route POST dari CSRF agar tidak kena error 419 di Vercel.
        $middleware->validateCsrfTokens(except: [
            '/simpan-list',
            '/bersihkan-belum',
            '/bersihkan-sudah',
            '/ubah-status/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
