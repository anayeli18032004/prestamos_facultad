// Cuando la página cargue
document.addEventListener('DOMContentLoaded', function() {
    // Para cada checkbox de equipo
    const checkboxes = document.querySelectorAll('.equipo-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // Obtener qué equipo es
            const equipo = this.dataset.equipo;
            // Buscar su campo de cantidad
            const cantidadInput = document.querySelector(`.cantidad-input[data-equipo="${equipo}"]`);
            
            if (this.checked) {
                // Si está marcado, habilitar el campo y poner 1
                cantidadInput.disabled = false;
                cantidadInput.value = 1;
                cantidadInput.min = 1;
            } else {
                // Si no está marcado, deshabilitar y poner 0
                cantidadInput.disabled = true;
                cantidadInput.value = 0;
            }
        });
    });
});