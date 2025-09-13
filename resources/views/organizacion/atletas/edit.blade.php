@extends('layouts.org.atletas.app')

@section('content')
<div class="container">
    <div class="profile-card p-4 mt-4">
        <div class="profile-header mb-4">
            <h2 class="text-white">Editar Atleta</h2>
        </div>

        {{-- Mensaje de éxito --}}
        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif

        {{-- Formulario --}}
        <form action="{{ route('organizacion.atletas.update', $atleta->id) }}" method="POST" class="settings-section">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $atleta->nombre) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" name="apellido" value="{{ old('apellido', $atleta->apellido) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $atleta->fecha_nacimiento) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="genero" class="form-label">Género</label>
                <select name="genero" class="form-control" required>
                    <option value="MAS" {{ $atleta->genero == 'MAS' ? 'selected' : '' }}>Masculino</option>
                    <option value="FEM" {{ $atleta->genero == 'FEM' ? 'selected' : '' }}>Femenino</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="documento" class="form-label">Documento de Identidad (opcional)</label>
                <input type="text" name="documento" value="{{ old('documento', $atleta->documento) }}" class="form-control">
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('organizacion.atletas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>




@endsection
