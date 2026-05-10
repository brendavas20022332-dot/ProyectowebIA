<?php
// clases/Calculadora.php

class Calculadora {
    private $num1;
    private $num2;
    private $operacion;

    public function __construct($num1, $num2, $operacion) {
        $this->num1 = floatval($num1);
        $this->num2 = floatval($num2);
        $this->operacion = $operacion;
    }

    public function calcular() {
        switch ($this->operacion) {
            case 'suma':
                return $this->num1 + $this->num2;
            case 'resta':
                return $this->num1 - $this->num2;
            case 'multiplicacion':
                return $this->num1 * $this->num2;
            case 'division':
                if ($this->num2 == 0) {
                    throw new Exception("Error: No se puede dividir por cero.");
                }
                return $this->num1 / $this->num2;
            default:
                throw new Exception("Operación no válida.");
        }
    }
}
?>
