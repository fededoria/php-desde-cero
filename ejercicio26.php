<?php
/*
CONSTRUCTOR
Permite crear un objeto a partir de un dato inicial, es decir que por más que tenga un método que asigne valor a un variable la salteamos y lo asignamos al inicio.
*/
class Persona {

	public $nombre; // propiedades
	private $edad;
	protected $altura;

// usamos el CONSTRUCTOR ↓
	function __construct($nuevoNombre)
	{
		$this -> nombre = $nuevoNombre;
	}

	public function asignarNombre($nuevoNombre){
		$this -> nombre = $nuevoNombre;
	}

	public function imprimirNombre(){
		echo "Hola soy ". $this -> nombre;
	}
	public function mostrarEdad(){
		$this -> edad = 20;
		return $this -> edad;
	}
}

/* Forma separada, más larga
- Primero creamos el objeto:
	$objAlumno = new Persona();
- Luego llamamos el método interno:
	$objAlumno -> asignarNombre("Rocky");
*/

// creamos un objeto usando el constructor
$objAlumno2 = new Persona("Rambo");
$objAlumno2 -> imprimirNombre();

// Podemos ver como usando el constructor se asigna el nombre directamente al crear el objeto