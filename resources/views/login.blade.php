<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   @vite(['resources/css/app.css', 'resources/css/style-login.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style-login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <script src="https://kit.fontawesome.com/yourkit.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</head>
<body>
<div class="main">


  <div class="container">
        <div class="left">
             <form class="form" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="input-block">
                    <input class="input" type="text" name="username" value="{{ old('username') }}" required>
                    <label for="username">Usuario</label>
                </div>
                <div class="input-block">
                    <input class="input" type="password" name="password" required>
                    <label for="password">Contraseña</label>
                </div>
                <div class="input-block">
                    <span class="forgot"><a href="#">¿Olvidó su contraseña?</a></span>
                    <button type="submit">Iniciar Sesión</button>
                </div>
                <br>
                <span class="forgot2"><a href="{{ route('register') }}">¿No está registrado?</a></span>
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
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: "{{ session('success') }}",
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Error',
            html: `
                <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
                </ul>
            `
        });
    @endif
</script>

</body>

</html>

