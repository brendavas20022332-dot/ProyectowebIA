<?php
// objetos/procesar_temperatura.php
require_once '../clases/Temperatura.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $valor = $_POST['valor'] ?? '';
        $tipoOriginal = $_POST['tipo'] ?? '';

        if (!is_numeric($valor) || empty($tipoOriginal)) {
            throw new Exception("Ingrese un valor numérico y seleccione el tipo de temperatura.");
        }

        $temperatura = new Temperatura($valor, $tipoOriginal);
        $resultado = $temperatura->convertir();
        $tipoDestino = $temperatura->getTipoDestino();
        
        $msg = "La conversión de $valor" . ($tipoOriginal == 'C' ? '°C' : '°F') . " es igual a: " . number_format($resultado, 2) . $tipoDestino;
        $tipo = "success";
        
    } catch (Exception $e) {
        $msg = $e->getMessage();
        $tipo = "danger";
    }
    
    header("Location: ../paginas/temperatura.php?msg=" . urlencode($msg) . "&tipo=" . $tipo);
    exit();
} else {
    header("Location: ../paginas/temperatura.php");
    exit();
}
?>
