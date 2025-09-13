@extends('layouts.org.app')



@section('content')
<div class="container py-4">
    <h2>Perfil de Usuario</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Avatar -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <img src="{{ asset('storage/avatars/' . ($user->avatar ?? 'default.png')) }}" class="img-fluid rounded-circle mb-3" width="150" height="150" alt="Avatar">
                    <form action="{{ route('perfil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <input type="file" name="avatar" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Actualizar Imagen</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Datos -->
        <div class="col-md-8">
            <!-- Cambiar correo -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Actualizar Correo Electrónico</h5>
                    <form action="{{ route('perfil.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <button type="submit" class="btn btn-success">Guardar cambios</button>
                    </form>
                </div>
            </div>

            <!-- Cambiar contraseña -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Cambiar Contraseña</h5>
                    <form action="{{ route('perfil.updatePassword') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Contraseña actual</label>
                            <input type="password" name="current_password" class="form-control">
                            @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label>Nueva contraseña</label>
                            <input type="password" name="new_password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Confirmar nueva contraseña</label>
                            <input type="password" name="new_password_confirmation" class="form-control">
                            @error('new_password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <button type="submit" class="btn btn-warning">Actualizar contraseña</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
