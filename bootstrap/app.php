<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // 1. Mavjud middleware taxalluslari
        $middleware->alias([
            'resolve.tenant'     => \App\Http\Middleware\ResolveTenant::class,
            'check.subscription' => \App\Http\Middleware\CheckSubscription::class,
        ]);

        // API holatlarini (cookie/session) saqlash uchun
        $middleware->statefulApi(); 

        // 2. CORS xatoligini tuzatish uchun sarlavhalarni shu yerda sozlaymiz:
        $middleware->validateCsrfTokens(except: [
            // agar csrf-dan mustasno yo'llar bo'lsa shu yerda bo'ladi
        ]);

        // Aynan brauzer so'ragan localhost:5174 manziliga ruxsat beramiz va credentials-ni yoqamiz
        $middleware->web(append: [
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();