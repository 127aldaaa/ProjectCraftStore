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
        
        // --- INI BAGIAN PENTINGNYA ---
        // Kita daftarkan middleware 'AdminMiddleware' dengan nama panggilan 'admin.check'
        $middleware->alias([
            'admin.check' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
        // -----------------------------

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();