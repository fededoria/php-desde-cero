<!-- if anidados : son estructuras if dentro de otras estructuras if -->
<?php
if ($_POST) {
	$valorA = $_POST['valorA'];
	$valorB = $_POST['valorB'];
	// creamos la operación suma ↓
	$suma = $valorA + $valorB;
	echo "El resultado de la suma es entre ".$valorA. " y ".$valorB . " es: ". $suma ."<br/>";

	// creamos la operación resta ↓
	$resta = $valorA - $valorB;
	echo "Resta de $valorA - $valorB es: $resta .<br/>";

	// creamos la operación division ↓
	$division = $valorA / $valorB;
	echo "Division de $valorA / $valorB es: $division .<br/>";

	// creamos la operación multiplicacion ↓
	$multiplicacion = $valorA * $valorB;
	echo "Multiplicacion de $valorA * $valorB es: $multiplicacion .<br/>";

	if ($valorA == $valorB) {
		echo "el valor de A es igual al valor de B.<br/>";

		if ($valorA == 4) {
			echo "el valor de A es 4";
		}
		if ($valorA == 5) {
			echo "el valor de A es 5";
		}
	}

	// Podemos usar operadores lógicos para verificar dos condiciones en un único if ↓
	if ( ($valorA == $valorB) && ($valorA == 4)) {
		echo "El valor de A es igual al valor de B, y confirmamos que es 4";
	}

}
 ?>
<!-- Página html -->
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Ejercicio 8 | Operadores aritméticos</title>
</head>
<body>
	<form action="ejercicio11.php" method="post">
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