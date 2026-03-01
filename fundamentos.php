<?php
    //Salida de texto en consola
    echo "¡Hola, mundo!";
    //Variables
    $nombre = "Juan";
    $edad = 30;
    echo "Mi nombre es $nombre y tengo $edad años.";

    //Concatenación de cadenas
    $saludo = "Hola, " . $nombre . "!";
    echo $saludo;


    //Cadenas de texto
    $nombre = "Juan";
    $apellido = 'Pérez';

    //numeros
    $edad = 30;
    $altura = 1.75;
    
    //Booleanos
    $esEstudiante = true;
    $tieneTrabajo = false;

    //Arreglos
    $colores = array("rojo", "verde", "azul");
    echo $colores[0]; // Imprime "rojo" (solo el primer elemento)

    $frutas = array("manzana", "banana", "naranja");
    // Imprime todo el arreglo de frutas manteniendo el formato
    echo "<pre>";
    print_r($frutas);
    echo "</pre>";
    foreach ($frutas as $clave => $valor) {
    echo "$clave: $valor<br>";
    }   

    // Objetos
    class Persona {
    public $nombre;
    public $edad;
    }

    $persona = new Persona();
    $persona->nombre = "Juan";
    $persona->edad = 25;

    // Operadores aritméticos
    $a = 10;
    echo "El valor de a es: $a<br>";
    $b = 5;
    echo "El valor de b es: $b<br>";
    $suma = $a + $b;
    echo "La suma de $a y $b es: $suma<br>";
    $resta = $a - $b;
    echo "La resta de $a y $b es: $resta<br>";
    $multiplicacion = $a * $b;
    echo "La multiplicación de $a y $b es: $multiplicacion<br>";
    $division = $a / $b;
    echo "La división de $a y $b es: $division<br>";

    // Operadores de asignación
    $x = 10;
    $y = 5;
    $x += $y; // $x ahora es igual a 15

    // Operadores de comparación
    $a = 10;
    $b = 5;
    $igual = ($a == $b); // false
    $mayor = ($a > $b); // true
    $menor_o_igual = ($a <= $b); // false

    // Operadores lógicos
    $a = true;
    $b = false;
    $and = ($a && $b); // false
    $or = ($a || $b); // true
    $not = !$a; // false

    // Estructuras de control
    //if-else
    $edad = 18;
    if ($edad >= 18) {
        echo "Eres mayor de edad";
    } else {
        echo "Eres menor de edad";
    }

    //switch
    $opcion = 2;

    switch ($opcion) {
        case 1:
            echo "Opción 1 seleccionada";
            break;
        case 2:
            echo "Opción 2 seleccionada";
            break;
        default:
            echo "Opción no válida";
            break;
    }
    
    //Bucles
    // Bucle for
    for ($i = 0; $i < 5; $i++) {
        echo $i;
    }

    // Bucle while
    $i = 0;
    while ($i < 5) {
        echo $i;
        $i++;
    }

    // Bucle foreach
    $colores = array("rojo", "verde", "azul");
    foreach ($colores as $color) {
        echo $color;
    }

?>