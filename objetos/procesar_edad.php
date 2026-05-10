<?php
// objetos/procesar_edad.php
require_once '../clases/Edad.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $fechaNacimiento = $_POST['fecha_nacimiento'] ?? '';

        if (empty($fechaNacimiento)) {
            throw new Exception("Por favor seleccione una fecha de nacimiento.");
        }

        $edadObj = new Edad($fechaNacimiento);
        $resultado = $edadObj->calcularEdad();
        
        $msg = "Tu edad exacta es: " . $resultado['anios'] . " años, " . $resultado['meses'] . " meses y " . $resultado['dias'] . " días.";
        $tipo = "success";
        
    } catch (Exception $e) {
        $msg = $e->getMessage();
        $tipo = "danger";
    }
    
    header("Location: ../paginas/edad.php?msg=" . urlencode($msg) . "&tipo=" . $tipo);
    exit();
} else {
    header("Location: ../paginas/edad.php");
    exit();
}
?>
