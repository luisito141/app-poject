<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evento;
use App\Models\Inscripcion;
use Illuminate\Support\Facades\Auth;

class InscripcionController extends Controller
{
    public function create(Evento $evento)
{
    $evento->load('categorias'); // carga las categorías asociadas al evento
    $categorias = $evento->categorias;
   $atletas = Auth::user()->atletas ?? collect();// Asegúrate de que la relación esté definida en el modelo User

    return view('organizacion.inscripciones.create', compact('evento', 'categorias', 'atletas'));


}

public function store(Request $request)
{
    $validated = $request->validate([
        'evento_id' => 'required|exists:eventos,id',
        'categoria_id' => 'required|exists:categorias,id',
        'atleta_id' => 'required|exists:atletas,id',
    ]);

    $yaInscrito = Inscripcion::where($validated)->exists();

    if ($yaInscrito) {
        return back()->with('error', 'Este atleta ya está inscrito en esta categoría.');
    }

    Inscripcion::create($validated + ['user_id' => Auth::id()]);

    return redirect()->route('organizacion.dashboard')
        ->with('success', 'Atleta inscrito correctamente.');
}

public function index(Evento $evento)
{
    $evento->load(['inscripciones.atleta', 'inscripciones.categoria']);

    $inscripciones = $evento->inscripciones;

    return view('organizacion.inscripciones.index', compact('evento', 'inscripciones'));
}

public function destroy($id)
{
    $inscripcion = Inscripcion::findOrFail($id);
    $inscripcion->delete();

    return back()->with('success', 'Inscripción eliminada correctamente.');
}

}

