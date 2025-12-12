<?php
// Conectar base de datos MySQL
$servidor = "localhost"; // 127.0.0.1
$usuario = "root";
$contrasenia = "1234";
$db = "myapp";


// try and catch → si no sucede nada (try) conecta la base de datos, si sucede algo mal (catch) haremos algo al respecto

try {
    $conexion=new PDO("mysql:host=$servidor;dbname=album", $usuario, $contrasenia);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // sirve para manejar errores
// lo siguiente hará que cada que recargue la página se crea un nuevo campo en la base de datos
    $sql="INSERT INTO album.fotos (nombre, ruta) VALUES ('jugando con la programación', 'foto.jog');";
    $conexion->exec($sql);
// hasta acá
    echo "Conexión establecida"; // se muestra si no hubieron errores
} catch (Exception $error) {
    echo "Conexión errónea".$error;
}

// PDO es una clase que permite conectarme a la base de datos. En XAMPP viene presinstalado, revisar en otros entornos de desarrollo si la librería PDO ya está instalada. En MySQL he creado una db (database) de nomre "album"

/*
// ------------- OTRA FORMA -------------
$conexion = mysqli_connect($servidor,$usuario,$contrasenia,$db);
if (!$conexion){
    die("Conexión fallo: " . mysqli_connect_error());
}else{
    echo "Conexión con exito";
}
// ------------- OTRA FORMA -------------
*/

 ?>