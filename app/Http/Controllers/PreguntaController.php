<?php

namespace App\Http\Controllers;

use App\Models\Pregunta;
use Illuminate\Http\Request;

class PreguntaController extends Controller
{
    public function __construct()
    {
        $this->middleware('simple.auth');
    }

    public function index()
    {
        $preguntas = Pregunta::all();
        return view('preguntas', compact('preguntas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pregunta' => 'required|string|unique:preguntas,pregunta',
            'contenido' => 'required|string',
        ]);

        Pregunta::create($request->only('pregunta','contenido'));
        return back()->with('success','Pregunta cargada');
    }

    public function update(Request $request, Pregunta $pregunta)
    {
        $request->validate([
            'pregunta' => 'required|string|unique:preguntas,pregunta,'.$pregunta->id,
            'contenido' => 'required|string',
        ]);

        $pregunta->update($request->only('pregunta','contenido'));
        return back()->with('success','Actualizada');
    }

    public function destroy(Pregunta $pregunta)
    {
        $pregunta->delete();
        return back()->with('success','Eliminada');
    }

    public function getAllJson()
    {
        return response()->json(Pregunta::all());
    }
}
