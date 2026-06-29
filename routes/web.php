<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticuloController; // <-- ESTA LÍNEA ES LA QUE FALTA
use Illuminate\Support\Facades\Route;

// ... resto de tu código

// Ruta pública
Route::get('/', function () {
    return view('welcome');
});


// --- RUTA PARA MÓVILES (Obligatoria para evitar redirecciones infinitas) ---
Route::get('/movil', function () {
    return "<h1>Acceso desde dispositivo móvil</h1>";
});

// --- GRUPO CON MIDDLEWARE 'solo.celular' ---
// Estas 3 rutas ahora detectarán si entras desde un celular
Route::middleware(['solo.celular'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::get('/perfil', function () {
        return view('perfil', ['user' => auth()->user()]);
    })->name('perfil');

    Route::get('/admin/panel', function () {
        return view('admin.panel');
    })->middleware('verificar.rol:admin')->name('admin.panel');

});

// --- OTRAS RUTAS ---

// Breeze Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Editor Articulos
Route::middleware(['auth', 'verificar.rol:editor'])->group(function () {
    Route::get('/editor/articulos', [ArticuloController::class, 'index']);
    Route::post('/editor/articulos', [ArticuloController::class, 'store']);
});

require __DIR__.'/auth.php';