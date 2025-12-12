<!-- Valores relacionales comparan dos valores, si es mayor, menor, igual, etc.
> mayor		>= mayor o igual
< menor		<= menor o igual
== igual	!= distinto (signo ! seguido de =)
 === triple igualdad
 -->
<?php
if ($_POST) {
	$valorA = $_POST['valorA'];
	$valorB = $_POST['valorB'];
	if ($valorA > $valorB) {
		echo "El valor de A es mayor que el valor de B";
	} else {
		echo "El valor de A es igual al de B";
	}
}
 ?>
<!-- Página html -->
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Ejercicio 12 | If else</title>
</head>
<body>
	<form action="ejercicio12.php" method="post">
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