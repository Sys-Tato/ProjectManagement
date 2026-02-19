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
    ->withMiddleware(function (Middleware $middleware): void {
        // Ensure web middleware is applied - includes sessions and CSRF
        $middleware->web(append: [
            // Additional web middleware can be added here if needed
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
