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
			<i class='bx bxs-smile'></i>
			<span class="text">Admin</span>s
		</a>
		<ul class="side-menu top">
			<li >
				<a href="/admin/dashboard">
					<i class='bx bxs-dashboard' ></i>
					<span class="text">Dashboard</span>
				</a>
			</li>

			<li>
				<a href="#">
					<i class='bx bxs-doughnut-chart' ></i>
					<span class="text">Estadisticas</span>
				</a>
			</li>
			<li>
				<a href="/mensajes">
					<i class='bx bxs-message-dots' ></i>
					<span class="text">Mensajes</span>
				</a>
			</li>
			<li>
				<a href="#">
					<i class='bx bxs-group' ></i>
					<span class="text">Grupo</span>
				</a>
			</li>
                        <li class="active">
				<a href="{{ route('admin.organizaciones.index') }}">
					<i class='bx bxs-building'></i>

					<span class="text">Organizaciones</span>
				</a>
			</li>
            <li>
				<a href="{{ route('admin.eventos.index') }}">
					<i class='bx bxs-building'></i>

					<span class="text">Eventos</span>
				</a>
			</li>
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
				<div class="form-input">
					<input type="search" placeholder="Buscar...">
					<button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
				</div>
			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>
			<a href="#" class="notification">
				<i class='bx bxs-bell' ></i>
				<span class="num">8</span>
			</a>
	<img src="{{ asset('img/user.png') }}" alt="{{ Auth::user()->name }}">
            <a href="#" class="profile">
  {{ Auth::user()->name }}
</a>
		</nav>
		<!-- NAVBAR -->

		<!-- MAIN -->
		<main>
			<div class="head-title">
				<div class="left">
					<h1>Dashboard</h1>
					<ul class="breadcrumb">
						<li>
							<a href="#">Dashboard</a>
						</li>
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Organizaciones</a>
						</li>
					</ul>
				</div>
				<a href="#" class="btn-download">
					<i class='bx bxs-cloud-download' ></i>
					<span class="text">Download PDF</span>
				</a>
			</div>

         <a href="{{ route('admin.organizaciones.create') }}" class="btn btn-success mb-3">
    <i class="bx bx-plus"></i> Nueva Organización
</a>

<div class="alert alert-info d-flex justify-content-between align-items-center">
  <span><i class="bx bx-info-circle"></i> Total de organizaciones registradas</span>
  <strong>{{ $total }}</strong>
</div>

<div class="table-responsive shadow-sm rounded">

  <table class="table table-hover align-middle mb-0 bg-white">
    <thead class="bg-light">
      <tr>
        <th>Nombre</th>
        <th>Usuario</th>
        <th>Correo</th>
        <th class="text-center">Acciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($organizaciones as $org)
        <tr>
          <td>{{ $org->nombre }}</td>
          <td>{{ $org->user->username }}</td>
          <td>{{ $org->user->email }}</td>
          <td class="text-center">
            <a href="{{ route('admin.organizaciones.edit', $org) }}"
               class="btn btn-sm btn-primary">
              <i class="bx bx-edit"></i> Editar
            </a>
            <form method="POST" action="{{ route('admin.organizaciones.destroy', $org) }}"
                  class="d-inline">
              @csrf
              @method('DELETE')
             <form method="POST" action="{{ route('admin.organizaciones.destroy', $org) }}"
      class="d-inline delete-form">
  @csrf
  @method('DELETE')
  <button type="button" class="btn btn-sm btn-danger btn-delete">
    <i class="bx bx-trash"></i> Eliminar
  </button>
</form>

            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<!-- Paginación -->
<div class="d-flex justify-content-center mt-3">
  {{ $organizaciones->links('pagination::bootstrap-5') }}
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const deleteButtons = document.querySelectorAll(".btn-delete");

  deleteButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const form = this.closest("form");

      Swal.fire({
        title: "¿Estás seguro?",
        text: "¡Esta acción no se puede deshacer!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    });
  });
});
</script>



	{{-- <footer class="footer">
		<span class="text"> <a href="#">LuihV</a> | Panel de Admin</span>
	</footer> --}}
</body>
</html>
