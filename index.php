<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Soluciones Web</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="CSS/estilos.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Soluciones Web IA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="paginas/calculadora.php">Calculadora</a></li>
                    <li class="nav-item"><a class="nav-link" href="paginas/promedio.php">Promedio</a></li>
                    <li class="nav-item"><a class="nav-link" href="paginas/temperatura.php">Temperatura</a></li>
                    <li class="nav-item"><a class="nav-link" href="paginas/edad.php">Edad</a></li>
                    <li class="nav-item"><a class="nav-link" href="paginas/geometria.php">Geometría</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold">Bienvenido al Dashboard</h1>
            <p class="lead text-muted">Selecciona una de las herramientas matemáticas y utilidades disponibles.</p>
        </div>

        <div class="row g-4">
            <!-- Calculadora -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="https://images.unsplash.com/photo-1587145820266-a5951ee6f620?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Calculadora" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Calculadora Básica</h5>
                        <p class="card-text text-muted">Realiza operaciones aritméticas fundamentales como suma, resta, multiplicación y división de manera rápida.</p>
                        <a href="paginas/calculadora.php" class="btn btn-primary mt-auto">Abrir Solución</a>
                    </div>
                </div>
            </div>

            <!-- Promedio -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Promedio Notas" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Promedio de Notas</h5>
                        <p class="card-text text-muted">Calcula el promedio académico ingresando múltiples calificaciones y obtén tu rendimiento.</p>
                        <a href="paginas/promedio.php" class="btn btn-primary mt-auto">Abrir Solución</a>
                    </div>
                </div>
            </div>

            <!-- Temperatura -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="https://images.unsplash.com/photo-1504386106331-3e4e71712b38?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Termómetro" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Conversor de Temperatura</h5>
                        <p class="card-text text-muted">Convierte fácilmente grados Celsius a Fahrenheit y viceversa con precisión.</p>
                        <a href="paginas/temperatura.php" class="btn btn-primary mt-auto">Abrir Solución</a>
                    </div>
                </div>
            </div>

            <!-- Edad -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="https://images.unsplash.com/photo-1512401675710-8646b95c37fb?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Calendario" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Cálculo de Edad</h5>
                        <p class="card-text text-muted">Ingresa una fecha de nacimiento y descubre la edad exacta en años, meses y días.</p>
                        <a href="paginas/edad.php" class="btn btn-primary mt-auto">Abrir Solución</a>
                    </div>
                </div>
            </div>

            <!-- Geometría -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Geometría" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Área de Figuras</h5>
                        <p class="card-text text-muted">Calcula el área de figuras geométricas básicas como cuadrados, rectángulos, círculos y triángulos.</p>
                        <a href="paginas/geometria.php" class="btn btn-primary mt-auto">Abrir Solución</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto">
        <div class="container">
            <p class="mb-0">Proyecto Web con IA &copy; <?php echo date('Y'); ?></p>
            <small class="text-muted">Prompts utilizados para generar esta solución: "Crea un dashboard Bootstrap 5", "Aplica diseño moderno CSS", "Estructura POO PHP".</small>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="JS/scripts.js"></script>
</body>
</html>
