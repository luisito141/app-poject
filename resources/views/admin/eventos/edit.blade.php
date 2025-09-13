@extends('layouts.eventos.app')

@section('content')
<div class="container mt-4">
    <h2>Editar Evento</h2>

    <form action="{{ route('admin.eventos.update', $evento) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del Evento</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $evento->nombre) }}" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control">{{ old('descripcion', $evento->descripcion) }}</textarea>
        </div>

        <div class="mb-3">
    <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
    <input type="date" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio', $evento->fecha_inicio ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="fecha_fin" class="form-label">Fecha de Fin</label>
    <input type="date" name="fecha_fin" class="form-control" value="{{ old('fecha_fin', $evento->fecha_fin ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="categoria_sets" class="form-label">Categorías WKF</label>
    <select name="categoria_sets[]" id="categoria_sets" class="form-select" multiple>
        @foreach (\App\Helpers\WkfCategorias::keys() as $key)
            <option value="{{ $key }}" {{ in_array($key, $setsSeleccionados ?? []) ? 'selected' : '' }}>
                {{ ucfirst($key) }}
            </option>
        @endforeach
    </select>
    <small class="form-text text-muted">Mantén presionada Ctrl (Windows) o Cmd (Mac) para seleccionar varias.</small>
</div>


        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('admin.eventos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
