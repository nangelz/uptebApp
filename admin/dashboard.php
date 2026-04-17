<?php
require_once ("../header.php");
require_once ("header.php");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "uptebapp";

// Crea una conexión a la base de datos
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica si hay errores en la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Consulta para contar la cantidad de usuarios
$sql = "SELECT COUNT(*) AS total_usuarios FROM users"; // Cambia 'usuarios' por el nombre de tu tabla

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Obtiene el resultado de la consulta
    $row = $result->fetch_assoc();
    $totalUsuarios = $row["total_usuarios"];
} else {
   
}

// Cierra la conexión
$conn->close();

?>
 
<!-- MAIN -->
<main>
			<div class="head-title">
				<div class="left">
					<h1>Escritorio</h1>
				</div>
			</div>

			<ul class="box-info">
				<li>
					<i class='bx bxs-calendar-check' ></i>
					<span class="text">
						<h3>1020</h3>
						<p>Asistencias realizadas</p>
					</span>
				</li>
				<li>
					<i class='bx bxs-group' ></i>
					<span class="text">
						<h3><?php echo $totalUsuarios ?></h3>
						<p>Usuarios</p>
					</span>
				</li>
				<li>
					<i class='bx bxs-group' ></i>
					<span class="text">
						<h3>2543</h3>
						<p>Cantidad de grupos creados</p>
					</span>
				</li>
			</ul>

</main>
</section>

		
	

<?php
require_once("../footer.php");
?>
