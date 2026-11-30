<?php

use App\Http\Middleware\MobileAuthenticate;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetLocaleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectTo(
            guests: '/login',
            users: fn (Request $request) => $request->user()?->getDashboardUrl() ?? route('customer.dashboard'),
        );

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'mobile.auth' => MobileAuthenticate::class,
        ]);

        // Exclude the payment gateway webhook and locale toggle from CSRF
        $middleware->validateCsrfTokens(except: [
            'payment/webhook',
            'locale/toggle',
            'locale',
        ]);

        // Biarkan cookie preferensi UI dibaca langsung tanpa enkripsi session
        $middleware->encryptCookies(except: [
            'sidebar_collapsed',
            'simaul_locale',
        ]);

        $middleware->web(append: [
            SetLocaleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
