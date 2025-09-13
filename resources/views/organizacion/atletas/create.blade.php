@extends('layouts.org.atletas.app')

@section('content')
<div class="container">
    <div class="profile-card p-4 mt-4">
        <div class="profile-header mb-4">
            <h2 class="text-white">Registrar Atleta</h2>
        </div>

        {{-- Mensaje de éxito --}}
        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('organizacion.atletas.store') }}" class="settings-section">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Apellido</label>
                <input type="text" name="apellido" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Género</label>
                <select name="genero" class="form-control" required>
                    <option value="MAS">Masculino</option>
                    <option value="FEM">Femenino</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Documento (opcional)</label>
                <input type="text" name="documento" class="form-control">
                 <small id="docError" class="text-danger" style="display:none;">El documento no puede tener más de 8 dígitos.</small>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('organizacion.atletas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
    const documentoInput = document.getElementById('documento');
    const docError = document.getElementById('docError');

    documentoInput.addEventListener('input', () => {
        if(documentoInput.value.length > 8) {
            docError.style.display = 'block';
            documentoInput.value = documentoInput.value.slice(0, 8); // recorta el exceso
        } else {
            docError.style.display = 'none';
        }
    });
</script>
@endsection
