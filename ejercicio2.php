<?php
	/* El método _POST permite recepcionar información en php
	creamos una variable $nombre que usando el método _POST tomará información de un elemento al que llamamos 'txtNombre'.

	Creamos un formulario en html con el método post y el action 'ejercicio2.php', es decir le decimos que los datos ingresados en él los lleve al fichero 'ejercicio2.php' (que en este caso es el mismo fichero).
		Vamos a ingresar el nombre del usuario en el formulario con
		- imput tipo texto
		- atributo name="txtNombre" es decir el parámetro de la variable que definimos en php
	*/
	/* Lógica:

	$nombre = $_POST['txtNombre']; // Recibe info del formulario html
	echo "Hola " . $nombre; // Muestra la info recibida
	*/

	/*
	Así como está nos mostrará un mensaje de error al inicio de la carga de la página diciendo de que la variable txtNombre no existe.
	Esto no es un error como tal, sino que como AÚN no se rellenó el formulario y se lo envió entonces aún no se creo la variable txtNombre a la que estamos llamando.
	Solución:
		Encerramos la lógica en un condicional if preguntando la existencia de la variable en conflicto.
		- Si la variable existe (es true) entonces ejecuta la lógica de la recepción del formulario
		- Si no existe entonces no hace nada
	*/
	if ($_POST) {
		$nombre = $_POST['txtNombre']; // Recibe info del formulario html
		echo "Hola " . $nombre; // Muestra la info recibida
	}

 ?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<form action="ejercicio2.php" method="post">
		Nombre:
		<input type="text" name="txtNombre">
		<br/>
		<input type="submit" value="Enviar">
	</form>
</body>
</html>