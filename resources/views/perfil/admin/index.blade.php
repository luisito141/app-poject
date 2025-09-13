<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <!-- My CSS -->
    @vite(['resources/css/app.css', 'resources/css/style-dash.css', 'resources/js/dash.js', 'resources/js/app.js'])

    <title>Panel de Administracion</title>
    <style>

    </style>
</head>

<body>


    <!-- SIDEBAR -->
    <section id="sidebar" class="custom-sidebar">
        <a href="#" class="brand">
            <i class='bx bxs-smile'></i>
            <span class="text">Admin</span>
        </a>
        <ul class="side-menu top">
            <li>
                <a href="/admin/dashboard">
                    <i class='bx bxs-dashboard'></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class='bx bxs-doughnut-chart'></i>
                    <span class="text">Estadisticas</span>
                </a>
            </li>
            <li>
                <a href="/mensajes">
                    <i class='bx bxs-message-dots'></i>
                    <span class="text">Mensajes</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-group'></i>
                    <span class="text">Grupo</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.organizaciones.index') }}">
                    <i class='bx bxs-building'></i>
                    <span class="text">Organizaciones</span>
                </a>
            </li>
               <li >
				<a href="{{ route('admin.eventos.index') }}">
					<i class='bx bxs-building'></i>

					<span class="text">Eventos</span>
				</a>
			</li>
        </ul>
        <ul class="side-menu">
            <li class="active">
                <a href="/perfil">
                    <i class='bx bxs-cog'></i>
                    <span class="text">Configuracion</span>
                </a>
            </li>
            <li>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="logout">
                    <i class='bx bxs-log-out-circle'></i>
                    <span class="text">Cerrar sesión</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>


            </li>
        </ul>
    </section>
    <!-- SIDEBAR -->



    <!-- CONTENT -->
    <section id="content">
        <!-- NAVBAR -->
        <nav>
            <i class='bx bx-menu'></i>
            <a href="#" class="nav-link">Menu</a>
            <form action="#">
                <div class="form-input">
                    <input type="search" placeholder="Buscar...">
                    <button type="submit" class="search-btn"><i class='bx bx-search'></i></button>
                </div>
            </form>
            <input type="checkbox" id="switch-mode" hidden>
            <label for="switch-mode" class="switch-mode"></label>
            <a href="#" class="notification">
                <i class='bx bxs-bell'></i>
                <span class="num">8</span>
            </a>
            <a href="{{ route('perfil.edit') }}" class="profile">
                <img src="{{ Auth::user()->avatar ? asset('storage/avatars/' . Auth::user()->avatar) : asset('images/default-avatar.png') }}"
                    class="h-10 w-10 mt-2 rounded-full object-cover" alt="Avatar">
            </a>

        </nav>
        <!-- NAVBAR -->

        <!-- MAIN -->
        <main>
                <!-- NAVBAR -->

                <!-- MAIN -->


                <div class="container ">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <!-- Tarjeta de perfil -->
                            <div class="profile-card">
                                <!-- Encabezado del perfil -->
                                <div class="profile-header">
                                    <h2>Configuración del Perfil</h2>
                                    <p>Administra tu información, seguridad y preferencias</p>
                                </div>

                                <!-- Contenido del perfil -->
                                <div class="settings-section">
                                    <!-- Avatar y nombre -->

                                    <form action="{{ route('perfil.update') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="text-center mb-5">
                                            <div class="avatar-container">
                                                <img id="avatarPreview"
                                                    src="{{ $user->avatar ? asset('storage/avatars/' . $user->avatar) : 'https://via.placeholder.com/120' }}"
                                                    alt="Foto de perfil del usuario mostrando una persona sonriente con fondo neutro"
                                                    class="profile-avatar">
                                                <div class="avatar-overlay" id="changeAvatarBtn">
                                                    <span><i class="fas fa-camera me-1"></i> Cambiar</span>
                                                </div>
                                            </div>
                                            <input type="file" id="imageUpload" name="avatar" accept="image/*"
                                                style="display: none;">
                                            <h3 class="mt-3 mb-1" id="userName">{{ $user->name }}</h3>
                                        </div>

                                        <!-- Contenido de las pestañas -->
                                        <div class="tab-content" id="profileTabsContent">
                                            <!-- Información personal -->
                                            <div class="tab-pane fade show active" id="personalInfo" role="tabpanel">
                                                <h4 class="section-title">Información Básica</h4>

                                                <div class="row g-3">
                                                    {{-- Nombre (solo lectura) --}}


                                                    {{-- Email --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label">Correo</label>
                                                        <input type="email" name="email"
                                                            value="{{ old('email', $user->email) }}"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                <hr class="my-4">

                                                <h5 class="mb-3">Cambiar Contraseña</h5>

                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Nueva Contraseña</label>
                                                        <input type="password" name="password" class="form-control">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Confirmar Contraseña</label>
                                                        <input type="password" name="password_confirmation"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                                <div class="mt-4 text-end">
                                                    <button type="submit" class="btn btn-primary">Guardar
                                                        Cambios</button>
                                                </div>
                                    </form>


                                    <!-- Configuración de seguridad -->

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bootstrap JS Bundle with Popper -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


            <script>
                document.getElementById('changeAvatarBtn').onclick = function() {
                    document.getElementById('imageUpload').click();
                };
                // Vista previa de la imagen seleccionada
                document.getElementById('imageUpload').onchange = function(event) {
                    const reader = new FileReader();
                    reader.onload = function() {
                        document.getElementById('avatarPreview').src = reader.result;
                    }
                    reader.readAsDataURL(event.target.files[0]);
                };
            </script>

            @if (session('success'))
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: '{{ session('success') }}',
                        confirmButtonText: 'Aceptar'
                    });
                </script>
            @endif

            @if ($errors->any())
                <script>
                    let errors = @json($errors->all());
                    Swal.fire({
                        icon: 'error',
                        title: '¡Error!',
                        html: errors.join('<br>'),
                        confirmButtonText: 'Aceptar'
                    });
                </script>
            @endif

            <footer class="footer mt-5">
                <div class="container text-center">
                    <span class="text-muted">© 2025 <a href="#" class="text-decoration-none">LuihV</a> | Panel
                        de Admin</span>
                </div>
            </footer>
</body>

</html>
