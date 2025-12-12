<!--
Funciones
Son instrucciones que podemos usar varias veces -->
<?php
// función `imprimirNombre` con argumento $nombre
function imprimirNombre($nombre){
	// instrucciones
	echo "Hola ". $nombre. "<br/>";
 }

// Llamar a la función
 imprimirNombre("Rocky");
 imprimirNombre("Rambo");

// ++++++ Misma función pero con más de un argumento ↓ ++++++
function mostrarNombreApellido( $miNombre, $miApellido) {
	echo "Nombre ". $miNombre. " y apellido ". $miApellido;
}

mostrarNombreApellido("Arnold", "Swarzeneger");
?>
