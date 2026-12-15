<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TareaController;

//Meter un middleware que te rediriga al login
 Route::middleware(['auth'])->group(function() {
    Route::get('/', [ProyectoController::class, 'index']);


    Route::get('/perfil', function() {
        return view('perfil');
    })->name('perfil');

    Route::resource('usuario', UsuarioController::class);
    Route::resource('proyecto', ProyectoController::class);
    Route::resource('tarea', TareaController::class);

    Route::get('logout', [LoginController::class, 'logout'])->name('logout');
});



Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
