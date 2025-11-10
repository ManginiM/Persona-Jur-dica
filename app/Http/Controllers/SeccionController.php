<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seccion;

class SeccionController extends Controller
{
    public function __construct()
    {
        $this->middleware('simple.auth');
    }

    public function index()
    {
        $secciones = Seccion::orderBy('orden')->get();
        return view('secciones.index', compact('secciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'slug' => 'required|string|unique:secciones,slug',
            'titulo' => 'required|string',
            'contenido' => 'required|string',
        ]);

        Seccion::create([
            'slug'      => $request->slug,
            'titulo'    => $request->titulo,
            'contenido' => $request->contenido,
            'orden'     => 0,
        ]);
        
        return back()->with('success','Sección creada');
    }

    public function update(Request $request, Seccion $seccion)
    {
        $request->validate([
            'slug' => 'required|string|unique:secciones,slug,'.$seccion->id,
            'titulo' => 'required|string',
            'contenido' => 'required|string',
        ]);
        
        $seccion->update([
            'slug'      => $request->slug,
            'titulo'    => $request->titulo,
            'contenido' => $request->contenido,
        ]);
        
        return back()->with('success','Sección actualizada');
    }

    public function destroy(Seccion $seccion)
    {
        $seccion->delete();
        return back()->with('success','Sección eliminada');
    }
}
