@extends('alumno.layout')

@section('title', 'Responder Prueba')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/stylesPrueba.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <div class="main-container">
        <div class="test-container">
            @if ($preguntas->isNotEmpty())
                <div class="test-header">
                    <h1><i class="bi bi-pencil-square"></i> {{ $prueba->titulo }}</h1>
                    <p class="test-description">{{ $prueba->descripcion }}</p>
                    <div class="student-info">
                        <span><i class="bi bi-person"></i> {{ auth()->user()->nombre }}</span>
                    </div>
                </div>

                <form action="{{ route('prueba.guardar', ['prueba_id' => $prueba_id]) }}" method="post" class="test-form"
                    id="testForm">
                    @csrf
                    <input type="hidden" name="id_prueba" value="{{ $prueba_id }}">

                    <!-- Mensaje de error -->
                    <div id="error-message" class="error-message" style="display: none;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            <strong>Por favor contesta todas las preguntas</strong>
                            <p>Hay preguntas que requieren tu respuesta antes de enviar el formulario.</p>
                        </div>
                    </div>

                    @foreach ($preguntas as $pregunta)
                        <div class="question-card" id="pregunta-{{ $pregunta->id_pregunta }}"
                            data-question-id="{{ $pregunta->id_pregunta }}">
                            <div class="question-header">
                                <span class="question-number">Pregunta {{ $loop->iteration }}</span>
                                <h3>{{ $pregunta->pregunta_descripcion }}</h3>
                            </div>

                            <div class="question-body">
                                @if ($pregunta->tipo === 'condicional_una_opcion')
                                    <div class="options-list">
                                        @if ($respuestas[$pregunta->id_pregunta]->isNotEmpty())
                                            @foreach ($respuestas[$pregunta->id_pregunta] as $respuesta)
                                                <label class="option-item">
                                                    <input type="radio" name="respuesta[{{ $pregunta->id_pregunta }}]"
                                                        value="{{ $respuesta->id_respuesta }}" class="conditional-radio"
                                                        data-question-id="{{ $pregunta->id_pregunta }}"
                                                        data-option="{{ strtolower(trim($respuesta->respuesta_descripcion)) }}"
                                                        required>
                                                    <span class="radio-custom"></span>
                                                    <span
                                                        class="option-text">{{ trim($respuesta->respuesta_descripcion) }}</span>
                                                </label>
                                            @endforeach
                                        @else
                                            <div class="no-options">No hay respuestas disponibles</div>
                                        @endif
                                    </div>

                                    <!-- Contenedor para preguntas adicionales -->
                                    <div class="additional-questions-container"
                                        id="additional-{{ $pregunta->id_pregunta }}" style="display:none;">
                                        @foreach ($preguntasAdicionales[$pregunta->id_pregunta] as $preguntaAdicional)
                                            <div class="additional-question-card"
                                                data-additional-option="{{ strtolower($preguntaAdicional->opcion) }}"
                                                style="display:none;">
                                                <div class="additional-question-header">
                                                    <i class="bi bi-arrow-return-right"></i>
                                                    <h4>{{ $preguntaAdicional->pregunta_descripcion }}</h4>
                                                </div>
                                                <div class="additional-question-body">
                                                    @if ($preguntaAdicional->tipo === 'abierta')
                                                        <textarea name="respuesta_adicional_abierta[{{ $preguntaAdicional->id_pregunta_adicional }}]"
                                                            placeholder="Escribe tu respuesta aquí..." disabled required></textarea>
                                                    @else
                                                        <div class="options-list">
                                                            @foreach ($preguntaAdicional->respuesta_adicionals as $respuestaAdicional)
                                                                <label class="option-item">
                                                                    <input type="radio"
                                                                        name="respuesta_adicional[{{ $preguntaAdicional->id_pregunta_adicional }}]"
                                                                        value="{{ $respuestaAdicional->id_respuesta_adicional }}"
                                                                        disabled required>
                                                                    <span class="radio-custom"></span>
                                                                    <span
                                                                        class="option-text">{{ $respuestaAdicional->respuesta_descripcion }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif ($pregunta->tipo === 'cerrada')
                                    <div class="options-list">
                                        @if ($respuestas[$pregunta->id_pregunta]->isNotEmpty())
                                            @foreach ($respuestas[$pregunta->id_pregunta] as $respuesta)
                                                <label class="option-item">
                                                    <input type="radio" name="respuesta[{{ $pregunta->id_pregunta }}]"
                                                        value="{{ $respuesta->id_respuesta }}" required>
                                                    <span class="radio-custom"></span>
                                                    <span
                                                        class="option-text">{{ trim($respuesta->respuesta_descripcion) }}</span>
                                                </label>
                                            @endforeach
                                        @else
                                            <div class="no-options">No hay respuestas disponibles</div>
                                        @endif
                                    </div>
                                @elseif ($pregunta->tipo === 'abierta')
                                    <div class="open-answer">
                                        <textarea name="respuesta_abierta[{{ $pregunta->id_pregunta }}]" placeholder="Escribe tu respuesta aquí..."
                                            data-question-id="{{ $pregunta->id_pregunta }}" required></textarea>
                                    </div>
                                @elseif ($pregunta->tipo === 'lista')
                                    <div class="select-option">
                                        <select name="orientador[{{ $pregunta->id_pregunta }}]"
                                            data-question-id="{{ $pregunta->id_pregunta }}" required>
                                            <option value="">Seleccione un orientador</option>
                                            @foreach ($orientadores as $orientador)
                                                <option value="{{ $orientador->id }}">{{ $orientador->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @elseif ($pregunta->tipo === 'jerarquia')
                                    @php
                                        $respuestasJerarquia = $respuestas[$pregunta->id_pregunta];
                                        $cantidad = count($respuestasJerarquia);
                                    @endphp

                                    <div class="options-list jerarquia-list"
                                        data-question-id="{{ $pregunta->id_pregunta }}">
                                        @foreach ($respuestasJerarquia as $respuesta)
                                            <label class="option-item">
                                                <span class="option-text">{{ $respuesta->respuesta_descripcion }}</span>
                                                <input type="number"
                                                    name="jerarquia[{{ $pregunta->id_pregunta }}][{{ $respuesta->id_respuesta }}]"
                                                    min="1" max="{{ $cantidad }}" required
                                                    class="jerarquia-input" style="width: 70px;" />
                                            </label>
                                        @endforeach
                                    </div>
                                @endif


                            </div>
                        </div>
                    @endforeach

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-send"></i> Enviar Respuestas
                        </button>
                    </div>
                </form>
            @else
                <div class="no-questions">
                    <i class="bi bi-info-circle"></i>
                    <p>No se han encontrado preguntas asociadas a esta prueba.</p>
                </div>
            @endif
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('testForm');

            // Manejar visibilidad de preguntas condicionales
            document.querySelectorAll('.conditional-radio').forEach(radio => {
                const questionId = radio.getAttribute('data-question-id');
                const additionalDiv = document.getElementById(`additional-${questionId}`);

                radio.addEventListener('change', function() {
                    const selectedOption = this.getAttribute('data-option');
                    let shouldShowAny = false;

                    additionalDiv.querySelectorAll('.additional-question-card').forEach(card => {
                        if (card.getAttribute('data-additional-option') ===
                            selectedOption) {
                            card.style.display = 'block';
                            card.querySelectorAll('input, textarea').forEach(input => {
                                input.disabled = false;
                                input.required = true;
                            });
                            shouldShowAny = true;
                        } else {
                            card.style.display = 'none';
                            card.querySelectorAll('input, textarea').forEach(input => {
                                input.disabled = true;
                                input.required = false;
                                if (input.type === 'radio') input.checked = false;
                                if (input.tagName.toLowerCase() === 'textarea')
                                    input.value = '';
                            });
                        }
                    });

                    additionalDiv.style.display = shouldShowAny ? 'block' : 'none';
                });

                // Activar si ya está seleccionado
                if (radio.checked) {
                    radio.dispatchEvent(new Event('change'));
                }
            });

            // Validación antes de enviar
            document.querySelector('.btn-submit').addEventListener('click', function(e) {
                e.preventDefault();

                let isValid = true;
                let firstUnanswered = null;

                // Limpiar estilos de error
                document.querySelectorAll('.question-card, .additional-question-card').forEach(card => {
                    card.classList.remove('unanswered-question');
                    card.style.animation = '';
                });

                // Validar inputs jerarquía
                document.querySelectorAll('.jerarquia-list').forEach(container => {
                    const card = container.closest('.question-card');
                    const jerarquiaInputs = container.querySelectorAll('.jerarquia-input');

                    let values = [];
                    let empty = false;
                    let outOfRange = false;
                    let notInteger = false;

                    jerarquiaInputs.forEach(input => {
                        const val = input.value.trim();
                        const max = parseInt(input.getAttribute('max'));
                        const min = parseInt(input.getAttribute('min'));

                        // Verificar si es un entero positivo válido
                        const valNum = Number(val);

                        if (val === '') {
                            empty = true;
                        } else if (!/^\d+$/.test(val)) {
                            // Contiene caracteres no numéricos o símbolos (., -, letras, etc.)
                            notInteger = true;
                        } else if (!Number.isInteger(valNum) || valNum < min || valNum >
                            max) {
                            outOfRange = true;
                        } else {
                            values.push(val);
                        }
                    });

                    const unique = [...new Set(values)];
                    const hasDuplicate = unique.length !== values.length;

                    if (empty || hasDuplicate || outOfRange || notInteger) {
                        isValid = false;
                        if (card) {
                            card.classList.add('unanswered-question');
                            if (!firstUnanswered) firstUnanswered = card;
                        }
                    }


                });

                // Validar demás preguntas
                document.querySelectorAll('.question-card').forEach(card => {
                    const questionId = card.getAttribute('data-question-id');
                    let answered = false;

                    // Preguntas cerradas y condicionales - validar radio principal
                    const radios = card.querySelectorAll(`input[name="respuesta[${questionId}]"]`);
                    if (radios.length > 0) {
                        answered = Array.from(radios).some(r => r.checked);
                    }

                    // Validar subpreguntas condicionales visibles
                    if (answered && card.querySelector('.conditional-radio')) {
                        const selectedRadio = Array.from(radios).find(r => r.checked);
                        if (selectedRadio) {
                            const selectedOption = selectedRadio.getAttribute('data-option');

                            const additionalQuestions = card.querySelectorAll(
                                '.additional-question-card');
                            additionalQuestions.forEach(additional => {
                                if (additional.style.display !== 'none' && additional
                                    .getAttribute('data-additional-option') ===
                                    selectedOption) {
                                    // Pregunta abierta adicional
                                    const textarea = additional.querySelector('textarea');
                                    if (textarea) {
                                        if (textarea.value.trim() === '') {
                                            isValid = false;
                                            additional.classList.add('unanswered-question');
                                            if (!firstUnanswered) firstUnanswered =
                                                additional;
                                        } else {
                                            additional.classList.remove(
                                                'unanswered-question');
                                        }
                                    } else {
                                        // Pregunta cerrada adicional
                                        const radiosAdd = additional.querySelectorAll(
                                            'input[type="radio"]');
                                        const answeredAdd = Array.from(radiosAdd).some(r =>
                                            r.checked);
                                        if (!answeredAdd) {
                                            isValid = false;
                                            additional.classList.add('unanswered-question');
                                            if (!firstUnanswered) firstUnanswered =
                                                additional;
                                        } else {
                                            additional.classList.remove(
                                                'unanswered-question');
                                        }
                                    }
                                }
                            });
                        }
                    }

                    // Preguntas abiertas
                    if (!answered) {
                        const textarea = card.querySelector('textarea[name^="respuesta_abierta"]');
                        if (textarea) {
                            answered = textarea.value.trim() !== '';
                        }
                    }

                    // Preguntas tipo lista
                    if (!answered) {
                        const select = card.querySelector('select[name^="orientador"]');
                        if (select) {
                            answered = select.value !== '';
                        }
                    }

                    if (!answered && !card.querySelector('.conditional-radio') && !card
                        .querySelector('.jerarquia-list')) {
                        isValid = false;
                        card.classList.add('unanswered-question');
                        if (!firstUnanswered) firstUnanswered = card;
                    }
                });

                if (!isValid) {
                    alert('Por favor contesta todas las preguntas antes de enviar el formulario.');
                    if (firstUnanswered) {
                        firstUnanswered.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstUnanswered.style.animation = 'pulseBorder 1.5s 2';
                        setTimeout(() => {
                            firstUnanswered.style.animation = '';
                        }, 3000);
                    }
                    return;
                }

                alert('¡Prueba contestada exitosamente!');
                form.submit();
            });
        });
    </script>

@endsection
