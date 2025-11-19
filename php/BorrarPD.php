<?php

	include("../ConexionPDO/conexion.php");

	$Id=$_GET["Id"];

	$base->query("DELETE FROM productos_dulces WHERE ID='$Id'");
	
	header("Location:../CRUD_dulces.php");

?>