<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function show()
    {
        return view('register');
    }

   public function register(Request $request)
{
    $request->validate([
        'organizacion' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|confirmed|min:6',
    ]);

$nombre = strtolower($request->input('organizacion'));
$partes = preg_split('/\s+/', $nombre); // separa por espacios

$usernameBase = '';
$maxLength = 12;

// Añade hasta que llegue al límite de largo
foreach ($partes as $parte) {
    // Agrega solo letras (sin números ni símbolos raros)
    $parte = preg_replace('/[^a-z]/', '', $parte);

    if (strlen($usernameBase . $parte) > $maxLength) {
        break;
    }

    $usernameBase .= $parte;
}

// Si no hay nada (nombre muy raro), fallback
if (empty($usernameBase)) {
    $usernameBase = 'usuario';
}

$username = $usernameBase;
$sufijo = 1;

// Verifica si ya existe y agrega sufijo solo si es necesario
while (User::where('username', $username)->exists()) {
    // Intenta agregar una palabra extra si quedó fuera
    if (isset($partes[$sufijo])) {
        $username = $usernameBase . substr($partes[$sufijo], 0, 4);
    } else {
        // Solo si ya no quedan palabras, añade número
        $username = $usernameBase . $sufijo;
        $sufijo++;
    }
}

    // Crear usuario
   $user = User::create([
    'name' => $nombre,
    'username' => $username, // Agregado
    'email' => $request->email,
    'password' => Hash::make($request->password),
    'role' => 'organizacion',
]);
// después de crear al usuario
session()->flash('success', 'Registro exitoso');
session()->flash('username', $user->username); // 👈 guardamos el usuario




    // Crear organización asociada
    \App\Models\Organizacion::create([
        'user_id' => $user->id,
        'nombre' => $nombre,
    ]);

    // Autenticar al usuario
  return redirect()->back();


}


}
