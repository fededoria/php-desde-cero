<!--
En el ejercicio2 enviamos y recibimos información en el mismo fichero ejercicio2.php
Ahora vamos a hacer la misma acción pero usando ficheros distintos:
- ejercicio3.html → tendrá el formulario que enviará la información
- ejercicio3.php → recibirá la información
 -->

<?php
if ($_GET) {
	$nombre = $_GET['nombre'];
	echo "Hola " . $nombre;
}
 ?>

 <!--
 Diferencia métodos get y post
Los dos hacen los mismo, reciben datos, la única diferencia es que `get` muestra los datos recibidos en la url (la barra de dirección del navegador)
El método `post` no muestra los datos en la url

Pero ojo, eso no quiere decir que `post` sea más seguro que `get`. Accediendo a las herramientas de desarrollador del navegador se pueden ver los datos enviados sin problema.
  -->