<?php
// clases/Geometria.php

class Geometria {
    private $figura;
    private $param1; // Lado, base, o radio
    private $param2; // Altura (si aplica)

    public function __construct($figura, $param1, $param2 = 0) {
        $this->figura = strtolower($figura);
        $this->param1 = floatval($param1);
        $this->param2 = floatval($param2);
    }

    public function calcularArea() {
        if ($this->param1 < 0 || $this->param2 < 0) {
            throw new Exception("Los parámetros no pueden ser negativos.");
        }

        switch ($this->figura) {
            case 'cuadrado':
                return pow($this->param1, 2);
            case 'rectangulo':
                return $this->param1 * $this->param2;
            case 'triangulo':
                return ($this->param1 * $this->param2) / 2;
            case 'circulo':
                return pi() * pow($this->param1, 2);
            default:
                throw new Exception("Figura geométrica no soportada.");
        }
    }
}
?>
