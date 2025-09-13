<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organizacion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OrganizacionController extends Controller
{
    public function index()
    {
       $organizaciones = Organizacion::with('user')->paginate(10); // 10 por página
    $total = Organizacion::count(); // total general


    return view('admin.organizaciones.index', compact('organizaciones', 'total'));

    }

    public function create()
    {
        return view('admin.organizaciones.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|confirmed|min:6',
    ]);

    // Generación automática de username (mismo que en tu RegisterController)
    $nombre = strtolower($request->input('nombre'));
    $partes = preg_split('/\s+/', $nombre);
    $usernameBase = '';
    $maxLength = 12;

    foreach ($partes as $parte) {
        $parte = preg_replace('/[^a-z]/', '', $parte);
        if (strlen($usernameBase . $parte) > $maxLength) {
            break;
        }
        $usernameBase .= $parte;
    }

    if (empty($usernameBase)) {
        $usernameBase = 'usuario';
    }

    $username = $usernameBase;
    $sufijo = 1;
    while (User::where('username', $username)->exists()) {
        if (isset($partes[$sufijo])) {
            $username = $usernameBase . substr($partes[$sufijo], 0, 4);
        } else {
            $username = $usernameBase . $sufijo;
            $sufijo++;
        }
    }

    // Crear usuario
    $user = User::create([
        'name' => $request->nombre,
        'username' => $username,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'organizacion',
    ]);

    // Crear organización asociada
    \App\Models\Organizacion::create([
        'user_id' => $user->id,
        'nombre' => $request->nombre,
    ]);

    return redirect()->route('admin.organizaciones.index')
                     ->with('success', 'Organización creada correctamente con username: '.$username);
}


    public function edit(Organizacion $organizacion)
    {
        return view('admin.organizaciones.edit', compact('organizacion'));
    }

    public function update(Request $request, Organizacion $organizacion)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $organizacion->user->id,
        ]);

        $organizacion->update(['nombre' => $request->nombre]);

        $organizacion->user->update([
            'name' => $request->nombre,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.organizaciones.index')->with('success', 'Organización actualizada correctamente.');
    }

    public function destroy(Organizacion $organizacion)
    {
        $organizacion->user()->delete(); // Elimina también la organización con la relación en cascada
        return redirect()->route('admin.organizaciones.index')->with('success', 'Organización eliminada correctamente.');
    }

    private function generateUniqueUsername($nombre)
    {
        $base = strtoupper(implode('', array_map(fn($w) => $w[0], explode(' ', $nombre))));
        $username = $base;
        $i = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base . $i++;
        }

        return $username;
    }



}
