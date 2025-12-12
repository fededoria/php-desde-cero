<?php
/*
Clases | HERENCIA
*/

class Persona {

	public $nombre; // propiedades
    private $edad;
    protected $altura;

	public function asignarNombre($nuevoNombre){	// método
		$this -> nombre = $nuevoNombre;
	}

	// agrega un método para no tener que usar "echo" después
	public function imprimirNombre(){
		echo "Hola soy ". $this -> nombre;
	}

    public function motrarEdad(){
    $this -> edad = 25;
    return $this -> edad;
    }
}

$objAlumno = new Persona(); // creación del objeto (instancia)
$objAlumno -> asignarNombre("Rocky");	// invocamos al método del objeto
$objAlumno -> imprimirNombre();
$objAlumno -> motrarEdad();   // invocamos al método del objeto
echo $objAlumno -> motrarEdad();

echo '</br>';

// ------------------------------------------------------
// Creamos una nueva clase heredada de la clase Persona ↓
class Trabajador extends Persona{
    public $puesto;
    public function presentarseComoTrabajador(){
        echo "Hola, soy ". $this -> nombre . " y soy " . $this -> puesto;
    }
}
// la clase Trabajador tiene las mismas propiedades y métodos que la clase Persona, lo que permite REUTILIZARLA

$objTrabajador = new Trabajador();
// Como hereda las mismas propiedades y métodos entonces los usamos:
$objTrabajador -> asignarNombre("John Rambo");  // heredada
$objTrabajador -> puesto = "Soldado del US Army";
$objTrabajador -> presentarseComoTrabajador();
