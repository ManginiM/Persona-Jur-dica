<?php

namespace App\Http\Controllers;

use App\Models\Seccion;
use Illuminate\Http\Request;

class PersonaJuridicaController extends Controller
{
    public function index()
    {
        // Cargar todas las secciones ordenadas
        $secciones = Seccion::orderBy('orden')->get();

        return view('persona_juridica', compact('secciones'));
    }
}
