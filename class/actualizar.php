<?php

	require_once '../db/conexion.php';
	require_once '../controller/metodos.php';
	
	$username=$_POST['username'];
	$name=$_POST['name'];
	$lastname= $_POST['lastname'];
	$password= $_POST['password'];
	$email= $_POST['email'];
	$rol_name =$_POST['role_name'];
	$id =$_POST['id'];

	$datos= array(
				$username,
				$name,
				$lastname,
				$password,
				$email,
				$rol_name,
				$id);

	$obj=new metodo();
	if($obj->actualizarDatos($datos)==1){
		echo "<script>
			alert('Datos actualizados');
			window.location = '../admin/users.php';
		</script>";
		}
		else{
			echo "<script>
				alert('Fallo al actualizar');
				window.location = '../admin/users.php';
			</script>";
		}



?>