<?php
// clases/Edad.php

class Edad {
    private $fechaNacimiento;

    public function __construct($fechaNacimiento) {
        // Validar formato YYYY-MM-DD
        $this->fechaNacimiento = new DateTime($fechaNacimiento);
    }

    public function calcularEdad() {
        $hoy = new DateTime();
        if ($this->fechaNacimiento > $hoy) {
            throw new Exception("La fecha de nacimiento no puede ser en el futuro.");
        }
        $diferencia = $hoy->diff($this->fechaNacimiento);
        
        return [
            'anios' => $diferencia->y,
            'meses' => $diferencia->m,
            'dias' => $diferencia->d
        ];
    }
}
?>
