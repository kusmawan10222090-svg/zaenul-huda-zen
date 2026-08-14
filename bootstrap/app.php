<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Mengecualikan route register dari pengecekan CSRF Token
        $middleware->validateCsrfTokens(except: [
            'register-santri-proses',
            'register-santri-proses/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();