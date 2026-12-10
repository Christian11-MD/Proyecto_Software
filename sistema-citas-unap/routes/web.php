<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\PacienteController; // <--- MOVIDO AQUÍ

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home');

Route::middleware('auth')->group(function () {
    // Rutas de Citas
    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::get('/citas/crear', [CitaController::class, 'create'])->name('citas.create');
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
    Route::patch('/citas/{cita}/estado', [CitaController::class, 'cambiarEstado'])->name('citas.estado');
    Route::patch('/citas/{cita}/atender', [CitaController::class, 'atender'])->name('citas.atender');

    // Rutas de Admin
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::patch('/usuarios/{usuario}/rol', [UsuarioController::class, 'actualizarRol'])->name('usuarios.rol');
    });

    // --- RUTAS DE PACIENTES 

    Route::get('/mi-ficha', [PacienteController::class, 'editFicha'])->name('pacientes.ficha.edit');
    Route::put('/mi-ficha', [PacienteController::class, 'updateFicha'])->name('pacientes.ficha.update');

    // Consulta de pacientes: médico, administrativo y administrador.
    Route::middleware('role:medico,administrativo,admin')->group(function () {
        Route::get('/pacientes', [PacienteController::class, 'index'])
            ->name('pacientes.index');

        Route::get('/pacientes/{paciente}', [PacienteController::class, 'show'])
            ->name('pacientes.show');
    });

    // Edición administrativa: solo administrativo y administrador.
    Route::middleware('role:administrativo,admin')->group(function () {
        Route::get('/pacientes/{paciente}/editar', [PacienteController::class, 'editPaciente'])
            ->name('pacientes.edit');

        Route::put('/pacientes/{paciente}', [PacienteController::class, 'updatePaciente'])
            ->name('pacientes.update');
    });
});