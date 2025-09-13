@extends('layouts.org.inscripciones.ap')

@section('content')
<main>
    <div class="head-title">
        <div class="left">
            <h1>Inscribir Atleta - {{ $evento->nombre }}</h1>
            <ul class="breadcrumb">
                <li><a href="{{ route('organizacion.dashboard') }}">Dashboard</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a href="#">Inscripciones</a></li>
            </ul>
        </div>
    </div>

    <div class="table-data">
        <div class="order">
            <form action="{{ route('organizacion.inscripciones.store') }}" method="POST">
                @csrf
                <input type="hidden" name="evento_id" value="{{ $evento->id }}">

                <div class="mb-3">
                    <label for="atleta_id" class="form-label">Selecciona Atleta</label>
                    <select name="atleta_id" id="atleta_id" class="form-control" required>
                        <option value="">-- Selecciona --</option>
                        @foreach ($atletas as $atleta)
                            <option value="{{ $atleta->id }}">{{ $atleta->nombre }} {{ $atleta->apellido }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Selecciona Categoría</label>
                    <select name="categoria_id" id="categoria_id" class="form-control" required>
                        <option value="">-- Selecciona --</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Inscribir</button>
                    <a href="{{ route('organizacion.dashboard') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
