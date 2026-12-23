<?php

use Illuminate\Foundation\Application;
use Spatie\Permission\Middleware\RoleMiddleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role'                  => RoleMiddleware::class,                        // roles de Spatie
            'stateful'              => EnsureFrontendRequestsAreStateful::class,
            'debe.cambiar.password' => \App\Http\Middleware\DebeCambiarPassword::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);

        // Quien tiene contraseña temporal no puede navegar hasta cambiarla
        $middleware->web(append: [\App\Http\Middleware\DebeCambiarPassword::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();