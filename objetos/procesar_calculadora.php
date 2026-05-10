<?php
// objetos/procesar_calculadora.php
require_once '../clases/Calculadora.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $num1 = $_POST['num1'] ?? 0;
        $num2 = $_POST['num2'] ?? 0;
        $operacion = $_POST['operacion'] ?? '';

        if (!is_numeric($num1) || !is_numeric($num2) || empty($operacion)) {
            throw new Exception("Todos los campos son obligatorios y deben ser números.");
        }

        $calculadora = new Calculadora($num1, $num2, $operacion);
        $resultado = $calculadora->calcular();
        
        $msg = "El resultado de la $operacion es: " . number_format($resultado, 2);
        $tipo = "success";
        
    } catch (Exception $e) {
        $msg = $e->getMessage();
        $tipo = "danger";
    }
    
    // Redireccionar con los datos
    header("Location: ../paginas/calculadora.php?msg=" . urlencode($msg) . "&tipo=" . $tipo);
    exit();
} else {
    header("Location: ../paginas/calculadora.php");
    exit();
}
?>
