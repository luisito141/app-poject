<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use Illuminate\Http\Request;
use App\Helpers\WkfCategorias;

class EventoController extends Controller
{
    public function create()
    {
        return view('admin.eventos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'categoria_sets' => 'required|array',
             'categoria_sets.*' => 'in:' . implode(',', \App\Helpers\WkfCategorias::keys()),
        ]);

        $evento = Evento::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
        ]);

        $categoriasSet = WkfCategorias::getSet($request->categoria_sets);

        foreach ($categoriasSet as $cat) {
            $evento->categorias()->create($cat);
        }

        return redirect()->route('admin.eventos.index')
            ->with('success', 'Evento creado con categorías WKF predefinidas.');
    }

    public function update(Request $request, Evento $evento)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        'categoria_sets' => 'required|array',
        'categoria_sets.*' => 'in:' . implode(',', \App\Helpers\WkfCategorias::keys()),
    ]);

    $evento->update($request->only('nombre', 'descripcion', 'fecha_inicio', 'fecha_fin'));

    // Eliminar categorías actuales
    $evento->categorias()->delete();

    // Crear nuevas categorías del set seleccionado
    $categoriasSet = \App\Helpers\WkfCategorias::getSet($request->categoria_sets);
    foreach ($categoriasSet as $cat) {
        $evento->categorias()->create($cat);
    }

    return redirect()->route('admin.eventos.index')->with('success', 'Evento actualizado con categorías WKF.');
}

    public function destroy(Evento $evento)
    {
        $evento->delete();
        return redirect()->route('admin.eventos.index')->with('success', 'Evento eliminado.');
    }

    public function show($id)
    {
        return redirect()->route('admin.eventos.index');
    }

    public function index()
    {
        $eventos = Evento::orderBy('fecha_inicio', 'desc')->paginate(10);
        return view('admin.eventos.index', compact('eventos'));
    }
 public function edit($id)
{
    $evento = Evento::with('categorias')->findOrFail($id);

    // Detectar de qué set(s) provienen las categorías actuales
    $setsSeleccionados = [];
    $todasLasCategorias = \App\Helpers\WkfCategorias::all();

    foreach ($todasLasCategorias as $set => $categoriasDelSet) {
        $nombres = collect($categoriasDelSet)->pluck('nombre')->toArray();
        $nombresEvento = $evento->categorias->pluck('nombre')->toArray();

        // Si todas las categorías del set están dentro del evento → marcarlo como seleccionado
        if (count(array_diff($nombres, $nombresEvento)) === 0) {
            $setsSeleccionados[] = $set;
        }
    }

    return view('admin.eventos.edit', compact('evento', 'setsSeleccionados'));
}


}
