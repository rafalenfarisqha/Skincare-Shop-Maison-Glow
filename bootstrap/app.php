<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    // ==========================================
    // MENDAFTARKAN MIDDLEWARE MAISON GLOW
    // ==========================================
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([

            // Memeriksa apakah pengguna sudah login
            'login.session' => \App\Http\Middleware\CheckLogin::class,

            // Memeriksa hak akses Admin atau Kasir
            'role.session' => \App\Http\Middleware\CheckRole::class,

        ]);

    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) =>
                $request->is('api/*') || $request->expectsJson(),
        );
    })
    ->create();
