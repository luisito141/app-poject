@extends('layouts.admin.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10">

    {{-- Mensajes de éxito --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Errores --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Editar Perfil</h2>

        {{-- Formulario de perfil --}}
        <form action="{{ route('perfil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block font-medium">Nombre</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Correo</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Avatar</label>
                <input type="file" name="avatar" class="w-full border rounded p-2">
                @if($user->avatar)
                    <img src="{{ asset('storage/avatars/' . $user->avatar) }}"
                         class="h-20 w-20 mt-2 rounded-full object-cover">
                @endif
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Guardar cambios
            </button>
        </form>
    </div>

    {{-- Sección de contraseña --}}
    <div class="bg-white shadow rounded-lg p-6 mt-8">
        <h2 class="text-xl font-semibold mb-4">Cambiar Contraseña</h2>

        <form action="{{ route('perfil.updatePassword') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block font-medium">Contraseña actual</label>
                <input type="password" name="current_password" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Nueva contraseña</label>
                <input type="password" name="password" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-medium">Confirmar nueva contraseña</label>
                <input type="password" name="password_confirmation" class="w-full border rounded p-2">
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Actualizar contraseña
            </button>
        </form>
    </div>
</div>
@endsection
