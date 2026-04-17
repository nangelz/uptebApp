<?php 
	$id= $_GET['id'];

	require_once '../db/conexion.php';
	require_once '../controller/metodos.php';

	$obj = new metodo();
	if($obj-> eliminarDatos($id)==1){

		header("location:../admin/users.php");
	}else {
		echo 'fallo al eliminar';
	}




 ?>