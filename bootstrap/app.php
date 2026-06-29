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
        // 1. Alias para middlewares de ruta
        // Estos te permiten usar ->middleware('nombre') en tus rutas
        $middleware->alias([
            'verificar.rol' => \App\Http\Middleware\VerificarRol::class,
            'solo.celular'  => \App\Http\Middleware\SoloCelular::class,
        ]);

        // 2. Middleware Global
        // Este se ejecuta automáticamente en todas las peticiones
        $middleware->append(\App\Http\Middleware\RegistrarPeticion::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();