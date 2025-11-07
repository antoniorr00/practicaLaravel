<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return view('welcome');
});

// Aplicamos el middleware verificar.usuarios
Route::middleware('verificar.usuarios')->group(function () {
    Route::resource('usuarios', UsuarioController::class);
});