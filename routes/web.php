<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistroController;
use Illuminate\Support\Facades\Route;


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
    Route::get('/panel', function () {
        return view('panel.index');
    })->name('panel');
});
