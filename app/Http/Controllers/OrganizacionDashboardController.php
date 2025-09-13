<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Inscripcion;
use Illuminate\Support\Facades\Auth;
use App\Models\Atleta;


class OrganizacionDashboardController extends Controller
{
public function index()
{
    $user = Auth::user();
    $atletas = $user->organizacion->atletas ?? collect(); // evitar null
    $eventos = Evento::withCount('inscripciones')->get(); // o filtra solo los de esa organización si corresponde



 // si usas organizacion_id
    $atletas = Atleta::orderBy('id', 'desc')
        ->orderBy('id', 'desc')
        ->take(10)
        ->get();

    $eventos = Evento::latest()->take(10)->get();

    return view('organizacion.dashboard', compact('atletas', 'eventos'));
}

}
