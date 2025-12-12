<?php
// VARIABLES
$edad = 32;
echo $edad . "</br>"; // br es solo un salto de línea en html

$edad = 40; // reasignamos otro valor a la variable 'edad'
echo $edad;

// CONSTANTES, no se usa $ para definirlas ni para usarlas
define("NOMBRE", "ROCKY"); // palabra reservada `define`. Parámetros nombre y valor de la constante.
echo NOMBRE;

// NOMBRE = "Rambo"; Esto es inválido, no se puede cambiar una constante

 ?>