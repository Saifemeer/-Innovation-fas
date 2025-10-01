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
      // Yahan tumhare middleware aliases register karo
        $middleware->alias([
          
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class, // tumhara custom
            'admin' => \App\Http\Middleware\AdminMiddleware::class, // tumhara custom
             // 🛑 FIX: Naya alias add kiya gaya hai
            'redirect.admin' => \App\Http\Middleware\RedirectIfAdmin::class, 
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
