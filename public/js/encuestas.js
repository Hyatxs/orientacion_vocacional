document.addEventListener('DOMContentLoaded', function () {
    const preguntasContainer = document.getElementById('preguntas-container');
    const btnAgregarPregunta = document.getElementById('btn-agregar-pregunta');
    // Función para manejar el cambio de tipo de pregunta principal
    function manejarCambioTipo(pregunta) {
        const selectTipo = pregunta.querySelector('.select-tipo');
        const respuestasContainer = pregunta.querySelector('.respuestas-container');
        const btnAgregarRespuesta = pregunta.querySelector('.btn-agregar-respuesta');
        const btnAgregarAdicional = pregunta.querySelector('.btn-agregar-pregunta-adicional');
        const preguntasAdicionalesContainer = pregunta.querySelector('.preguntas-adicionales-container');

        selectTipo.addEventListener('change', function () {
            const tipo = selectTipo.value;

            // Limpiar preguntas adicionales al cambiar tipo
            if (tipo != 'condicional_una_opcion') {
                preguntasAdicionalesContainer.innerHTML = '';
            }
            if (tipo === 'abierta') {
                respuestasContainer.style.display = 'none';
                btnAgregarRespuesta.style.display = 'none';
                btnAgregarAdicional.style.display = 'none';
                // Eliminar atributo required de respuestas
                respuestasContainer.querySelectorAll('.input-respuesta, .input-valor').forEach(input => {
                    input.removeAttribute('required');
                });
            } else {
                respuestasContainer.style.display = 'block';
                btnAgregarRespuesta.style.display = 'inline-block';
                // Restaurar atributo required
                respuestasContainer.querySelectorAll('.input-respuesta, .input-valor').forEach(input => {
                    input.setAttribute('required', 'required');
                });
                if (tipo === 'condicional_una_opcion') {
                    btnAgregarAdicional.style.display = 'inline-block';
                    // Asegurar que cada respuesta tenga un radio button
                    respuestasContainer.querySelectorAll('.respuesta').forEach((respuesta, i) => {
                        let radio = respuesta.querySelector('.input-radio');
                        if (!radio) {
                            radio = document.createElement('input');
                            radio.type = 'radio';
                            radio.classList.add('input-radio');
                            respuesta.insertBefore(radio, respuesta.firstChild);
                        }
                        radio.name = `condicional_opcion_${pregunta.dataset.index}`;
                    });
                } else {
                    btnAgregarAdicional.style.display = 'none';
                    // Eliminar radios si no es condicional
                    respuestasContainer.querySelectorAll('.input-radio').forEach(radio => {
                        if (radio.parentElement.classList.contains('respuesta')) {
                            radio.remove();
                        }
                    });
                }
            }
        });
        // Inicializar el estado según el tipo seleccionado
        selectTipo.dispatchEvent(new Event('change'));
    }
    function manejarCambioTipoAdicional(preguntaAdicional) {
        const selectTipo = preguntaAdicional.querySelector('.select-tipo-adicional');
        const respuestasContainer = preguntaAdicional.querySelector('.respuestas-container-adicional');
        const btnAgregarRespuesta = preguntaAdicional.querySelector('.btn-agregar-respuesta-adicional');

        selectTipo.addEventListener('change', function () {
            const tipo = selectTipo.value;

            if (tipo === 'abierta') {
                respuestasContainer.style.display = 'none';
                btnAgregarRespuesta.style.display = 'none';

                // Eliminar atributos required de inputs
                respuestasContainer.querySelectorAll('.input-respuesta-adicional, .input-valor-adicional').forEach(input => {
                    input.removeAttribute('required');
                });

            } else {
                respuestasContainer.style.display = 'block';
                btnAgregarRespuesta.style.display = 'inline-block';

                // Aplicar atributos required
                respuestasContainer.querySelectorAll('.input-respuesta-adicional, .input-valor-adicional').forEach(input => {
                    input.setAttribute('required', 'required');
                });
            }
        });

        // Inicializar el estado según el valor actual
        selectTipo.dispatchEvent(new Event('change'));
    }
    // Manejador de eventos para el contenedor de preguntas
    preguntasContainer.addEventListener('click', function (e) {
        const target = e.target;
        /*SECCION PREGUNTAS/RESPUESTAS NORMALES */
        // Agregar respuesta a pregunta principal
        if (target.classList.contains('btn-agregar-respuesta')) {
            const preguntaIndex = target.dataset.preguntaIndex;
            const container = target.previousElementSibling;
            const respuestaIndex = container.querySelectorAll('.respuesta').length;
            const tipo = container.closest('.pregunta').querySelector('.select-tipo').value;
            const radioHtml = tipo === 'condicional_una_opcion'
                ? `<input type="radio" name="condicional_opcion_${preguntaIndex}" class="input-radio">`
                : '';
            const html = `
                <div class="respuesta" data-respuesta-index="${respuestaIndex}">
                    ${radioHtml}
                    <input type="text" name="preguntas[${preguntaIndex}][respuestas][${respuestaIndex}][texto]"
                           class="form-control input-respuesta" placeholder="Respuesta ${respuestaIndex + 1}" required>
                    <input type="number" name="preguntas[${preguntaIndex}][respuestas][${respuestaIndex}][valor]"
                           class="form-control input-valor" placeholder="Valor" required>
                    <button type="button" class="btn-eliminar-respuesta">X</button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        }
        // Eliminar respuesta de pregunta principal
        if (target.classList.contains('btn-eliminar-respuesta')) {
            const respuesta = target.closest('.respuesta');
            const container = respuesta.parentElement;
            if (container.querySelectorAll('.respuesta').length > 1) {
                respuesta.remove();
                reindexarRespuestas(container.closest('.pregunta'));
            } else {
                alert('Cada pregunta debe tener al menos una respuesta');
            }
        }
        // Eliminar pregunta principal
        if (target.classList.contains('btn-eliminar-pregunta')) {
            const pregunta = target.closest('.pregunta');
            if (preguntasContainer.querySelectorAll('.pregunta').length > 1) {
                pregunta.remove();
                reindexarPreguntas();
            } else {
                alert('Debe haber al menos una pregunta');
            }
        }
        /**SECCION PREGUNTAS/RESPUESTAS ADICIONALES */
        // Agregar pregunta adicional
        if (target.classList.contains('btn-agregar-pregunta-adicional')) {
            const pregunta = target.closest('.pregunta');
            const preguntaIndex = pregunta.dataset.index;
            const respuestasContainer = pregunta.querySelector('.respuestas-container');
            // Encontrar qué respuesta está seleccionada
            const respuestaSeleccionada = respuestasContainer.querySelector('.input-radio:checked');
            if (!respuestaSeleccionada) {
                alert('Debes seleccionar una respuesta para agregar una pregunta adicional');
                return;
            }
            const respuestaIndex = respuestaSeleccionada.closest('.respuesta').dataset.respuestaIndex;
            //Se obtiene cuántas preguntas adicionales ya existen
            const subIndex = pregunta.querySelectorAll('.pregunta-adicional').length;
            const preguntasAdicionalesContainer = pregunta.querySelector('.preguntas-adicionales-container');
            preguntasAdicionalesContainer.insertAdjacentHTML(
                'beforeend',
                crearHtmlPreguntaAdicional(preguntaIndex, respuestaIndex, subIndex));

            // Obtener la nueva pregunta adicional e inicializar el manejador de cambio de tipo
            const nuevaPreguntaAdicional = preguntasAdicionalesContainer.querySelector('.pregunta-adicional:last-child');
            actualizarSelectsArea();
            manejarCambioTipoAdicional(nuevaPreguntaAdicional);
        }
        if (target.classList.contains('input-radio')) {
            // Solo aplica para radios dentro de preguntas condicionales
            const pregunta = target.closest('.pregunta');
            const preguntaIndex = pregunta.dataset.index;

            // Obtenemos el texto de la respuesta seleccionada (nuevo seleccionado)
            const respuestaIndexSeleccionado = target.closest('.respuesta').dataset.respuestaIndex;
            const textoRespuestaSeleccionada = pregunta.querySelector(
                `input[name="preguntas[${preguntaIndex}][respuestas][${respuestaIndexSeleccionado}][texto]"]`
            )?.value || 'Respuesta';

            // Buscamos todas las preguntas adicionales de esta pregunta condicional
            const preguntasAdicionales = pregunta.querySelectorAll('.pregunta-adicional');


            preguntasAdicionales.forEach((preguntaAdicional) => {
                // Actualizamos el texto visible de la respuesta relacionada
                const spanRelacionada = preguntaAdicional.querySelector('.respuesta-relacionada');
                spanRelacionada.textContent = textoRespuestaSeleccionada;
                // Actualizamos el input oculto de la respuesta relacionada
                const inpRelacionada = preguntaAdicional.querySelector('.input-texto-respuesta-relacionada')
                inpRelacionada.value = textoRespuestaSeleccionada;

                //template.querySelectorAll(inputTexto).forEach(input=>input.value='');

                // Actualizamos el atributo data-respuesta a la nueva respuesta seleccionada
                spanRelacionada.dataset.respuesta = respuestaIndexSeleccionado;

                // Obtenemos el subIndex actual de la pregunta adicional
                const subIndex = preguntaAdicional.dataset.subIndex;

                // Actualizamos los names de inputs dentro de la pregunta adicional para que apunten a la nueva respuesta
                const selectTipo = preguntaAdicional.querySelector('.select-tipo-adicional');
                selectTipo.name = `preguntas[${preguntaIndex}][adicionales][${subIndex}][tipo]`;

                const inputTexto = preguntaAdicional.querySelector('input[type="text"]');
                inputTexto.name = `preguntas[${preguntaIndex}][adicionales][${subIndex}][texto]`;

                // Actualizamos las respuestas dentro de la pregunta adicional
                const respuestasContainer = preguntaAdicional.querySelector('.respuestas-container-adicional');
                const respuestas = respuestasContainer.querySelectorAll('.respuesta');

                respuestas.forEach((respuesta, respuestaIndex) => {
                    respuesta.dataset.respuestaIndex = respuestaIndex;
                    const inputTextoRespuesta = respuesta.querySelector('input[type="text"]');
                    const inputValor = respuesta.querySelector('input[type="number"]');

                    inputTextoRespuesta.name = `preguntas[${preguntaIndex}][adicionales][${subIndex}][respuestas][${respuestaIndex}][texto]`;
                    inputTextoRespuesta.placeholder = `Respuesta adicional ${respuestaIndex + 1}`;

                    inputValor.name = `preguntas[${preguntaIndex}][adicionales][${subIndex}][respuestas][${respuestaIndex}][valor]`;
                });
            });
        }
        // Eliminar pregunta adicional
        if (target.classList.contains('btn-eliminar-pregunta-adicional')) {
            const preguntaAdicional = target.closest('.pregunta-adicional');
            const container = preguntaAdicional.parentElement;
            preguntaAdicional.remove();

            const pregunta = container.closest('.pregunta');
            reindexarPreguntasAdicionales(pregunta);
        }
        // Agregar respuesta en pregunta adicional
        if (target.classList.contains('btn-agregar-respuesta-adicional')) {
            const preguntaAdicional = target.closest('.pregunta-adicional');
            const container = preguntaAdicional.querySelector('.respuestas-container-adicional');
            const respuestaIndex = container.querySelectorAll('.respuesta').length;
            const preguntaPadreIndex = preguntaAdicional.closest('.pregunta').dataset.index;
            const subIndex = preguntaAdicional.dataset.subIndex;
            const html = `
                <div class="respuesta" data-respuesta-index="${respuestaIndex}">
                    <input type="text" name="preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][respuestas][${respuestaIndex}][texto]"
                           class="form-control" placeholder="Respuesta adicional ${respuestaIndex + 1}" required>
                    <input type="number" name="preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][respuestas][${respuestaIndex}][valor]"
                           class="form-control" placeholder="Valor" required>
                    <button type="button" class="btn-eliminar-respuesta-adicional">X</button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        }
        // Eliminar respuesta en pregunta adicional
        if (target.classList.contains('btn-eliminar-respuesta-adicional')) {
            const respuesta = target.closest('.respuesta');
            const container = respuesta.parentElement;
            const preguntaAdicional = target.closest('.pregunta-adicional');

            if (container.querySelectorAll('.respuesta').length > 1) {
                respuesta.remove();
                reindexarRespuestasAdicionales(preguntaAdicional);
            } else {
                alert('Cada pregunta adicional debe tener al menos una respuesta adicional');
            }
        }
    });
    // Función para crear HTML de una nueva pregunta principal
    function crearHtmlPregunta(preguntaIndex) {
        return `
        <div class="pregunta" data-index="${preguntaIndex}">
            <div class="form-group tipo-area-group">
                <div class="columna">
                    <label for="tipo">Tipo de pregunta:</label>
                    <select name="preguntas[${preguntaIndex}][tipo]" class="form-control select-tipo">
                        <option value="abierta">Abierta</option>
                        <option value="condicional_una_opcion">Condicional</option>
                        <option value="cerrada">Opción Múltiple</option>
                    </select>
                </div>
                <div class="columna">
                    <label for="area">Área:</label>
                    <select name="preguntas[${preguntaIndex}][area_id_temporal]" class="form-control select-area">
                        <option value="">Sin área</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Texto de la pregunta:</label>
                <input type="text" name="preguntas[${preguntaIndex}][texto]" class="form-control input-pregunta" required>
            </div>
            <div class="respuestas-container" data-pregunta-index="${preguntaIndex}">
                <div class="respuesta" data-respuesta-index="0">
                    <input type="radio" name="condicional_opcion_${preguntaIndex}" class="input-radio">
                    <input type="text" name="preguntas[${preguntaIndex}][respuestas][0][texto]" class="form-control input-respuesta" placeholder="Respuesta 1" required>
                    <input type="number" name="preguntas[${preguntaIndex}][respuestas][0][valor]" class="form-control input-valor" placeholder="Valor" required>
                    <button type="button" class="btn-eliminar-respuesta">X</button>
                </div>
            </div>
            <button type="button" class="btn-agregar-respuesta" data-pregunta-index="${preguntaIndex}">+ Agregar Respuesta</button>
            <button type="button" class="btn-eliminar-pregunta">Eliminar Pregunta</button>
            <div class="preguntas-adicionales-container" data-pregunta-index="${preguntaIndex}"></div>
            <button type="button" class="btn-agregar-pregunta-adicional" data-pregunta-index="${preguntaIndex}" style="display: none;">+ Agregar Pregunta Adicional</button>
        </div>
        `;
    }
    // Función para crear HTML de una pregunta adicional
    function crearHtmlPreguntaAdicional(preguntaPadreIndex, respuestaIndex, subIndex) {
        const textoRespuesta = document.querySelector(
            `[name="preguntas[${preguntaPadreIndex}][respuestas][${respuestaIndex}][texto]"]`
        )?.value || 'Respuesta';
        return `
        <div class="pregunta-adicional" data-sub-index="${subIndex}">
            <div class="form-group adicional-header">
                <label>Pregunta adicional relacionada con:
                    <span class="respuesta-relacionada" data-pregunta="${preguntaPadreIndex}" data-respuesta="${respuestaIndex}">
                        ${textoRespuesta}
                    </span>
                    <input type="hidden"
                       class="input-texto-respuesta-relacionada"
                       name="preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][respuesta_relacionada]"
                       value="${textoRespuesta}">
                </label>
            </div>
            <div class="form-group tipo-area-group">
                <div class="columna">
                    <label for="tipo">Tipo de pregunta:</label>
                    <select name="preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][tipo]" class="form-control select-tipo-adicional">
                        <option value="abierta">Abierta</option>
                        <option value="cerrada">Opción Múltiple</option>
                    </select>
                </div>
                <div class="columna">
                    <label for="area">Área:</label>
                    <select name="preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][area_id_temporal]" class="form-control select-area">
                        <option value="">Sin área</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Texto de la pregunta:</label>
                <input type="text" name="preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][texto]" class="form-control" required>
            </div>
            <div class="respuestas-container-adicional" style="display: none;">
                <div class="respuesta" data-respuesta-index="0">
                    <input type="text" name="preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][respuestas][0][texto]" class="form-control input-respuesta-adicional" placeholder="Respuesta adicional 1" required>
                    <input type="number" name="preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][respuestas][0][valor]" class="form-control input-valor-adicional" placeholder="Valor" required>
                    <button type="button" class="btn-eliminar-respuesta-adicional">X</button>
                </div>
            </div>
            <button type="button" class="btn-agregar-respuesta-adicional" style="display: none;">+ Agregar Respuesta Adicional</button>
            <button type="button" class="btn-eliminar-pregunta-adicional">Eliminar pregunta adicional</button>
        </div>
        `;
    }
    // Agregar nueva pregunta principal
    btnAgregarPregunta.addEventListener('click', function () {
        const preguntaIndex = document.querySelectorAll('.pregunta').length;
        preguntasContainer.insertAdjacentHTML('beforeend', crearHtmlPregunta(preguntaIndex));
        actualizarSelectsArea();
        manejarCambioTipo(preguntasContainer.lastElementChild);
    });
    // Reindexar preguntas principales
    function reindexarPreguntas() {
        const preguntas = document.querySelectorAll('.pregunta');
        preguntas.forEach((pregunta, index) => {
            pregunta.dataset.index = index;

            // Actualizar data-pregunta-index en hijos
            const respuestasContainer = pregunta.querySelector('.respuestas-container');
            if (respuestasContainer) {
                respuestasContainer.dataset.preguntaIndex = index;
            }
            const btnAgregarRespuesta = pregunta.querySelector('.btn-agregar-respuesta');
            if (btnAgregarRespuesta) {
                btnAgregarRespuesta.dataset.preguntaIndex = index;
            }
            const preguntasAdicionalesContainer = pregunta.querySelector('.preguntas-adicionales-container');
            if (preguntasAdicionalesContainer) {
                preguntasAdicionalesContainer.dataset.preguntaIndex = index;
            }
            const btnAgregarAdicional = pregunta.querySelector('.btn-agregar-pregunta-adicional');
            if (btnAgregarAdicional) {
                btnAgregarAdicional.dataset.preguntaIndex = index;
            }
            const selectTipo = pregunta.querySelector('.select-tipo');
            const inputTexto = pregunta.querySelector('.input-pregunta');
            const selectArea = pregunta.querySelector('.select-area');
            //preguntas[1][area_id_temporal]

            selectTipo.name = `preguntas[${index}][tipo]`;
            inputTexto.name = `preguntas[${index}][texto]`;
            selectArea.name = `preguntas[${index}][area_id_temporal]`;
            inputTexto.placeholder = `Pregunta ${index + 1}`;

            reindexarRespuestas(pregunta);
            reindexarPreguntasAdicionales(pregunta); // Asegúrate de incluir esto si usas preguntas condicionales
            manejarCambioTipo(pregunta);
        });
    }
    // Reindexar respuestas principales
    function reindexarRespuestas(pregunta) {
        const preguntaIndex = pregunta.dataset.index;
        const respuestas = pregunta.querySelectorAll('.respuesta');
        respuestas.forEach((respuesta, respuestaIndex) => {
            respuesta.dataset.respuestaIndex = respuestaIndex;
            const inputTexto = respuesta.querySelector('.input-respuesta');
            const inputValor = respuesta.querySelector('.input-valor');
            if (inputTexto) {
                inputTexto.name = `preguntas[${preguntaIndex}][respuestas][${respuestaIndex}][texto]`;
            }
            if (inputValor) {
                inputValor.name = `preguntas[${preguntaIndex}][respuestas][${respuestaIndex}][valor]`;
            }
            if (inputTexto) {
                inputTexto.placeholder = `Respuesta ${respuestaIndex + 1}`;
            }

            // Actualizar radios para preguntas condicionales
            const radio = respuesta.querySelector('.input-radio');
            if (radio) {
                radio.name = `condicional_opcion_${preguntaIndex}`;
            }
        });
    }
    // Reindexar preguntas adicionales
    function reindexarPreguntasAdicionales(pregunta) {
        const preguntaIndex = pregunta.dataset.index;
        const preguntasAdicionales = pregunta.querySelectorAll('.pregunta-adicional');

        preguntasAdicionales.forEach((preguntaAdicional, subIndex) => {
            preguntaAdicional.dataset.subIndex = subIndex;
            // Actualizar el texto del label con la respuesta relacionada
            const spanRelacionada = preguntaAdicional.querySelector('.respuesta-relacionada');
            const respuestaIndex = spanRelacionada.dataset.respuesta;
            const textoRespuesta = document.querySelector(`[name="preguntas[${preguntaIndex}][respuestas][${respuestaIndex}][texto]"]`)?.value || 'Respuesta';

            if (spanRelacionada) {
                spanRelacionada.textContent = textoRespuesta;
                spanRelacionada.dataset.pregunta = preguntaIndex;
                spanRelacionada.dataset.respuesta = respuestaIndex;
            }


            // input hidden de respuesta_relacionada
            const inputRelacionada = preguntaAdicional.querySelector('input[name$="[respuesta_relacionada]"]');
            if (inputRelacionada) {
                inputRelacionada.name = `preguntas[${preguntaIndex}][adicionales][${subIndex}][respuesta_relacionada]`;
            }

            // Select tipo
            const selectTipo = preguntaAdicional.querySelector('.select-tipo-adicional');
            selectTipo.name = `preguntas[${preguntaIndex}][adicionales][${subIndex}][tipo]`;

            // Input texto pregunta
            const inputTexto = preguntaAdicional.querySelector('input[type="text"]');
            inputTexto.name = `preguntas[${preguntaIndex}][adicionales][${subIndex}][texto]`;

            // Container de respuestas
            const respuestasContainer = preguntaAdicional.querySelector('.respuestas-container-adicional');
            const respuestas = respuestasContainer.querySelectorAll('.respuesta');

            respuestas.forEach((respuesta, respuestaIndex) => {
                respuesta.dataset.respuestaIndex = respuestaIndex;
                const inputTextoRespuesta = respuesta.querySelector('input[type="text"]');
                const inputValor = respuesta.querySelector('input[type="number"]');

                inputTextoRespuesta.name = `preguntas[${preguntaIndex}][adicionales][${subIndex}][respuestas][${respuestaIndex}][texto]`;
                inputTextoRespuesta.placeholder = `Respuesta adicional ${respuestaIndex + 1}`;
                inputValor.name = `preguntas[${preguntaIndex}][adicionales][${subIndex}][respuestas][${respuestaIndex}][valor]`;
            });
            actualizarSelectsArea();
            manejarCambioTipoAdicional(preguntaAdicional);
        });
    }
    // Reindexar respuestas adicionales
    function reindexarRespuestasAdicionales(preguntaAdicional) {
        const container = preguntaAdicional.querySelector('.respuestas-container-adicional');
        const respuestas = container.querySelectorAll('.respuesta');
        const preguntaPadreIndex = preguntaAdicional.closest('.pregunta').dataset.index;
        const subIndex = preguntaAdicional.dataset.subIndex;

        respuestas.forEach((respuesta, index) => {
            respuesta.dataset.respuestaIndex = index;
            const inputTexto = respuesta.querySelector('input[type="text"]');
            const inputValor = respuesta.querySelector('input[type="number"]');

            inputTexto.name = `preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][respuestas][${index}][texto]`;
            inputTexto.placeholder = `Respuesta adicional ${index + 1}`;
            inputValor.name = `preguntas[${preguntaPadreIndex}][adicionales][${subIndex}][respuestas][${index}][valor]`;
        });
    }
    // Manejador de eventos para cambios en preguntas adicionales
    preguntasContainer.addEventListener('change', function (e) {
        // Cambio de tipo en pregunta adicional
        if (e.target.classList.contains('select-tipo-adicional')) {
            const tipo = e.target.value;
            const preguntaAdicional = e.target.closest('.pregunta-adicional');
            const respuestasContainer = preguntaAdicional.querySelector('.respuestas-container-adicional');
            const btnAgregarRespuesta = preguntaAdicional.querySelector('.btn-agregar-respuesta-adicional');
            if (tipo === 'abierta') {
                respuestasContainer.style.display = 'none';
                btnAgregarRespuesta.style.display = 'none';
                // Eliminar atributo required de las respuestas
                respuestasContainer.querySelectorAll('input').forEach(input => {
                    input.removeAttribute('required');
                    input.disabled = true;
                });
            } else {
                respuestasContainer.style.display = 'block';
                btnAgregarRespuesta.style.display = 'inline-block';
                // Agregar required a las respuestas
                respuestasContainer.querySelectorAll('input').forEach(input => {
                    input.setAttribute('required', 'required');
                    input.disabled = false;
                });
            }
        }
        // Actualizar texto de respuesta relacionada cuando cambia
        if (e.target.classList.contains('input-respuesta')) {
            const respuestaIndex = e.target.closest('.respuesta').dataset.respuestaIndex;
            const preguntaIndex = e.target.closest('.pregunta').dataset.index;
            document.querySelectorAll(`.respuesta-relacionada[data-pregunta="${preguntaIndex}"][data-respuesta="${respuestaIndex}"]`).forEach(span => {
                span.textContent = e.target.value || 'Respuesta';

            });

        }
    });
    // Inicializar preguntas existentes al cargar
    document.querySelectorAll('.pregunta').forEach(manejarCambioTipo);

    /* ENVIAR A PREVIEW*/
    // Validación antes de enviar el formulario
    document.querySelector('#form-encuesta').addEventListener('submit', function (e) {
        let esValido = true;
        // Validar preguntas principales
        document.querySelectorAll('.pregunta').forEach(pregunta => {
            const tipo = pregunta.querySelector('.select-tipo').value;
            const textoPregunta = pregunta.querySelector('.input-pregunta');
            if (!textoPregunta.value.trim()) {
                alert('Todas las preguntas deben tener un texto');
                esValido = false;
                return;
            }
            if (tipo !== 'abierta') {
                const respuestas = pregunta.querySelectorAll('.input-respuesta');
                const valores = pregunta.querySelectorAll('.input-valor');
                if (respuestas.length === 0) {
                    alert('Las preguntas de tipo cerrado deben tener al menos una respuesta');
                    esValido = false;
                    return;
                }
                valores.forEach(valor => {
                    if (valor.value.trim() === '' || isNaN(valor.value)) {
                        alert('Todas las respuestas deben tener un valor numérico');
                        esValido = false;
                        return;
                    }
                });
                // Validar que al menos una opción radio esté marcada si es pregunta condicional
                if (tipo === 'condicional_una_opcion') {
                    const radioMarcado = pregunta.querySelector('.input-radio:checked');
                    if (!radioMarcado) {
                        alert('Debes seleccionar una opción en preguntas condicionales');
                        esValido = false;
                        return;
                    }
                }
            }
            // Validar preguntas adicionales (si existen)
            const preguntasAdicionales = pregunta.querySelectorAll('.pregunta-adicional');
            preguntasAdicionales.forEach(pregAd => {
                const tipoAdicional = pregAd.querySelector('.select-tipo-adicional').value;
                const textoAdicional = pregAd.querySelector('input[name^="preguntas"][name$="[texto]"]');
                if (!textoAdicional.value.trim()) {
                    alert('Todas las preguntas adicionales deben tener un texto');
                    esValido = false;
                    return;
                }
                if (tipoAdicional === 'cerrada') {
                    const respuestasAd = pregAd.querySelectorAll('.respuestas-container-adicional .respuesta');
                    if (respuestasAd.length === 0) {
                        alert('Las preguntas adicionales de opción múltiple deben tener respuestas');
                        esValido = false;
                        return;
                    }
                    respuestasAd.forEach(respuesta => {
                        const inputTexto = respuesta.querySelector('input[type="text"]');
                        const inputValor = respuesta.querySelector('input[type="number"]');
                        if (!inputTexto.value.trim()) {
                            alert('Todas las respuestas adicionales deben tener texto');
                            esValido = false;
                            return;
                        }
                        if (inputValor.value.trim() === '' || isNaN(inputValor.value)) {
                            alert('Todas las respuestas adicionales deben tener un valor numérico');
                            esValido = false;
                            return;
                        }
                    });
                }
            });
        });

        // Validar rangos de interpretación
        const interpretaciones = document.querySelectorAll('.interpretacion');
        if (interpretaciones.length > 0) {
            let rangosValidos = true;
            interpretaciones.forEach(interpretacion => {
                const minimo = parseInt(interpretacion.querySelector('input[placeholder="Mínimo"]').value);
                const maximo = parseInt(interpretacion.querySelector('input[placeholder="Máximo"]').value);
                if (!isNaN(minimo) && !isNaN(maximo) && minimo >= maximo) {
                    alert('El valor mínimo debe ser menor que el máximo en todos los rangos');
                    rangosValidos = false;
                }
            });
            if (!rangosValidos) {
                esValido = false;
            }
        }
        if (!esValido) {
            e.preventDefault();
        }
    });
    // Sección de interpretaciones
    const interpretacionesContainer = document.getElementById('interpretaciones-container');
    const btnAgregarInterpretacion = document.getElementById('btn-agregar-interpretacion');
    //agregar interpretaciones
    btnAgregarInterpretacion.addEventListener('click', function () {
        const interpretacionIndex = document.querySelectorAll('.interpretacion').length;
        const html = `
            <div class="interpretacion" data-index="${interpretacionIndex}">
                <input type="text" name="interpretaciones[${interpretacionIndex}][texto]" class="form-control" placeholder="Interpretación">
                <input type="number" name="interpretaciones[${interpretacionIndex}][minimo]" class="form-control" placeholder="Mínimo">
                <input type="number" name="interpretaciones[${interpretacionIndex}][maximo]" class="form-control" placeholder="Máximo">
                <button type="button" class="btn-eliminar-interpretacion">Eliminar rango de interpretación</button>
            </div>
        `;
        interpretacionesContainer.insertAdjacentHTML('beforeend', html);
    });
    //eliminar interpretación
    interpretacionesContainer.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-eliminar-interpretacion')) {
            const interpretacion = e.target.closest('.interpretacion');
            if (interpretacionesContainer.querySelectorAll('.interpretacion').length > 1) {
                interpretacion.remove();
            } else {
                alert('Debe haber al menos un rango de interpretación');
            }
        }
    });
    //
    let areaIndex = 1;
    const areasContainer = document.getElementById('areas-container');
    const agregarAreaBtn = document.getElementById('btn-agregar-area');

    function actualizarSelectsArea() {
        const selectsArea = document.querySelectorAll('.select-area');
        selectsArea.forEach(select => {
            // Guardar el valor actual para no perderlo
            const selectedValue = select.value;
            select.innerHTML = '<option value="">Sin área</option>';
            // Solo incluir áreas con contenido
            document.querySelectorAll('.area').forEach((areaEl, i) => {
                const input = areaEl.querySelector('input[name^="areas"]');
                if (input && input.value.trim() !== '') {
                    const descripcion = input.value;
                    select.innerHTML += `<option value="${i}">[${i + 1}] ${descripcion}</option>`;
                }
            });
            // Restaurar selección si es válida
            if (select.querySelector(`option[value="${selectedValue}"]`)) {
                select.value = selectedValue;
            }
        });
    }

    agregarAreaBtn.addEventListener('click', () => {
        const div = document.createElement('div');
        div.className = 'area';
        div.setAttribute('data-index', areaIndex);

        div.innerHTML = `
            <input type="text" name="areas[${areaIndex}][descripcion]" class="form-control" placeholder="Descripción del área" required>
            <button type="button" class="btn-eliminar-area">Eliminar área</button>
        `;

        areasContainer.appendChild(div);
        areaIndex++;
        actualizarSelectsArea();
    });

    areasContainer.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-eliminar-area')) {
            e.target.parentElement.remove();
            actualizarSelectsArea();
        }
    });

    // Si se cambia el nombre de un área, actualizamos los select de preguntas
    areasContainer.addEventListener('input', function () {
        actualizarSelectsArea();
    });

    // Llamar una vez al cargar
    actualizarSelectsArea();
});
