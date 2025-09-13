<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

	<!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<!-- My CSS -->
	@vite(['resources/css/app.css', 'resources/css/style-dash.css', 'resources/js/dash.js', 'resources/js/app.js'])

	<title>Panel de Administracion</title>
</head>
<body>


	<!-- SIDEBAR -->
	<section id="sidebar">
		<a href="#" class="brand">
             <img src="{{ asset('img/fvkd png.png') }}" style="height: 55px" class="logo" alt="Logo">
            <i class='bx bxs-'></i>
			<span class="text">FVKD</span>
		</a>
		<ul class="side-menu top">
			<li class="active">
				<a href="#">
					<i class='bx bxs-dashboard' ></i>
					<span class="text">Dashboard</span>
				</a>
			</li>

            <li>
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
				<span class="num">8</span>
			</a>

<a href="{{ route('perfil.edit') }}" class="profile">
  <img src="{{ Auth::user()->avatar
              ? asset('storage/avatars/' . Auth::user()->avatar)
              : asset('images/default-avatar.png') }}"
       class="h-10 w-10 mt-2 rounded-full object-cover"
       alt="Avatar">


</a>
		</nav>
		<!-- NAVBAR -->




<main>
    <div class="head-title">
        <div class="left">
            <h1>Bienvenido, {{ Auth::user()->name }}</h1>
            <ul class="breadcrumb">
                <li><a href="#">Dashboard</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">Inicio</a></li>
            </ul>
        </div>
    </div>

    {{-- Tabla de tus atletas --}}
    <div class="table-data">
        <div class="order">
            <div class="head">
                <h3>Mis Atletas</h3>
                <a style="border-radius: 10px; margin:10px; padding:10px; color:aliceblue;"  href="{{ route('organizacion.atletas.create') }}" class="btn btn-primary mb-3">Nuevo Atleta</a>
            </div>
            @if($atletas->isEmpty())
                <p>No tienes atletas registrados aún.</p>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Documento</th>
                        <th>Fecha Nac.</th>
                        <th>Género</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($atletas as $atleta)
                    <tr>
                        <td>{{ $atleta->nombre }} {{ $atleta->apellido }}</td>
                        <td>{{ $atleta->documento ?? 'Sin documento' }}</td>
                        <td>{{ $atleta->fecha_nacimiento }}</td>
                        <td>{{ $atleta->genero }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>

        {{-- Últimos eventos disponibles --}}
        <div class="order">
            <div class="head">
                <h3>Eventos Disponibles</h3>
            </div>
            @if($eventos->isEmpty())
                <p>No hay eventos activos en este momento.</p>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Inicia</th>
                        <th>Culmina</th>
                        <th>Inscritos</th>


                    </tr>
                </thead>
                <tbody>
                 @foreach ($eventos as $evento)
    <tr>
        <td>{{ $evento->nombre }}</td>
        <td>{{ $evento->fecha_inicio }}</td>
        <td>{{ $evento->fecha_fin }}</td>
        <td>
 <a href="{{ route('organizacion.inscripciones.create', $evento->id) }}" class="btn btn-sm btn-outline-primary">
                Inscribir Atletas
            </a>
        </td>
    </tr>

                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

</main>




	<script src="script.js"></script>



</body>
</html>
