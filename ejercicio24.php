<?php
/*
Clases
Son como plantillas que permiten crear objetos de similares características, los objetos creados a partir de estas clases se dice que son "instancias" de la "clase".
Las clases pueden contener variables y métodos (son funciones dentro de las clases).
Las clases son un pilar fundamental de la Programación Orientada a Objetos (POO).
*/

class Persona {

	public $nombre; // propiedades

	public function asignarNombre($nuevoNombre){	// método

		$this -> nombre = $nuevoNombre;
	}

	// agrega un método para no tener que usar "echo" después
	public function imprimirNombre(){
		echo "Hola soy ". $this -> nombre;
	}
}

$objAlumno = new Persona(); // creación del objeto (instancia)

$objAlumno -> asignarNombre("Rocky");	// invocamos al método del objeto

echo $objAlumno -> nombre;	// imprime en pantalla la variable "nombre" del objeto $objAlumno. Muestra "Rocky"
echo "</br>";


// Creamos otro objeto ↓
$objAlumno2 = new Persona();

$objAlumno2 -> asignarNombre("Rambo");	// asignamos el valor de la variable o propiedad "nombre" del objeto, en este caso "Rambo"
$objAlumno2 -> imprimirNombre();	// llama a la función que imprime el nombre

/*
Notar como:
- la flecha -> permite acceder a propiedades y métodos del objeto creado.
- las propiedades y métodos definidos como "public" pueden ser llamdos afuera de la clase
	- los definidos como "private" solamente pueden usarse adentro de la clase que lo definió
	- los definidos como "protected" sirven para encapsular datos que queremos proteger. Sólo se pueden acceder desde la misma clase y las heredadas de éstas
*/
	