<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/panel');

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'loginValidate'])->name('login.validate');

    // Registro
    Route::get('/registro', [RegistroController::class, 'registroForm'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'registroValidate'])->name('registro.validate');
});

// Panel - dashboard
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/panel', fn () => redirect()->route('tickets.index'))->name('panel');
});

// Tickets
Route::middleware('auth')->group(function () {
    Route::resource('tickets', TicketController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');
    Route::patch('tickets/{ticket}/assign', [TicketController::class, 'assign'])->name('tickets.assign');
});

// Users
Route::get('/admin/usuarios', [UserController::class, 'index'])->name('users')->can('manage-users');
