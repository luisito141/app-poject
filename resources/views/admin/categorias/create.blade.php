@extends('layouts.categorias.app')

@section('content')
<div class="container mt-4">
    <h2>Crear nueva categoría para el evento: <strong>{{ $evento->nombre }}</strong></h2>

    <form action="{{ route('admin.eventos.categorias.store', $evento) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Edad</label>
            <input type="text" name="edad" class="form-control" value="{{ old('edad') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Género *</label>
            <select name="genero" class="form-select" required>
                <option value="">Seleccione</option>
                <option value="FEM" {{ old('genero') == 'FEM' ? 'selected' : '' }}>Femenino</option>
                <option value="MAS" {{ old('genero') == 'MAS' ? 'selected' : '' }}>Masculino</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Modalidad *</label>
            <select name="modalidad" class="form-select" required>
                <option value="">Seleccione</option>
                <option value="KATA" {{ old('modalidad') == 'KATA' ? 'selected' : '' }}>Kata</option>
                <option value="KUMITE" {{ old('modalidad') == 'KUMITE' ? 'selected' : '' }}>Kumite</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Subdivisión</label>
            <input type="text" name="subdivision" class="form-control" value="{{ old('subdivision') }}">
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.eventos.categorias.index', $evento) }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar categoría</button>
        </div>
    </form>
</div>
@endsection
