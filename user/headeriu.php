<!-- Encabezado parcial para las páginas de usuario. --><!-- Encabezado de usuario autenticado: muestra la barra lateral y protege las páginas de acceso directo. -->
<body>


	<!-- SIDEBAR -->
	<section id="sidebar">
		<a href="#" class="brand">
			<i class='bx'><img src="../assets/img/upteb.svg" alt="upteb.svg"width="30" height="30"></i>
			<span class="text">UPTEBapp</span>
		</a>
		<ul class="side-menu top">
			
			<li class="item-menu">
				<a href="iu.php">
					<i class='bx bxs-dashboard' ></i>
					<span class="text">Inicio</span>
				</a>
			</li>
			<li class="item-menu">
				<a href="Asistencias.php">
					<i class='bx bx-list-check'></i>
					<span class="text">Asistencias</span>
				</a>
			</li class="item-menu">
		</ul>
		<ul class="side-menu">
			<li class="item-menu">
				<a href="settings.php">
					<i class='bx bxs-cog' ></i>
					<span class="text">Configuraciones</span>
				</a>
			</li>
			<li class="item-menu">
				<a href="../controller/logout.php" class="logout">
					<i class='bx bxs-log-out-circle' ></i>
					<span class="text">Salir</span>
				</a>
			</li>
		</ul>
	</section>
	<!-- SIDEBAR -->



	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu' ></i>
			<form action="#">
				<div class="form-input">
					<input type="search" placeholder="Buscar...">
					<button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
				</div>
			</form>
			<input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label>
			<a href="perfil.php" class="profile">
			<img src="../assets/img/upteb.svg" alt="upteb.svg"width="30" height="30">
			</a>
		</nav>
		<!-- NAVBAR -->