@extends('admin.layout')

@section('title', 'Editar Prueba')

<link rel="stylesheet" href="{{ asset('css/stylesEditarPrueba.css') }}">

@section('content')
    <div class="container">
        <div class="title">
            <h1>Editar Prueba: {{ $prueba->titulo }}</h1>
            <a href="{{ route('admin.evaluaciones') }}" class="btn-back">Cancelar</a>
        </div>

        <!-- Formulario para editar la prueba -->
        <form action="" method="POST">
            @csrf
            @method('PUT')

            <!-- Información básica de la prueba -->
            <div class="form-group">
                <label for="titulo">Título de la Prueba:</label>
                <input type="text" name="titulo" id="titulo" value="{{ $prueba->titulo }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea name="descripcion" id="descripcion" class="form-control" required>{{ $prueba->descripcion }}</textarea>
            </div>

            <!-- Sección de preguntas y respuestas -->
            <h2>Preguntas y Respuestas</h2>
            @foreach ($prueba->pregunta as $pregunta)
                <div class="pregunta-section">
                    <h3>Editar Pregunta: </h3>
                    <div class="form-group">
                        <label for="pregunta_{{ $pregunta->id_pregunta }}">Pregunta:</label>
                        <input type="text" name="preguntas[{{ $pregunta->id_pregunta }}][pregunta_descripcion]"
                               id="pregunta_{{ $pregunta->id_pregunta }}"
                               value="{{ $pregunta->pregunta_descripcion }}"
                               class="form-control" required>
                    </div>

                    <!-- Buscar las respuestas que corresponden a esta pregunta -->
                    @foreach ($respuestas->where('id_pregunta', $pregunta->id_pregunta) as $respuesta)
                        <div class="respuesta">
                            <label for="respuesta_{{ $respuesta->id_respuesta }}">Respuesta:</label>
                            <input type="text" name="respuestas[{{ $pregunta->id_pregunta }}][{{ $respuesta->id_respuesta }}][respuesta_descripcion]"
                                   id="respuesta_{{ $respuesta->id_respuesta }}"
                                   value="{{ $respuesta->respuesta_descripcion }}" class="form-control" required>

                            <label for="valor_{{ $respuesta->id_respuesta }}">Valor:</label>
                            <input type="number" name="valores[{{ $pregunta->id_pregunta }}][{{ $respuesta->id_respuesta }}][valor]"
                                   id="valor_{{ $respuesta->id_respuesta }}"
                                   value="{{ $respuesta->valor }}" class="form-control" required>
                        </div>
                    @endforeach
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </form>
    </div>
@endsection
