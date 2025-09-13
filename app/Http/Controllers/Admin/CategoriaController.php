<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Evento;
use Illuminate\Http\Request;


class CategoriaController extends Controller
{
    public function index(Evento $evento)
    {
        $categorias = $evento->categorias()->paginate(10);
        return view('admin.categorias.index', compact('evento', 'categorias'));
    }

    public function create(Evento $evento)
    {
        return view('admin.categorias.create', compact('evento'));
    }

    public function store(Request $request, Evento $evento)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'nullable|string|max:50',
            'genero' => 'required|in:FEM,MAS',
            'modalidad' => 'required|in:KATA,KUMITE',
            'subdivision' => 'nullable|string|max:50',
        ]);

        $evento->categorias()->create($request->all());

        return redirect()->route('admin.eventos.categorias.index', $evento)
                         ->with('success', 'Categoría creada correctamente.');
    }

    public function edit(Evento $evento, Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('evento', 'categoria'));
    }

    public function update(Request $request, Evento $evento, Categoria $categoria)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'nullable|string|max:50',
            'genero' => 'required|in:FEM,MAS',
            'modalidad' => 'required|in:KATA,KUMITE',
            'subdivision' => 'nullable|string|max:50',
        ]);

        $categoria->update($request->all());

        return redirect()->route('admin.eventos.categorias.index', $evento)
                         ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Evento $evento, Categoria $categoria)
    {
        $categoria->delete();

        return redirect()->route('admin.eventos.categorias.index', $evento)
                         ->with('success', 'Categoría eliminada correctamente.');
    }
}
