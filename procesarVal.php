<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    
    $errores = [];
    
    if (empty($nombre)) {
      $errores[] = "El nombre es obligatorio.";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errores[] = "El email no es válido.";
    }
    
    if (count($errores) > 0) {
      foreach ($errores as $error) {
        echo $error . "<br>";
      }
    } else {
      echo "¡Hola, $nombre! Tu email es $email.";
    }
}
