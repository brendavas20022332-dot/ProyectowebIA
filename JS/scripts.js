// Validaciones adicionales en el cliente
document.addEventListener('DOMContentLoaded', function() {
    
    // Auto-cierre de alertas después de 5 segundos
    const alerts = document.querySelectorAll('.alert:not(.alert-dismissible)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            // Opacidad para transición suave (opcional, requiere css de fade)
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Validar formulario de notas
    const formPromedio = document.getElementById('formPromedio');
    if(formPromedio) {
        formPromedio.addEventListener('submit', function(e) {
            const notas = document.querySelectorAll('.nota-input');
            let valid = true;
            notas.forEach(input => {
                if(input.value < 0 || input.value > 100) { // Suponiendo escala 0-100
                    valid = false;
                }
            });
            if(!valid) {
                e.preventDefault();
                alert('Las notas deben estar en un rango válido (ej. 0-100 o 0-20 dependiendo de tu país). Ajusta si es necesario.');
            }
        });
    }
});
