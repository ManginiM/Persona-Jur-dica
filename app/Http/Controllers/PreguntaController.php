<?php

namespace App\Http\Controllers;

use App\Models\Pregunta;
use Illuminate\Http\Request;

class PreguntaController extends Controller
{
    public function __construct()
    {
        $this->middleware('simple.auth'); // solo usuarios logueados
    }

    public function store(Request $request)
    {
        $request->validate([
            'pregunta' => 'required|string',
            'contenido' => 'required|string',
        ]);
    
        Pregunta::create([
            'pregunta' => $request->pregunta,
            'contenido' => $request->contenido,
        ]);
    
        return back()->with('success', 'Pregunta cargada correctamente');
    }
    
    

    public function index()
    {
        return view('preguntas'); // formulario
    }
    
    public function getAllJson()
    {
        return response()->json(Pregunta::all()); // datos para chatbot
    }
    
}

