<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PersonaJuridicaController extends Controller
{
    public function index(Request $request)
    {
        // Información principal (puede ampliarse)
        $info = [
            [
                'titulo' => '¿Qué es una Persona Jurídica?',
                'contenido' => 'Según el Código Civil y Comercial de la Nación (CCCN), una persona jurídica es un ente al que el ordenamiento le reconoce capacidad para ser sujeto de derechos y obligaciones.',
            ],
            [
                'titulo' => 'Personas Jurídicas Públicas',
                'contenido' => 'Creación legal, vinculadas al Estado: Estado Nacional, Provincias, Municipios, Universidades Públicas, IGJ, INTA, CONICET',
            ],
            [
                'titulo' => 'Personas Jurídicas Privadas',
                'contenido' => 'Constituidas por voluntad de personas físicas o jurídicas: Sociedades comerciales (S.A., S.R.L., S.A.S.), Asociaciones civiles, Fundaciones, Cooperativas, Iglesias reconocidas, Mutuales',
            ],
            // Puedes agregar más bloques si quieres
        ];

        return view('persona_juridica', compact('info'));
    }
}
