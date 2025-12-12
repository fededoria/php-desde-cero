<?php
// Funciones de fechas
/*
La función `date` devuelve un caden formateada según el formato dado usando el parámetro de tipo integer `timestamp` dado o el momento actual si no se da una marca de tiempo. En otras palabras, `timestamp` es opcionl y por defecto es el valor de `time()`.
*/
$hoy = date("Y - m - d");
// donde Y es year, año		m es moth, año		d es day, día
echo $hoy;
 ?>