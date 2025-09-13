@extends('layouts.org.inscripciones.app')

@section('content')
<main>

        <a href="{{ route('organizacion.inscripciones.create', $evento->id) }}" class="btn btn-primary">
            Nueva Inscripción
        </a>
    </div>

    <div class="table-data">
        <div class="order">
            <div class="head">
                <h3>Listado de Inscripciones</h3>
            </div>
            @if ($inscripciones->isEmpty())
                <p class="text-muted">No hay inscripciones registradas aún.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Atleta</th>
                            <th>Categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inscripciones as $inscripcion)
                            <tr>
                                <td>{{ $inscripcion->atleta->nombre }} {{ $inscripcion->atleta->apellido }}</td>
                                <td>{{ $inscripcion->categoria->nombre }}</td>
                                <td>
                                    <form action="{{ route('organizacion.inscripciones.destroy', $inscripcion->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta inscripción?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</main>
@endsection
