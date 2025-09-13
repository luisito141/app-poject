@extends('layouts.org.atletas.app')

@section('content')
<div class="container   ">

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6'
            });
        </script>
    @endif

    @if($atletas->count())
        <div class="table-data">
            <div class="order">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Fecha de Nacimiento</th>
                            <th>Género</th>
                            <th>Documento</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($atletas as $atleta)
                            <tr>
                                <td>{{ $atleta->codigo }}</td>
                                <td>{{ $atleta->nombre }}</td>
                                <td>{{ $atleta->apellido }}</td>
                                <td>{{ $atleta->fecha_nacimiento }}</td>
                                <td>{{ $atleta->genero }}</td>
                                <td>{{ $atleta->documento ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('organizacion.atletas.edit', $atleta->id) }}"
                                       class="btn btn-warning btn-sm">Editar</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <p class="text-muted">No has registrado atletas todavía.</p>
    @endif
    <br>
 <a href="{{ route('organizacion.atletas.create') }}" class="btn btn-primary mb-3">Agregar Atleta</a>
   <form action="{{ route('organizacion.atletas.importar') }}" method="POST" enctype="multipart/form-data" class="mt-4">
    @csrf
    <div class="mb-3">
        <label for="archivo" class="form-label">Importar atletas desde Excel</label>
        <div class="custom-file">
            <input type="file" name="archivo" id="archivo" class="custom-file-input" required>
            <label class="custom-file-label" for="archivo">Selecciona un archivo</label>
        </div>
    </div>
    <button type="submit" class="btn btn-success">Importar</button>
</form>
</div>
<div class="mt-3">
  {{ $atletas->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>

@if($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: '#d33'
        });
    </script>
@endif
<script>
document.querySelector('.custom-file-input').addEventListener('change', function(e){
    const fileName = e.target.files[0]?.name || "Selecciona un archivo";
    e.target.nextElementSibling.innerText = fileName;
});
</script>


@endsection
