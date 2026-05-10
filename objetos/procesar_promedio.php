<?php
// objetos/procesar_promedio.php
require_once '../clases/Promedio.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $n1 = $_POST['nota1'] ?? '';
        $n2 = $_POST['nota2'] ?? '';
        $n3 = $_POST['nota3'] ?? '';

        if (!is_numeric($n1) || !is_numeric($n2) || !is_numeric($n3)) {
            throw new Exception("Por favor ingrese valores numéricos válidos para las notas.");
        }

        $promedio = new Promedio([$n1, $n2, $n3]);
        $resultado = $promedio->calcularPromedio();
        $estado = $promedio->estadoAprobacion(); // Por defecto 60 es aprobado
        
        $msg = "Su promedio es: " . number_format($resultado, 2) . " - Estado: " . $estado;
        $tipo = ($estado == "Aprobado") ? "success" : "danger";
        
    } catch (Exception $e) {
        $msg = $e->getMessage();
        $tipo = "danger";
    }
    
    header("Location: ../paginas/promedio.php?msg=" . urlencode($msg) . "&tipo=" . $tipo);
    exit();
} else {
    header("Location: ../paginas/promedio.php");
    exit();
}
?>
