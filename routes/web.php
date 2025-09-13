<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\OrganizacionDashboardController;
use App\Http\Controllers\Admin\OrganizacionController;
use App\Http\Controllers\Admin\EventoController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Organizacion\AtletaController;
use App\Http\Controllers\Organizacion\InscripcionController;

// Página principal
Route::get('/', fn() => view('welcome'));

// Registro y login
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// PERFIL GENERAL → redirige según rol
Route::middleware(['auth'])->group(function () {
    Route::get('/perfil', function () {
       $user = auth()->user();
if (!$user) {
    abort(403);
}

if ($user->is_admin) {
    return redirect()->route('admin.perfil.index');
}
if ($user->is_organizacion) {
    return redirect()->route('organizacion.perfil.index');
}
        abort(403);
    })->name('perfil');
});
// PERFIL ADMIN
Route::middleware(['auth', 'is_admin'])->prefix('admin/perfil')->name('admin.perfil.')->group(function () {
    Route::get('/', [PerfilController::class, 'adminIndex'])->name('index');
    Route::post('/', [PerfilController::class, 'updateAdmin'])->name('update');
});

// PERFIL ORGANIZACIÓN
Route::middleware(['auth'])->group(function () {
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::post('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::post('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.updatePassword');
});
// 🛡️ Rutas ADMIN
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

    Route::resource('organizaciones', OrganizacionController::class)
        ->parameters(['organizaciones' => 'organizacion']);

    Route::resource('eventos', EventoController::class);

    Route::resource('eventos.categorias', CategoriaController::class)
        ->parameters(['categorias' => 'categoria'])
        ->except(['show']);
});

// 💼 Rutas ORGANIZACIÓN
Route::middleware(['auth', 'is_organizacion'])->prefix('organizacion')->name('organizacion.')->group(function () {
    Route::get('/dashboard', [OrganizacionDashboardController::class, 'index'])->name('dashboard');

    Route::resource('atletas', AtletaController::class)->except(['show']);
    Route::post('atletas/importar', [AtletaController::class, 'import'])->name('atletas.importar');

    // 🔒 Comentado hasta que implementes el controlador de inscripciones:

   Route::get('inscripciones/index', [InscripcionController::class, 'index'])->name('inscripciones.index');
    Route::get('inscripciones/create', [InscripcionController::class, 'create'])->name('inscripciones.create');
    Route::post('inscripciones', [InscripcionController::class, 'store'])->name('inscripciones.store');
    Route::delete('inscripciones/{id}', [InscripcionController::class, 'destroy'])->name('inscripciones.destroy');

});

// 📬 Mensajes
Route::get('/mensajes', fn() => view('mensajes.index'))->middleware('auth')->name('mensajes.index');

