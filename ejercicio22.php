<?php
// Array asocitivo, asocian un key con un valor, el key o llave es un string

$frutas = array ( "f" => "fresa", "m" => "manzana", "p" => "pera" );
print_r($frutas);

// Mostrar todos los elementos en arrays asociativos usando `foreach`

// Mostramos los índices o claves
foreach ($frutas as $key => $fruta) {
	echo $key. "<br/>";
}

// Mostramos los valores de cada clave
foreach ($frutas as $key => $fruta) {
	echo $fruta. "<br/>";
}

// También podemos acceder a los valores de la manera tradicional
foreach ($frutas as $key => $fruta) {
	echo $frutas[$key] . "<br/>";
}

// La manera más adecuada es usar directamente $fruta es decir la clave recorrida
 ?>