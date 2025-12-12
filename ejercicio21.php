<?php
// Arreglo de índice numérico usando palabra reservada `array`

$frutas = array("Fresa", "Pera", "Manzana");
print_r($frutas);
echo "<br/>";

// Otra forma de crear arrays
$verduras = ["Brócoli", "Pepino", "Zapallo"];
print_r($verduras);
echo "<br/>";

// Mostrar TODOS los elementos del array
// usando for lo podemos hacer para arrays comunes, con índice numérico
for ($i=0; $i < 3; $i++) {
	echo $verduras[$i]."<br/>";
}


 ?>