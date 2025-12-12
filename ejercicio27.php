<?php
/* métodos estáticos
Pueden llamarse sin tener una instancia.
Los ORM utilizan esta característica
*/
class UnaClase{
    public static function unMetodo(){
        echo "Hola, soy un método estático!";
    }
}
// Forma "normal" creando la instancia primero y luego accediendo al método:
$objEstatico = new UnaClase();
$objEstatico -> unMetodo();

// Accediendo al método sin crear instancia
UnaClase::unMetodo();
/* OBSERVACIONES
La sintaxis es: `nombre clase :: nombre método`
Sólo se puede usar cuando el método fue definido como estático usando la palabra reservada `static`
*/
 ?>
