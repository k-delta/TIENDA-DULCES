<?php

	include("../ConexionPDO/conexion.php");

	$Id=$_GET["Id"];

	$base->query("DELETE FROM productos_chocolate WHERE ID='$Id'");
	
	header("Location:../CRUD_chocolate.php");

?>