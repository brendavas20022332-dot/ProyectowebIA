<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área de Figuras Geométricas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/estilos.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Soluciones Web IA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="calculadora.php">Calculadora</a></li>
                    <li class="nav-item"><a class="nav-link" href="promedio.php">Promedio</a></li>
                    <li class="nav-item"><a class="nav-link" href="temperatura.php">Temperatura</a></li>
                    <li class="nav-item"><a class="nav-link" href="edad.php">Edad</a></li>
                    <li class="nav-item"><a class="nav-link active" href="geometria.php">Geometría</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="solution-container">
                    <h2 class="text-center mb-4" style="color: var(--primary-color);">Área de Figuras Geométricas</h2>
                    
                    <?php if (isset($_GET['msg']) && isset($_GET['tipo'])): ?>
                        <div class="alert alert-<?php echo htmlspecialchars($_GET['tipo']); ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($_GET['msg']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="../objetos/procesar_geometria.php" method="POST" id="formGeometria">
                        <div class="mb-3">
                            <label for="figura" class="form-label">Seleccione Figura</label>
                            <select class="form-select" id="figura" name="figura" required onchange="actualizarCampos()">
                                <option value="" disabled selected>Elegir figura...</option>
                                <option value="cuadrado">Cuadrado</option>
                                <option value="rectangulo">Rectángulo</option>
                                <option value="triangulo">Triángulo</option>
                                <option value="circulo">Círculo</option>
                            </select>
                        </div>
                        <div class="mb-3" id="divParam1" style="display: none;">
                            <label for="param1" class="form-label" id="lblParam1">Lado / Base / Radio</label>
                            <input type="number" step="any" min="0" class="form-control" id="param1" name="param1">
                        </div>
                        <div class="mb-4" id="divParam2" style="display: none;">
                            <label for="param2" class="form-label" id="lblParam2">Altura</label>
                            <input type="number" step="any" min="0" class="form-control" id="param2" name="param2">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Calcular Área</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer mt-auto">
        <div class="container">
            <p class="mb-0">Proyecto Web con IA &copy; <?php echo date('Y'); ?></p>
            <small class="text-muted">Prompts utilizados para generar esta solución: "Formulario dinámico con JS", "Clase Geometría PHP".</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../JS/scripts.js"></script>
    <script>
        // Script específico para actualizar los campos según la figura
        function actualizarCampos() {
            const figura = document.getElementById('figura').value;
            const divParam1 = document.getElementById('divParam1');
            const divParam2 = document.getElementById('divParam2');
            const lblParam1 = document.getElementById('lblParam1');
            const param1 = document.getElementById('param1');
            const param2 = document.getElementById('param2');

            divParam1.style.display = 'block';
            param1.required = true;

            if (figura === 'cuadrado') {
                lblParam1.textContent = 'Lado';
                divParam2.style.display = 'none';
                param2.required = false;
                param2.value = '';
            } else if (figura === 'rectangulo' || figura === 'triangulo') {
                lblParam1.textContent = 'Base';
                divParam2.style.display = 'block';
                param2.required = true;
            } else if (figura === 'circulo') {
                lblParam1.textContent = 'Radio';
                divParam2.style.display = 'none';
                param2.required = false;
                param2.value = '';
            }
        }
    </script>
</body>
</html>
