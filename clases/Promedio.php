<?php
// clases/Promedio.php

class Promedio {
    private $notas = [];

    public function __construct($notas) {
        // Asegurar que sea un array de números
        foreach ($notas as $nota) {
            $this->notas[] = floatval($nota);
        }
    }

    public function calcularPromedio() {
        if (count($this->notas) === 0) {
            throw new Exception("No hay notas para calcular el promedio.");
        }
        
        $suma = array_sum($this->notas);
        return $suma / count($this->notas);
    }

    public function estadoAprobacion($promedioMinimo = 60) {
        $promedio = $this->calcularPromedio();
        return $promedio >= $promedioMinimo ? "Aprobado" : "Reprobado";
    }
}
?>
