<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $errores = [];

    if (empty($nombre) || empty($email) || empty($password)) {
    $errores[] = "Todos los campos son obligatorios.";
    }

    if (strlen($password) < 6) {
    $errores[] = "La contraseña debe tener al menos 6 caracteres.";
    }

    if (count($errores) > 0) {
    foreach ($errores as $error) {
        echo $error . "<br>";
    }
    } else {
    // Procesar el registro en la base de datos u otras acciones
    echo "¡Registro exitoso!";
    }
}
