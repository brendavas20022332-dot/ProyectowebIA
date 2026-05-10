<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promedio de Notas</title>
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
                    <li class="nav-item"><a class="nav-link active" href="promedio.php">Promedio</a></li>
                    <li class="nav-item"><a class="nav-link" href="temperatura.php">Temperatura</a></li>
                    <li class="nav-item"><a class="nav-link" href="edad.php">Edad</a></li>
                    <li class="nav-item"><a class="nav-link" href="geometria.php">Geometría</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="solution-container">
                    <h2 class="text-center mb-4" style="color: var(--primary-color);">Cálculo de Promedio</h2>
                    
                    <?php if (isset($_GET['msg']) && isset($_GET['tipo'])): ?>
                        <div class="alert alert-<?php echo htmlspecialchars($_GET['tipo']); ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($_GET['msg']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="../objetos/procesar_promedio.php" method="POST" id="formPromedio">
                        <div class="mb-3">
                            <label for="nota1" class="form-label">Nota 1</label>
                            <input type="number" step="0.01" min="0" class="form-control nota-input" id="nota1" name="nota1" required>
                        </div>
                        <div class="mb-3">
                            <label for="nota2" class="form-label">Nota 2</label>
                            <input type="number" step="0.01" min="0" class="form-control nota-input" id="nota2" name="nota2" required>
                        </div>
                        <div class="mb-4">
                            <label for="nota3" class="form-label">Nota 3</label>
                            <input type="number" step="0.01" min="0" class="form-control nota-input" id="nota3" name="nota3" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Calcular Promedio</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer mt-auto">
        <div class="container">
            <p class="mb-0">Proyecto Web con IA &copy; <?php echo date('Y'); ?></p>
            <small class="text-muted">Prompts utilizados para generar esta solución: "Crear formulario de notas", "Validar JS y PHP", "Diseño Bootstrap 5".</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../JS/scripts.js"></script>
</body>
</html>
