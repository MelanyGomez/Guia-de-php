<?php
    class Coche {
        // Propiedades
        public $marca;
        public $modelo;

        // Métodos
        public function conducir() {
            echo "El coche {$this->marca} {$this->modelo} está en movimiento.";
        }
    }

    $miCoche = new Coche();
    $miCoche->marca = "Toyota";
    $miCoche->modelo = "Corolla";
    $miCoche->conducir();
?>