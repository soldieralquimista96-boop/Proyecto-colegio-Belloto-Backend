<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// 🧩 Importamos los middleware necesarios
use Illuminate\Http\Middleware\HandleCors;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use App\Http\Middleware\RolAdminProfesor; // 👈 importante importar tu middleware

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // 🔹 Reemplaza el Authenticate original (para respuestas JSON limpias)
        $middleware->replace(
            \Illuminate\Auth\Middleware\Authenticate::class,
            \App\Http\Middleware\JsonAuthenticate::class
        );

        // 🔹 Alias para middleware de roles
        $middleware->alias([
            'rol.admin' => RolAdminProfesor::class,
        ]);

        // 🔹 Activamos SANCTUM + CORS para las rutas API
        $middleware->api(prepend: [
            EnsureFrontendRequestsAreStateful::class,
            HandleCors::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Aquí puedes manejar excepciones globales si lo necesitas
    })
    ->create();
 