@extends('admin.layout')
@section('title', 'Admin')
<link rel="stylesheet" href="{{ asset('css/crearencuesta.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@section('content')

    <div class="admin-prueba-container">
        <div class="prueba-card">
            <!-- Encabezado -->
            <div class="prueba-header">
                <div class="header-icon">
                    <i class="fa-solid fa-file-circle-plus"></i>
                </div>
                <h1>Crear nueva prueba</h1>
                <p class="header-subtitle">asmbdhs reyuvbklyfdbvaewry bvl
                </p>
            </div>

            <form action="{{ route('admin.nuevaEncuestas.preview') }}" method="POST" id="form-encuesta">
                @csrf

                <div class="prueba-form">
                    <div class="form-group">
                        <label for="titulo">Nombre de la prueba</label>
                        <input type="text" name="titulo" id="titulo" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="descripcion">Descripción (opcional)</label>
                        <textarea style="resize: none" name="descripcion" id="descripcion" class="form-control" rows="3"></textarea>
                    </div>
                    <!-- Contenedor de preguntas -->
                    <div id="preguntas-container">
                        <!-- Pregunta inicial -->
                        <div class="pregunta" data-index="0">
                            <div class="form-group tipo-area-group">
                                <div class="columna">
                                    <label for="tipo">Tipo de pregunta:</label>
                                    <select name="preguntas[0][tipo]" class="form-control select-tipo">
                                        <option value="abierta">Abierta</option>
                                        <option value="condicional_una_opcion">Condicional</option>
                                        <option value="cerrada">Opción Múltiple</option>
                                    </select>
                                </div>
                                <div class="columna">
                                    <label for="area">Área:</label>
                                    <select name="preguntas[0][area_id_temporal]" class="form-control select-area">
                                        <option value="">Sin área</option>
                                        <!-- JS llenará dinámicamente estas opciones -->
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Texto de la pregunta:</label>
                                <input type="text" name="preguntas[0][texto]" class="form-control input-pregunta"
                                    required>
                            </div>
                            <!-- Contenedor de respuestas (solo visible si es cerrada) -->
                            <div class="respuestas-container" data-pregunta-index="0">
                                <div class="respuesta" data-respuesta-index="0">
                                    <input type="radio" name="condicional_opcion_0" class="input-radio">
                                    <input type="text" name="preguntas[0][respuestas][0][texto]"
                                        class="form-control input-respuesta" placeholder="Respuesta 1" required>
                                    <input type="number" name="preguntas[0][respuestas][0][valor]"
                                        class="form-control input-valor" placeholder="Valor" required>
                                    <button type="button" class="btn-eliminar-respuesta">X</button>
                                </div>
                            </div>
                            <button type="button" class="btn-agregar-respuesta" data-pregunta-index="0">+ Agregar
                                Respuesta</button>
                            <button type="button" class="btn-eliminar-pregunta">Eliminar Pregunta</button>
                            <div class="preguntas-adicionales-container" data-pregunta-index="0"></div>
                            <button type="button" class="btn-agregar-pregunta-adicional" data-pregunta-index="0"
                                style="display: none;">+ Agregar Pregunta Adicional</button>
                        </div>
                    </div>
                    <button type="button" id="btn-agregar-pregunta" class="btn-secondary">+ Agregar Pregunta</button>
                    <!-- Contenedor de Interpretacion-->
                    <div class="interpretacion-container">
                        <h1>Sección de rangos de interpretación</h1>
                        <div id="interpretaciones-container">
                            <!-- Rango inicial -->
                            <div class="interpretacion" data-index="0">
                                <input type="text" name="interpretaciones[0][texto]" class="form-control"
                                    placeholder="Interpretación">
                                <input type="number" name="interpretaciones[0][minimo]" class="form-control"
                                    placeholder="Mínimo">
                                <input type="number" name="interpretaciones[0][maximo]" class="form-control"
                                    placeholder="Máximo">
                                <button type="button" class="btn-eliminar-interpretacion">Eliminar rango de
                                    interpretación</button>
                            </div>
                        </div>
                        <button type="button" id="btn-agregar-interpretacion" class="btn-secondary">+ Agregar rango de
                            interpretación</button>
                    </div>
                    <!-- Sección de Áreas -->
                    <div class="area-container">
                        <h1>Sección de áreas</h1>
                        <div id="areas-container">
                            <!-- Área inicial -->
                            <div class="area" data-index="0">
                                <input type="text" name="areas[0][descripcion]" class="form-control"
                                    placeholder="Descripción del área">
                                <button type="button" class="btn-eliminar-area">Eliminar área</button>
                            </div>
                        </div>
                        <button type="button" id="btn-agregar-area" class="btn-secondary">+ Agregar área</button>
                    </div>
                    <button type="submit" class="btn-primary">Guardar encuesta</button>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/encuestas.js') }}"></script>
@endsection
