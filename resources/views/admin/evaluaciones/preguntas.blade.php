<!-- resources/views/encuestas/preguntas.blade.php -->
@extends('admin.layout')

@section('title', 'Admin')
<link rel="stylesheet" href="{{ asset('css/crearencuesta.css') }}">
@section('content')
    <div class="content">
        <h1>Agregar Preguntas con Respuestas</h1>
        <div class="button-group">
            <button type="button" class="btn-primary" onclick="agregarPregunta('cerrada')">Agregar Pregunta Cerrada</button>
            <button type="button" class="btn-primary" onclick="agregarPregunta('abierta')">Agregar Pregunta Abierta</button>
            <button type="button" class="btn-primary" onclick="agregarPregunta('condicional_una_opcion')">Agregar Pregunta
                Condicional (Una Opción)</button>
            <button type="button" class="btn-primary" onclick="agregarPregunta('condicional_multiple_opcion')">Agregar
                Pregunta Condicional (Múltiples Opciones)</button>
        </div>
        <form action="{{ route('admin.guardarEncuesta') }}" method="POST">
            @csrf
            <input type="hidden" name="id_prueba" value="{{ $prueba->id_prueba }}">
            <div id="preguntas-container">
                <!-- Aquí se agregarán dinámicamente las preguntas y respuestas -->
            </div>
            <button type="submit" class="btn-success">Guardar Encuesta</button>
        </form>
    </div>

    <script>
        let preguntaCount = 0; // Contador para identificar cada pregunta

        function agregarPregunta(tipo) {
            preguntaCount++;
            const container = document.getElementById('preguntas-container');

            // Crear un contenedor para la pregunta
            const preguntaDiv = document.createElement('div');
            preguntaDiv.classList.add('pregunta');

            // Agregar el campo para la descripción de la pregunta
            preguntaDiv.innerHTML = `
            <div class="form-group">
                <label>Pregunta ${preguntaCount}</label>
                <input type="text" name="preguntas[${preguntaCount}][descripcion]" class="form-control" placeholder="Descripción de la pregunta" required>
                <input type="hidden" name="preguntas[${preguntaCount}][tipo]" value="${tipo}">
            </div>
        `;

            // Agregar campos adicionales según el tipo de pregunta
            if (tipo === 'cerrada' || tipo === 'condicional_una_opcion' || tipo === 'condicional_multiple_opciones') {
                preguntaDiv.innerHTML += `
                <div class="respuestas-${preguntaCount}">
                    <button type="button" class="btn-secondary" onclick="agregarRespuesta(${preguntaCount})">Agregar Respuesta</button>
                    <button type="button" class="btn-warning" onclick="cambiarTipoPregunta(${preguntaCount})">Cambiar Tipo de Pregunta</button>
                </div>
            `;
            }
            // Si la pregunta es condicional, agregar la lógica para preguntas adicionales
            if (tipo === 'condicional_una_opcion' || tipo === 'condicional_multiple_opcion') {
                preguntaDiv.innerHTML += `
                <div class="preguntas-adicionales-${preguntaCount}">
                    <div class="nota-adicional">
                        Obligatorio agregar al menos una pregunta adicional por cada respuesta seleccionada.
                    </div>
                    <div class="button-group">
                        <button type="button" class="btn-secondary" onclick="agregarPreguntaAdicional(${preguntaCount}, 'cerrada')">Agregar Pregunta Adicional Cerrada</button>
                        <button type="button" class="btn-secondary" onclick="agregarPreguntaAdicional(${preguntaCount}, 'abierta')">Agregar Pregunta Adicional Abierta</button>
                    </div>
                </div>
            `;
            }

            // Agregar la pregunta al contenedor
            container.appendChild(preguntaDiv);
        }

        function agregarRespuesta(preguntaIndex) {
            const respuestasDiv = document.querySelector(`.respuestas-${preguntaIndex}`);
            const respuestaCount = respuestasDiv.querySelectorAll('.respuesta').length + 1;

            // Crear un campo para la respuesta
            const respuestaDiv = document.createElement('div');
            respuestaDiv.classList.add('respuesta');
            respuestaDiv.innerHTML = `
            <div class="form-group">
                <input type="text" name="preguntas[${preguntaIndex}][respuestas][${respuestaCount}][descripcion]" class="form-control" placeholder="Descripción de la respuesta" required>
                <input type="number" name="preguntas[${preguntaIndex}][respuestas][${respuestaCount}][valor]" class="form-control" placeholder="Valor de la respuesta" required>
            </div>
        `;

            // Agregar la respuesta al contenedor
            respuestasDiv.appendChild(respuestaDiv);
        }

        function cambiarTipoPregunta(preguntaIndex) {
            // Limpiar las respuestas existentes
            const respuestasDiv = document.querySelector(`.respuestas-${preguntaIndex}`);
            respuestasDiv.innerHTML = '';

            // Mostrar los botones para elegir un nuevo tipo de pregunta
            agregarPregunta('cerrada'); // Puedes modificar esto para permitir elegir otro tipo
        }

        function agregarPreguntaAdicional(preguntaIndex, tipoAdicional) {
            const preguntasAdicionalesDiv = document.querySelector(`.preguntas-adicionales-${preguntaIndex}`);
            const preguntaAdicionalCount = preguntasAdicionalesDiv.querySelectorAll('.pregunta-adicional').length + 1;

            // Obtener el texto de la respuesta seleccionada
            const respuestaSeleccionada = prompt("Ingrese el texto de la respuesta seleccionada:");

            // Crear un contenedor para la pregunta adicional
            const preguntaAdicionalDiv = document.createElement('div');
            preguntaAdicionalDiv.classList.add('pregunta-adicional');

            // Agregar el campo para la descripción de la pregunta adicional
            preguntaAdicionalDiv.innerHTML = `
            <div class="form-group">
                <label>Pregunta Adicional ${preguntaAdicionalCount} (Respuesta: ${respuestaSeleccionada})</label>
                <input type="text" name="preguntas[${preguntaIndex}][preguntas_adicionales][${preguntaAdicionalCount}][descripcion]" class="form-control" placeholder="Descripción de la pregunta adicional" required>
                <input type="hidden" name="preguntas[${preguntaIndex}][preguntas_adicionales][${preguntaAdicionalCount}][tipo]" value="${tipoAdicional}">
                <input type="hidden" name="preguntas[${preguntaIndex}][preguntas_adicionales][${preguntaAdicionalCount}][opcion]" value="${respuestaSeleccionada}">
            </div>
        `;

            // Si la pregunta adicional es cerrada, agregar campos para respuestas
            if (tipoAdicional === 'cerrada') {
                preguntaAdicionalDiv.innerHTML += `
                <div class="respuestas-adicionales">
                    <button type="button" class="btn-secondary" onclick="agregarRespuestaAdicional(this)">Agregar Respuesta Adicional</button>
                </div>
            `;
            }

            // Agregar la pregunta adicional al contenedor
            preguntasAdicionalesDiv.appendChild(preguntaAdicionalDiv);
        }

        function agregarRespuestaAdicional(boton) {
            const respuestasAdicionalesDiv = boton.parentElement;

            // Crear un campo para la respuesta adicional
            const respuestaAdicionalDiv = document.createElement('div');
            respuestaAdicionalDiv.classList.add('respuesta-adicional');
            respuestaAdicionalDiv.innerHTML = `
            <div class="form-group">
                <input type="text" name="preguntas[][preguntas_adicionales][][respuestas][][descripcion]" class="form-control" placeholder="Descripción de la respuesta adicional" required>
                <input type="number" name="preguntas[][preguntas_adicionales][][respuestas][][valor]" class="form-control" placeholder="Valor de la respuesta adicional" required>
            </div>
        `;

            // Agregar la respuesta adicional al contenedor
            respuestasAdicionalesDiv.appendChild(respuestaAdicionalDiv);
        }
    </script>
@endsection
