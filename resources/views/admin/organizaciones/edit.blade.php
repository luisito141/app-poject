<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Editar Organización</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
	<div class="card shadow">
		<div class="card-header bg-primary text-white">
			<h4 class="mb-0">Editar Organización</h4>
		</div>
		<div class="card-body">
			@if (session('success'))
				<div class="alert alert-success">
					{{ session('success') }}
				</div>
			@endif

			<form method="POST" action="{{ route('admin.organizaciones.update', $organizacion) }}">
				@csrf
				@method('PUT')

				<div class="mb-3">
					<label for="nombre" class="form-label">Nombre de la organización</label>
					<input type="text" name="nombre" id="nombre" value="{{ old('nombre', $organizacion->nombre) }}" class="form-control" required>
					@error('nombre')
						<small class="text-danger">{{ $message }}</small>
					@enderror
				</div>

				<div class="mb-3">
					<label for="email" class="form-label">Correo electrónico</label>
					<input type="email" name="email" id="email" value="{{ old('email', $organizacion->user->email) }}" class="form-control" required>
					@error('email')
						<small class="text-danger">{{ $message }}</small>
					@enderror
				</div>

				<div class="d-flex justify-content-between">
					<a href="{{ route('admin.organizaciones.index') }}" class="btn btn-secondary">Cancelar</a>
					<button type="submit" class="btn btn-success">Guardar cambios</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

