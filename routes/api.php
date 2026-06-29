<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductoController;

// 1. Ruta pública (no requiere token)
Route::post('/login', [AuthController::class, 'login']);

// 2. Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Rutas de autenticación
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/perfil', [AuthController::class, 'perfil']);

    // Rutas de gestión de productos (protegidas)
    Route::apiResource('productos', ProductoController::class);
    
    // Tu ruta existente de categorías (puedes dejarla aquí si quieres que también esté protegida)
    Route::apiResource('categorias', CategoriaController::class);
});