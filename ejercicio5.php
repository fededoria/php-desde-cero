<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Ejercicio 5</title>
</head>
<body>
	<form action="ejercicio5.php" method="post">
		Nombre:
		<input type="text" name="txtNombre">
		<br/>

		Apellido:
		<input type="text" name="txtApellido">
		<br/>

		<input type="submit" value="Enviar">
	</form>
</body>
</html>

<?php
	/* Concatenación y string

	*/
	if ($_POST) {
		$txtNombre = $_POST['txtNombre'];
		$txtApellido = $_POST['txtApellido'];
		echo "Hola " .$txtNombre." ".$txtApellido; // concatenamos string con variable con espacio con variable
	}

 ?>
