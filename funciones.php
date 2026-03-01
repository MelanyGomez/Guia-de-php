<?php

//funcion sencilla sin parametros
function saludar() {
    echo "¡Hola, te estoy saludando desde una funcion!<br>";
}
saludar();
//funcion con parametros
function saludarPersona($nombre) {
    echo "¡Hola, $nombre! Bienvenido a la programación en PHP.<br>";
}
saludarPersona("Juan");
//funcion con retorno de valor
function sumar($a, $b) {
    return $a + $b;
}   
$resultado = sumar(5, 3);
echo "La suma de 5 y 3 es: $resultado<br>";


?>