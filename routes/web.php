<?php

use App\Http\Controllers\PersonaJuridicaController;

Route::get('/', function () {
    return redirect()->route('persona.juridica');
});

Route::get('/persona-juridica', [PersonaJuridicaController::class, 'index'])->name('persona.juridica');
