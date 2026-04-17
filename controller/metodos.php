<?php

 /**
  * 
  */
 class metodo{
 	
 	public function mostrarDatos($sql)
 	{
 		$c = new conectar();
 		$conexion=$c->conexion();

 		$result=mysqli_query($conexion,$sql);

 		return mysqli_fetch_all($result,MYSQLI_ASSOC);

 	}

 	public function insertarDatos($datos){

 		$c= new conectar(); 
 		$conexion=$c->conexion();

 		$sql="INSERT into usuarios (name,password,telefono)
 									values('$datos[0]','$datos[1]','$datos[2]')";

 			return $result=mysqli_query($conexion,$sql);
	}

	public function actualizarDatos($datos){

 		$c= new conectar(); 
 		$conexion=$c->conexion();

		$sql =" UPDATE users AS us JOIN info_user AS inf ON us.user_id = inf.user_id JOIN roles AS rol ON us.role_id = rol.role_id SET us.username='$datos[0]',
		name_us='$datos[1]',user_lastname='$datos[2]',user_password='$datos[3]',user_email='$datos[4]',us.role_id='$datos[5]' WHERE us.user_id='$datos[6]'"; 

 		return $result=mysqli_query($conexion,$sql);
		}

	public function eliminarDatos($id){

 		$c= new conectar(); 
 		$conexion=$c->conexion();
 
 		$id=$_GET["id"];
	
 		$sql ="DELETE from users where user_id='$id'";

 		return $result=mysqli_query($conexion,$sql);
		
		}

	public function validarDatos($datos){

		$c= new conectar();
		$conexion=$c->conexion();

		$sql = "SELECT * from usuarios where name ='$datos[0]'and password='$datos[1]'";
		
		$result=mysqli_query($conexion,$sql);

		return $filas = mysqli_num_rows($result);

		mysqli_free_result($result);
		mysqli_close($conexion);
		}


 	}
?>