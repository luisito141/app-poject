@extends('layouts.categorias.app')

@section('content')
<div class="container mt-4">
    <h2>Categorías para el evento: <strong>{{ $evento->nombre }}</strong></h2>

    <div class="mb-3">
        <a href="{{ route('admin.eventos.categorias.create', $evento) }}" class="btn btn-success">
            <i class="bx bx-plus"></i> Nueva Categoría
        </a>
        <a href="{{ route('admin.eventos.index') }}" class="btn btn-secondary">
            ← Volver a eventos
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($categorias->count())
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Edad</th>
                        <th>Género</th>
                        <th>Modalidad</th>
                        <th>Subdivisión</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categorias as $categoria)
                        <tr>
                            <td>{{ $categoria->nombre }}</td>
                            <td>{{ $categoria->edad ?? '-' }}</td>
                            <td>{{ $categoria->genero }}</td>
                            <td>{{ $categoria->modalidad }}</td>
                            <td>{{ $categoria->subdivision ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.eventos.categorias.edit', [$evento, $categoria]) }}" class="btn btn-sm btn-primary">Editar</a>
                                <form action="{{ route('admin.eventos.categorias.destroy', [$evento, $categoria]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $categorias->links('pagination::bootstrap-5') }}
    @else
        <div class="alert alert-info">No hay categorías registradas para este evento.</div>
    @endif
</div>
@endsection
