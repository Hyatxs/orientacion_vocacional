<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Respuestas por Estudiante</title>
</head>
<body>
    <h1>Respuestas por Estudiante</h1>
    <a href="{{ url('/respuestas/por-pregunta') }}">Ver respuestas por pregunta</a>
    <a href="{{ url('/respuestas/por-unidad-academica') }}">Ver respuestas por unidad académica</a>

    @foreach($estudiantes as $estudiante)
        <h2>Estudiante: {{ $estudiante->nombre }}</h2>
        @foreach($estudiante->respuesta_alumnos as $respuesta)
            <p>Pregunta: {{ optional($respuesta->preguntum)->pregunta_descripcion }}</p>
            <p>Respuesta: {{ $respuesta->respuesta_texto }}</p>
            @if($respuesta->respuestum)
                <p>Opción: {{ $respuesta->respuestum->opcion_descripcion }}</p>
            @endif
            @if($respuesta->pregunta_adicional)
                <p>Pregunta Adicional: {{ $respuesta->pregunta_adicional->descripcion }}</p>
            @endif
            @if($respuesta->respuestaAdicional)
                <p>Respuesta Adicional: {{ $respuesta->respuestaAdicional->descripcion }}</p>
            @endif
        @endforeach
        @foreach($estudiante->contestados as $contesto)
            <p>Evaluación: {{ $contesto->evaluacion }}</p>
            <p>Interpretación: {{ optional($contesto->interpretacion)->resultado }}</p>
        @endforeach
    @endforeach
</body>
</html>
