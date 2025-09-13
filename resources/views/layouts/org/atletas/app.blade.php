<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

	<!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<!-- My CSS -->
	@vite(['resources/css/app.css', 'resources/css/style-dash.css', 'resources/js/dash.js', 'resources/js/app.js'])

	<title>Panel de Administracion</title>
</head>
<body>




	<!-- SIDEBAR -->
	<section id="sidebar" class="custom-sidebar">
		<a href="#" class="brand">
			<i class='bx bxs-'></i>
			<span class="text">FVKD</span>
		</a>
		<ul class="side-menu top">
			<li >
				<a href="/organizacion/dashboard">
					<i class='bx bxs-dashboard' ></i>
					<span class="text">Dashboard</span>
				</a>
			</li>

              <li class="active">
				<a href="/organizacion/atletas">
					<i class='bx bxs-user' ></i>
					<span class="text">Atletas</span>
				</a>

			</li>

            <li>
				<a href="{{ route('organizacion.inscripciones.index') }}">
					<i class='bx  bxs-pencil' ></i>
					<span class="text">Inscripciones</span>
				</a>
			</li>




            {{-- <li>

				<a href="/mensajes">
					<i class='bx bxs-message-dots' ></i>
					<span class="text">Mensajes</span>
				</a>
			</li> --}}


		</ul>
		</ul>
		<ul class="side-menu">
			<li>
				<a href="/perfil">
					<i class='bx bxs-cog' ></i>
					<span class="text">Configuracion</span>
				</a>
			</li>
			<li>


	<a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="logout">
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
			<i class='bx bx-menu' ></i>
			<a href="#" class="nav-link">Menu</a>
			<form action="#">

			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>
			<a href="#" class="notification">
				<i class='bx bxs-bell' ></i>
		<a href="{{ route('perfil.edit') }}" class="profile">
  <img src="{{ Auth::user()->avatar
              ? asset('storage/avatars/' . Auth::user()->avatar)
              : asset('images/default-avatar.png') }}"
       class="h-10 w-10 mt-2 rounded-full object-cover"
       alt="Avatar">

    <a href="#" class="profile">
  {{ Auth::user()->name }}
</a>
		</nav>
		<!-- NAVBAR -->

		<!-- MAIN -->
		<main>
				<div class="head-title">
        <div class="left">
            <h1>Atletas </h1>
            <ul class="breadcrumb">
                <li><a href="{{ route('organizacion.dashboard') }}">Dashboard</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li ><a  class="active " href="#">Atletas</a></li>
            </ul>
        </div>
           <form action="{{ route('organizacion.atletas.index') }}" method="GET" class="search-box mb-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por nombre o documento...">
    <button type="submit">
        <i class='bx bx-search'></i>
    </button>
</form>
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



			</div>

               <main class="">
        @yield('content') {{-- Aquí se insertará el contenido de las vistas que heredan --}}
    </main>


</body>
</html>
