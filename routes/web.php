<?php

use App\Http\Controllers\PersonaJuridicaController;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\SimpleAuthController;



Route::get('/', function () {
    return redirect()->route('persona.juridica');
});

Route::get('/persona-juridica', [PersonaJuridicaController::class, 'index'])->name('persona.juridica');

Route::get('/chatbot', function () {
    return view('chatbot');
});

// Login simple
Route::get('/login-simple', [SimpleAuthController::class, 'showLogin'])->name('simple.login');
Route::post('/login-simple', [SimpleAuthController::class, 'login'])->name('simple.login.post');
Route::post('/logout-simple', [SimpleAuthController::class, 'logout'])->name('simple.logout');

// Rutas protegidas por login simple

Route::middleware(['simple.auth'])->group(function () {
    Route::get('/preguntas', [PreguntaController::class, 'index']); // vista formulario
    Route::get('/preguntas/json', [PreguntaController::class, 'getAllJson'])->middleware('simple.auth');
    Route::post('/preguntas', [PreguntaController::class, 'store'])->name('preguntas.store');
});


