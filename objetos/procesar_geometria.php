<?php
// objetos/procesar_geometria.php
require_once '../clases/Geometria.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $figura = $_POST['figura'] ?? '';
        $param1 = $_POST['param1'] ?? '';
        $param2 = $_POST['param2'] ?? '0'; // Opcional dependiendo de figura

        if (empty($figura) || !is_numeric($param1) || !is_numeric($param2)) {
            throw new Exception("Seleccione una figura y llene los campos requeridos correctamente.");
        }

        $geometria = new Geometria($figura, $param1, $param2);
        $area = $geometria->calcularArea();
        
        $msg = "El área del " . htmlspecialchars($figura) . " es: " . number_format($area, 2) . " unidades cuadradas.";
        $tipo = "success";
        
    } catch (Exception $e) {
        $msg = $e->getMessage();
        $tipo = "danger";
    }
    
    header("Location: ../paginas/geometria.php?msg=" . urlencode($msg) . "&tipo=" . $tipo);
    exit();
} else {
    header("Location: ../paginas/geometria.php");
    exit();
}
?>
