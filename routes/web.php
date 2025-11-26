<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AgendarController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ClienteAuthController;

/*
|--------------------------------------------------------------------------
| RUTAS WEB - SISTEMA DE CITAS
|--------------------------------------------------------------------------
*/

/* Página principal */
Route::get('/', [AgendarController::class, 'index'])->name('agendar.index');

/* AGENDAR CITAS (CLIENTE) */
Route::get('/agendar/create', [AgendarController::class, 'create'])->name('agendar.create');
Route::post('/agendar', [AgendarController::class, 'store'])
    ->middleware('auth:cliente')
    ->name('agendar.store');

/* APIs públicas para selects dinámicos (flujo antiguo) */
Route::get('/servicios/{id}/estilistas', [ServicioController::class, 'getEstilistas'])->name('servicios.estilistas');
Route::get('/get-dias/{usuario_id}', [AgendarController::class, 'getDiasDisponibles'])->name('get.dias');
Route::get('/get-horas/{usuario_id}/{dia}', [AgendarController::class, 'getHorasDisponibles'])->name('get.horas');
Route::get('/horas-disponibles-editar/{usuario_id}/{fecha}/{cita_id}', [AgendarController::class, 'getHorasDisponiblesEditar']);

/* NUEVAS RUTAS PARA FLUJO PROGRESIVO */
Route::get('/servicios/{id}/dias', [CitaController::class, 'getDiasDisponibles'])->name('cita.dias');
Route::get('/servicios/{id}/dias/{fecha}/estilistas', [CitaController::class, 'getEstilistasDisponibles'])->name('cita.estilistas');
Route::get('/servicios/{id}/dias/{fecha}/estilistas/{estilistaId}/horas', [CitaController::class, 'getHorasDisponibles'])->name('cita.horas');

/* Confirmación de cita */
Route::post('/cita/confirmar', [CitaController::class, 'confirmar'])->name('cita.confirmar');

/* (Opcional) eliminar cita si se habilita para clientes */
Route::delete('/agendar/{id}', [AgendarController::class, 'destroy'])->name('agendar.destroy');

/* AUTH GENERAL (admin y usuarios normales) */
Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');

/* LOGIN Y REGISTRO CLIENTE */
Route::get('/cliente/login', [ClienteAuthController::class, 'showLoginForm'])->name('cliente.login');
Route::post('/cliente/login', [ClienteAuthController::class, 'login'])->name('cliente.login.submit');
Route::post('/cliente/logout', [ClienteAuthController::class, 'logout'])->name('cliente.logout');

Route::get('/cliente/register', [ClienteAuthController::class, 'showRegisterForm'])->name('cliente.register');
Route::post('/cliente/register', [ClienteAuthController::class, 'register'])->name('cliente.register.submit');

/* RUTAS CLIENTE (protegidas con auth:cliente) */
Route::middleware('auth:cliente')->group(function () {
    Route::get('/mis-citas', [CitaController::class, 'misCitas'])->name('cliente.citas.index');
    Route::get('/mis-citas/{id}/editar', [CitaController::class, 'editarCita'])->name('cliente.citas.edit');
    Route::put('/mis-citas/{id}', [CitaController::class, 'actualizarCita'])->name('cliente.citas.update');
    Route::delete('/mis-citas/{id}', [CitaController::class, 'cancelarCita'])->name('cliente.citas.destroy');
});

/* RUTAS ADMIN (protegidas con auth) */
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::prefix('admin/usuarios')->group(function () {
        Route::get('/', [UsuarioController::class, 'index'])->name('admin.usuarios.index');
        Route::get('/create', [UsuarioController::class, 'create'])->name('admin.usuarios.create');
        Route::post('/', [UsuarioController::class, 'store'])->name('admin.usuarios.store');
        Route::get('/{id}', [UsuarioController::class, 'show'])->name('admin.usuarios.show');
        Route::get('/{id}/edit', [UsuarioController::class, 'edit'])->name('admin.usuarios.edit');
        Route::put('/{id}', [UsuarioController::class, 'update'])->name('admin.usuarios.update');
        Route::delete('/{id}', [UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy');
    });

    Route::prefix('admin/clientes')->group(function () {
        Route::get('/', [ClienteController::class, 'index'])->name('admin.clientes.index');
        Route::get('/create', [ClienteController::class, 'create'])->name('admin.clientes.create');
        Route::post('/create', [ClienteController::class, 'store'])->name('admin.clientes.store');
        Route::get('/{id}', [ClienteController::class, 'show'])->name('admin.clientes.show');
        Route::get('/{id}/edit', [ClienteController::class, 'edit'])->name('admin.clientes.edit');
        Route::put('/{id}', [ClienteController::class, 'update'])->name('admin.clientes.update');
        Route::delete('/{id}', [ClienteController::class, 'destroy'])->name('admin.clientes.destroy');
    });

    Route::prefix('admin/horarios')->group(function () {
        Route::get('/', [HorarioController::class, 'index'])->name('admin.horarios.index');
        Route::get('/create', [HorarioController::class, 'create'])->name('admin.horarios.create');
        Route::post('/create', [HorarioController::class, 'store'])->name('admin.horarios.store');
        Route::get('/{id}/edit', [HorarioController::class, 'edit'])->name('admin.horarios.edit');
        Route::put('/{id}', [HorarioController::class, 'update'])->name('admin.horarios.update');
        Route::delete('/{id}', [HorarioController::class, 'destroy'])->name('admin.horarios.destroy');
        Route::get('/{id}', [HorarioController::class, 'show'])->name('admin.horarios.show');
    });

    Route::prefix('admin/citas')->group(function () {
        Route::get('/', [CitaController::class, 'index'])->name('admin.citas.index');
        Route::get('/{id}', [CitaController::class, 'show'])->name('admin.citas.show');
        Route::put('/{id}', [CitaController::class, 'update'])->name('admin.citas.update');
        Route::delete('/{id}', [CitaController::class, 'destroy'])->name('admin.citas.destroy');
    });
});