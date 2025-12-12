<!-- Valores relacionales comparan dos valores, si es mayor, menor, igual, etc.
&& and → deben cumplirse ambas condiciones para ser true
|| or → debe cumplirse al menos una condición para ser true
xxxxxx		!| xor
 -->
<?php
if ($_POST) {
	$valorA = $_POST['valorA'];
	$valorB = $_POST['valorB'];
	if ( ($valorA != $valorB) && ($valorA > $valorB) ) {
		echo "El valor de A es mayor que el valor de B y también es mayor";
	}
}
 ?>
<!-- Página html -->
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Ejercicio 10 | Operadores Lógicos</title>
</head>
<body>
	<form action="ejercicio10.php" method="post">
		Valor A:
		<input type="text" name="valorA" id="">
		<br/>
		Valor B:
		<input type="text" name="valorB" id="">
		<br>
		<input type="submit" name="Calcular" id="">
	</form>
</body>
</html>