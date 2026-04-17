<?php
	class conectar
	{
		private $servidor="localhost";
		private $usuario="root";
		private $bd="uptebapp";
		private $pass="";

		public function conexion()
		{
			$conexion =mysqli_connect($this->servidor,
									  $this->usuario,
									  $this->pass,
									  $this->bd);
			return $conexion;
		}
	}

?>
