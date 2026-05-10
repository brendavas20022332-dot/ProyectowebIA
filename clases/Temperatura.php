<?php
// clases/Temperatura.php

class Temperatura {
    private $valor;
    private $tipoOriginal; // 'C' para Celsius, 'F' para Fahrenheit

    public function __construct($valor, $tipoOriginal) {
        $this->valor = floatval($valor);
        $this->tipoOriginal = strtoupper($tipoOriginal);
    }

    public function convertir() {
        if ($this->tipoOriginal == 'C') {
            // Celsius a Fahrenheit
            return ($this->valor * 9/5) + 32;
        } elseif ($this->tipoOriginal == 'F') {
            // Fahrenheit a Celsius
            return ($this->valor - 32) * 5/9;
        } else {
            throw new Exception("Tipo de temperatura no válido. Use 'C' o 'F'.");
        }
    }
    
    public function getTipoDestino() {
        return $this->tipoOriginal == 'C' ? '°F' : '°C';
    }
}
?>
