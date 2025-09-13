<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Atleta;
use Illuminate\Support\Facades\Auth;
use App\Imports\AtletasImport;
use Maatwebsite\Excel\Facades\Excel;

class AtletaController extends Controller
{
    public function index(Request $request)
{
    $query = Atleta::query();

    if ($request->filled('q')) {
        $search = $request->q;

        $query->where(function ($q) use ($search) {
            $q->where('nombre', 'like', "%{$search}%")
              ->orWhere('apellido', 'like', "%{$search}%")
              ->orWhere('documento', 'like', "%{$search}%")
              ->orWhere('codigo', 'like', "%{$search}%");
        });
    }

    $atletas = $query->paginate(10)->withQueryString();

    return view('organizacion.atletas.index', compact('atletas'));
}

    public function create()

    {

        return view('organizacion.atletas.create');
    }

    public function store(Request $request)
    {

       $request->validate([
        'codigo' => 'required|string|max:50',
        'nombre' => 'required|string|max:100',
        'apellido' => 'required|string|max:100',
        'fecha_nacimiento' => 'required|date',
        'genero' => 'required|string|max:20',
        'documento' => 'nullable|string|max:20|unique:atletas,documento',
    ], [
        'documento.unique' => 'El documento ingresado ya está registrado en otro atleta.',
    ]

    );

        Atleta::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'genero' => $request->genero,
            'documento' => $request->documento,
            'organizacion_id' => Auth::id(),
        ]);

        return redirect()->route('organizacion.atletas.index')->with('success', 'Atleta creado con éxito.');
    }

    // Falta: edit, update, destroy


public function import(Request $request)
{
    $request->validate([
        'archivo' => 'required|file|mimes:xlsx,csv,xls'
    ]);

    Excel::import(new AtletasImport, $request->file('archivo'));

    return redirect()->route('organizacion.atletas.index')->with('success', 'Atletas importados correctamente.');
}


public function edit(Atleta $atleta)
{
    // Asegurarse que el atleta pertenezca a la organización actual
    $this->authorizeAtleta($atleta);

    return view('organizacion.atletas.edit', compact('atleta'));
}

public function update(Request $request, Atleta $atleta)
{
    $this->authorizeAtleta($atleta);

    $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'fecha_nacimiento' => 'required|date',
        'genero' => 'required|in:MAS,FEM',
        'documento' => 'nullable|string|max:20',
    ]);

    $atleta->update([
        'nombre' => $request->nombre,
        'apellido' => $request->apellido,
        'fecha_nacimiento' => $request->fecha_nacimiento,
        'genero' => $request->genero,
        'documento' => $request->documento,
    ]);

    return redirect()->route('organizacion.atletas.index')->with('success', 'Atleta actualizado correctamente.');
}

public function destroy(Atleta $atleta)
{
    $this->authorizeAtleta($atleta);

    $atleta->delete();

    return redirect()->route('organizacion.atletas.index')->with('success', 'Atleta eliminado.');
}

/**
 * Verifica si el atleta pertenece a la organización actual.
 */
private function authorizeAtleta(Atleta $atleta)
{
    if ($atleta->organizacion_id !== Auth::id()) {
        abort(403, 'No autorizado.');
    }
}

 }
