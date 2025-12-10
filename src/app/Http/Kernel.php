<?php
use App\Http\Middleware\RoleMiddleware;

protected $routeMiddleware = [
    'role' => \App\Http\Middleware\RoleMiddleware::class,
    'token.auth' => \App\Http\Middleware\TokenAuth::class,
];

protected $middlewareGroups = [
    'web' => [
        \App\Http\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ],

    'api' => [
        // 'auth:sanctum', <- только для API Token (Bearer Token)  
        \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class, // <- Только для Cookie-based SPA Auth (Stateful Sanctum)
        'throttle:api',
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ],
];
