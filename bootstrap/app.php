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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'isAdmin' => \App\Http\Middleware\IsAdmin::class,
            'isUser' => \App\Http\Middleware\IsUser::class,
        ]);

        // Mengatur arah lemparan jika user belum login (Guest)
        $middleware->redirectGuestsTo(function (Request $request) {
            // Jika mencoba akses URL admin, arahkan ke form login admin
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }
            
            // Default: arahkan ke form login user
            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();