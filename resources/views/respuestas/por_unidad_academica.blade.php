<a href="{{ url('/respuestas/por-pregunta') }}">Ver respuestas por pregunta</a>
<a href="{{ url('/respuestas/por-estudiante') }}">Ver respuestas por por-estudiante</a>
@foreach($respuestasPorUnidad as $unidadAcademica => $estudiantes)
    <h2>Unidad Académica: {{ $unidadAcademica }}</h2>
    @foreach($estudiantes as $estudiante)
        <h3>Estudiante: {{ $estudiante->nombre }}</h3>
        @foreach($estudiante->respuesta_alumnos as $respuesta)
            <p>Pregunta: {{ $respuesta->preguntum->pregunta_descripcion }}</p>
            <p>Respuesta: {{ $respuesta->respuesta_texto }}</p>
        @endforeach
    @endforeach
@endforeach
