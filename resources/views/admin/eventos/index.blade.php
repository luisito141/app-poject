@extends('layouts.eventos.app')

@section('content')




<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Eventos</h2>
        <a href="{{ route('admin.eventos.create') }}" class="btn btn-success">
            <i class="bx bx-plus"></i> Nuevo Evento
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($eventos->count())
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle mb-0 bg-white">
                <thead class="bg-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Descripción</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($eventos as $evento)


                        <tr>
                            <td>{{ $evento->nombre }}</td>
                           <td>
    {{ \Carbon\Carbon::parse($evento->fecha_inicio)->format('d/m/Y') }}
    al
    {{ \Carbon\Carbon::parse($evento->fecha_fin)->format('d/m/Y') }}
</td>
                            <td>{{ $evento->descripcion }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.eventos.edit', $evento) }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-edit"></i> Editar
                                </a>
                                <a href="{{ route('admin.eventos.categorias.index', $evento) }}" class="btn btn-sm btn-warning">
    <i class="bx bx-list-ul"></i> Categorías
</a>
                                <form action="{{ route('admin.eventos.destroy', $evento) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                        <i class="bx bx-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $eventos->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-info">No hay eventos registrados todavía.</div>
    @endif
</div>

@endsection

