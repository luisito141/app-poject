@extends('layouts.eventos.app') {{-- O reemplaza por tu diseño base --}}

@section('content')
<div class="container mt-4">
    <h2>Crear Evento</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops!</strong> Hay algunos errores.<br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.eventos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del Evento</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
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
                <option value="{{ $key }}">{{ ucfirst($key) }}</option>
            @endforeach
        </select>
        <small class="form-text text-muted">Mantén presionada Ctrl (Windows) o Cmd (Mac) para seleccionar varias.</small>
    </div>


        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('admin.eventos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
