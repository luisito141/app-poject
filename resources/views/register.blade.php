<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  @vite(['resources/css/app.css', 'resources/css/style-login.css', 'resources/js/app.js'])



</head>
<body>
<div class="main">


  <div class="container">
        <div class="left">
<form class="form" method="POST" action="{{ route('register') }}">
    @csrf
    <div class="input-block">
        <input class="input" type="text" name="organizacion" value="{{ old('organizacion') }}" required>
        <label>Nombre de la Organización</label>
    </div>
    <div class="input-block">
        <input class="input" type="email" name="email" value="{{ old('email') }}" required>
        <label>Correo Electrónico</label>
    </div>
    <div class="input-block">
        <input class="input" type="password" name="password" required>
        <label>Contraseña</label>
    </div>
    <div class="input-block">
        <input class="input" type="password" name="password_confirmation" required>
        <label>Confirmar Contraseña</label>
    </div>
    <div class="input-block">
        <button type="submit">Registrarse</button>
        <span class="forgot2"><a href="{{ route('login') }}">¿Ya está registrado?</a></span>
    </div>
</form>


        </div>
        <div class="right">
            <div class="img">
                <img src="{{ asset('img/logo.png') }}" class="logo" alt="Logo">
              </div>

        </div>
    </div>




 </div>

<script>
      @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: '¡Bienvenido!',
            html: `
                <p>{{ session('success') }}</p>
                <p><strong>Tu usuario es:</strong> {{ session('username') }}</p>
            `,
            confirmButtonText: 'Ir a iniciar sesión'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('login') }}";
            }
        });
    @endif

    @if ($errors->any())
        let errorMessages = @json($errors->all());
        Swal.fire({
            icon: 'error',
            title: 'Error en el formulario',
            html: errorMessages.map(e => `<p>${e}</p>`).join(''),
            confirmButtonText: 'Intentar de nuevo',
        });
    @endif
</script>

</body>
</html>
