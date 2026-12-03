<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RefugioController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'welcome'])->name('welcome');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    Route::middleware(RoleMiddleware::class.':usuario')
        ->prefix('usuario')
        ->name('usuario.')
        ->group(function () {
            Route::get('/mascotas', [UsuarioController::class, 'mascotas'])->name('mascotas');
            Route::get('/solicitar', [UsuarioController::class, 'solicitar'])->name('solicitar');
            Route::post('/solicitar', [UsuarioController::class, 'enviarSolicitud'])->name('solicitar.enviar');
            Route::get('/solicitudes', [UsuarioController::class, 'solicitudes'])->name('solicitudes');
        });

    Route::middleware(RoleMiddleware::class.':refugio')
        ->prefix('refugio')
        ->name('refugio.')
        ->group(function () {
            Route::get('/mascotas', [RefugioController::class, 'mascotas'])->name('mascotas');
            Route::get('/mascotas/crear', [RefugioController::class, 'crear'])->name('mascotas.crear');
            Route::post('/mascotas', [RefugioController::class, 'guardar'])->name('mascotas.guardar');
            Route::get('/mascotas/{id}/editar', [RefugioController::class, 'editar'])
                ->whereNumber('id')
                ->name('mascotas.editar');
            Route::put('/mascotas/{id}', [RefugioController::class, 'actualizar'])
                ->whereNumber('id')
                ->name('mascotas.actualizar');
            Route::delete('/mascotas/{id}', [RefugioController::class, 'eliminar'])
                ->whereNumber('id')
                ->name('mascotas.eliminar');
        });

    Route::middleware(RoleMiddleware::class.':administrador')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/solicitudes', [AdminController::class, 'solicitudes'])->name('solicitudes');
            Route::post('/solicitudes/{id}', [AdminController::class, 'resolver'])
                ->whereNumber('id')
                ->name('solicitudes.resolver');
            Route::get('/visitas', [AdminController::class, 'visitas'])->name('visitas');
            Route::get('/visitas/crear', [AdminController::class, 'crearVisita'])->name('visitas.crear');
            Route::post('/visitas', [AdminController::class, 'guardarVisita'])->name('visitas.guardar');
        });
});
