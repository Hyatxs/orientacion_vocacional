document.addEventListener('DOMContentLoaded', function() {
    var radios = document.querySelectorAll('input[type="radio"]');
    
    radios.forEach(function(radio) {
        radio.addEventListener('change', function() {
            if (this.checked) {
                this.parentNode.style.backgroundColor = '#007bff';
            } else {
                this.parentNode.style.backgroundColor = '';
            }
        });
    });

    document.getElementById('enviarRespuestasButton').addEventListener('click', function(event) {
        // Evitar que el formulario se envíe si no se han respondido todas las preguntas
        if (!validarRespuestas()) {
            event.preventDefault(); // Evitar el envío del formulario
            alert('Por favor, responde todas las preguntas antes de enviar.');
        }
    });

    function validarRespuestas() {
        var preguntas = document.querySelectorAll('.pregunta'); // Clase de las preguntas
        var todasRespondidas = true;

        preguntas.forEach(function(pregunta) {
            var respuestasSeleccionadas = pregunta.querySelectorAll('input[type="radio"]:checked');
            if (respuestasSeleccionadas.length === 0) {
                todasRespondidas = false;
            }
        });

        return todasRespondidas;
    }
});
