

<a href="{{ url('/respuestas/por-estudiante') }}">Ver respuestas por estudiante</a>
<a href="{{ url('/respuestas/por-unidad-academica') }}">Ver respuestas por unidad académica</a>
@foreach($preguntas as $pregunta)
    <h2>Pregunta: {{ $pregunta->pregunta_descripcion }}</h2>
    @foreach($pregunta->respuesta_alumnos as $respuesta)
        <p>Estudiante: {{ $respuesta->usuario->nombre }}</p>
        <p>Respuesta: {{ $respuesta->respuesta_texto }}</p>
    @endforeach
@endforeach
