<?php

use App\Http\Controllers\PersonaJuridicaController;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\SimpleAuthController;
use App\Http\Controllers\SeccionController;

// Home
Route::get('/', function () {
    return redirect()->route('persona.juridica');
});

// Pública
Route::get('/persona-juridica', [PersonaJuridicaController::class, 'index'])->name('persona.juridica');
Route::get('/chatbot', function () { return view('chatbot'); });

// Login
Route::get('/login-simple', [SimpleAuthController::class, 'showLogin'])->name('simple.login');
Route::post('/login-simple', [SimpleAuthController::class, 'login'])->name('simple.login.post');
Route::post('/logout-simple', [SimpleAuthController::class, 'logout'])->name('simple.logout');

// Protegidas
Route::middleware('simple.auth')->group(function () {

    // Preguntas
    Route::get('/preguntas', [PreguntaController::class, 'index']);
    Route::get('/preguntas/json', [PreguntaController::class, 'getAllJson']);
    Route::post('/preguntas', [PreguntaController::class, 'store'])->name('preguntas.store');
    Route::put('/preguntas/{pregunta}', [PreguntaController::class, 'update'])->name('preguntas.update');
    Route::delete('/preguntas/{pregunta}', [PreguntaController::class, 'destroy'])->name('preguntas.destroy');

    // Secciones
    Route::resource('secciones', SeccionController::class)
        ->parameters(['secciones' => 'seccion'])
        ->except(['create','show','edit']);
});






