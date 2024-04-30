<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responder Prueba</title>
    <!-- Enlaces a los estilos CSS -->
    <link rel="stylesheet" href="{{ asset('css/stylesPrueba.css') }}">
</head>
<body>
    <header>
        <!-- Encabezado de la página -->
    </header>

    <div class="container">
        @if($preguntas->isNotEmpty())
            <h2>Bienvenido a tu prueba, {{ auth()->user()->nombre }}</h2>
            <h2>{{ $preguntas->first()->prueba->titulo }}</h2>
            <h2>{{ $preguntas->first()->prueba->descripcion }}</h2>
    
            <h3>Preguntas:</h3>
            <form action="{{ route('prueba.guardar', ['prueba_id' => $prueba_id]) }}" method="post">
                @csrf
                <input type="hidden" name="id_prueba" value="{{ $prueba_id }}">
                
                @foreach ($preguntas as $pregunta)
                    <div class="pregunta" id="pregunta_{{ $pregunta->id }}">
                        <strong>{{ $pregunta->id }} {{ $pregunta->pregunta_descripcion }}</strong>
                    </div>
                    <div>
                        @if($pregunta->tipo === 0) <!-- Verificar si la pregunta es de tipo cerrada -->
                            <ul>
                                @if(isset($respuestas[$pregunta->id_pregunta]))
                                    @foreach ($respuestas[$pregunta->id_pregunta] as $respuesta)
                                        <li>
                                            <input type="radio" id="respuesta_{{ $pregunta->id_pregunta }}_{{ $respuesta->id_respuesta }}" name="respuesta[{{ $pregunta->id_pregunta }}]" value="{{ $respuesta->id_respuesta }}" required>
                                            <label for="respuesta_{{ $pregunta->id_pregunta }}_{{ $respuesta->id_respuesta }}">{{ trim($respuesta->respuesta_descripcion) }}</label>
                                        </li>
                                    @endforeach
                                @else
                                    <li>No hay respuestas disponibles para esta pregunta.</li>
                                @endif
                            </ul>
                        @elseif($pregunta->tipo === 1) <!-- Verificar si la pregunta es de tipo abierta -->
                            <input type="text" name="respuesta_abierta[{{ $pregunta->id_pregunta }}]" required>
                        @endif
                    </div>
                @endforeach
    
                <button type="submit" class="btn btn-primary" id="enviarRespuestasButton">Enviar Respuestas</button>
            </form>
        @else
            <p>No se han encontrado preguntas asociadas a la prueba.</p>
        @endif
    </div>
    
    

    <footer>
        <!-- Pie de página -->
    </footer>
</body>
</html>
