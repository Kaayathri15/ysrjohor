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
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
            'throttle.login' => \App\Http\Middleware\ThrottleLoginAttempts::class,
            'security.headers' => \App\Http\Middleware\SecurityHeaders::class,
            'donor.security' => \App\Http\Middleware\DonorSecurity::class,
            'cache.headers' => \App\Http\Middleware\SetCacheHeaders::class,
        ]);
        
        // Apply security headers globally
        $middleware->web(append: [
            \App\Http\Middleware\SecurityHeaders::class,
            \App\Http\Middleware\SetCacheHeaders::class,
            \App\Http\Middleware\ForcePasswordChange::class,
        ]);
        
        // Exclude payment routes from CSRF protection
        $middleware->validateCsrfTokens(except: [
            'payment/return',
            'payment/callback',
            'payment/query-status',
            'payment/refund',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
