@extends('layouts.categorias.app')

@section('content')
<div class="container mt-4">
    <h2>Editar categoría: <strong>{{ $categoria->nombre }}</strong></h2>

    <form action="{{ route('admin.eventos.categorias.update', [$evento, $categoria]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $categoria->nombre) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Edad</label>
            <input type="text" name="edad" class="form-control" value="{{ old('edad', $categoria->edad) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Género *</label>
            <select name="genero" class="form-select" required>
                <option value="">Seleccione</option>
                <option value="FEM" {{ $categoria->genero == 'FEM' ? 'selected' : '' }}>Femenino</option>
                <option value="MAS" {{ $categoria->genero == 'MAS' ? 'selected' : '' }}>Masculino</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Modalidad *</label>
            <select name="modalidad" class="form-select" required>
                <option value="">Seleccione</option>
                <option value="KATA" {{ $categoria->modalidad == 'KATA' ? 'selected' : '' }}>Kata</option>
                <option value="KUMITE" {{ $categoria->modalidad == 'KUMITE' ? 'selected' : '' }}>Kumite</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Subdivisión</label>
            <input type="text" name="subdivision" class="form-control" value="{{ old('subdivision', $categoria->subdivision) }}">
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.eventos.categorias.index', $evento) }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Actualizar categoría</button>
        </div>
    </form>
</div>
@endsection
