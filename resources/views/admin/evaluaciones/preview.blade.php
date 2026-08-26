@extends('admin.layout')

@section('title', 'Vista Previa Encuesta')

@section('content')
<link rel="stylesheet" href="{{ asset('css/stylesConfirmarEncuesta.css') }}">

<div class="preview-container">
    <div class="preview-title">
        <h1>Vista Previa: {{ $encuesta['titulo'] }}</h1>
        <a href="javascript:history.back()" class="btn-back">← Modificar</a>
    </div>

    <section class="preview-section">
        <div class="section-header">
            <h3>Descripción</h3>
        </div>
        <div class="section-content">
            <p>{{ $encuesta['descripcion'] ?? 'No se proporcionó descripción' }}</p>
        </div>
    </section>

    <section class="preview-section">
        <div class="section-header">
            <h3>Preguntas</h3>
        </div>
        <div class="section-content">
            <ol class="questions-list">
                @foreach ($encuesta['preguntas'] as $index => $pregunta)
                    <li class="question-item">
                        <div class="question-meta">
                            <span class="question-type badge">
                                @if ($pregunta['tipo'] === 'cerrada')
                                    Opción Múltiple
                                @elseif ($pregunta['tipo'] === 'condicional_una_opcion')
                                    Condicional
                                @else
                                    Abierta
                                @endif
                            </span>
                            <span class="question-area">Área: {{ $pregunta['area_id_temporal']+1 ?? 'General' }}</span>
                        </div>

                        <div class="question-text">{{ $pregunta['texto'] }}</div>

                        @if (in_array($pregunta['tipo'], ['cerrada', 'condicional_una_opcion']) && isset($pregunta['respuestas']))
                            <ul class="answers-list">
                                @foreach ($pregunta['respuestas'] as $respuesta)
                                    <li class="answer-item">
                                        <span class="answer-text">{{ $respuesta['texto'] }}</span>
                                        <span class="answer-value">(Valor: {{ $respuesta['valor'] }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if (isset($pregunta['adicionales']))
                            <div class="additional-questions">
                                @foreach ($pregunta['adicionales'] as $aIndex => $adicional)
                                    <div class="additional-question">
                                        <div class="additional-header">
                                            <em>Pregunta adicional relacionada con:
                                                <strong>{{ $adicional['respuesta_relacionada'] }}</strong>
                                            </em>
                                        </div>
                                        <div class="question-text">{{ $adicional['texto'] }}</div>
                                        <div class="question-meta">
                                            <span class="question-type badge">
                                                {{ $adicional['tipo'] === 'cerrada' ? 'Opción Múltiple' : 'Abierta' }}
                                            </span>
                                            <span class="question-area">Área: {{ $adicional['area_id_temporal'] +1 ?? 'General' }}</span>
                                        </div>

                                        @if ($adicional['tipo'] === 'cerrada' && isset($adicional['respuestas']))
                                            <ul class="answers-list">
                                                @foreach ($adicional['respuestas'] as $respAd)
                                                    <li class="answer-item">
                                                        <span class="answer-text">{{ $respAd['texto'] }}</span>
                                                        <span class="answer-value">(Valor: {{ $respAd['valor'] }})</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="preview-section">
        <div class="section-header">
            <h3>Rangos de Interpretación</h3>
        </div>
        <div class="section-content">
            @if (isset($encuesta['interpretaciones']) && count($encuesta['interpretaciones']) > 0)
                <div class="table-responsive">
                    <table class="preview-table">
                        <thead>
                            <tr>
                                <th>Interpretación</th>
                                <th class="text-center">Mínimo</th>
                                <th class="text-center">Máximo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($encuesta['interpretaciones'] as $interpretacion)
                                <tr>
                                    <td>{{ $interpretacion['texto'] }}</td>
                                    <td class="text-center">{{ $interpretacion['minimo'] }}</td>
                                    <td class="text-center">{{ $interpretacion['maximo'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="no-data">No se definieron rangos de interpretación</p>
            @endif
        </div>
    </section>

    <section class="preview-section">
        <div class="section-header">
            <h3>Áreas</h3>
        </div>
        <div class="section-content">
            @if (isset($encuesta['areas']) && count($encuesta['areas']) > 0)
                <div class="table-responsive">
                    <table class="preview-table">
                        <thead>
                            <tr>
                                <th class="text-center">ID</th>
                                <th>Descripción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($encuesta['areas'] as $index => $area)
                                <tr>
                                    <td class="text-center">{{ $index+1 }}</td>
                                    <td>{{ $area['descripcion'] ?? 'Sin descripción' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="no-data">No se definieron áreas</p>
            @endif
        </div>
    </section>

    <form action="{{ route('admin.guardarNuevaEncuestas') }}" method="POST" class="confirm-form">
        @csrf

        <!-- Campos hidden (se mantienen igual) -->
        <input type="hidden" name="titulo" value="{{ $encuesta['titulo'] }}">
        <input type="hidden" name="descripcion" value="{{ $encuesta['descripcion'] ?? '' }}">

        @foreach ($encuesta['preguntas'] as $index => $pregunta)
            <input type="hidden" name="preguntas[{{ $index }}][texto]" value="{{ $pregunta['texto'] }}">
            <input type="hidden" name="preguntas[{{ $index }}][tipo]" value="{{ $pregunta['tipo'] }}">
            <input type="hidden" name="preguntas[{{ $index }}][area_id_temporal]" value="{{ $pregunta['area_id_temporal'] ?? '' }}">

            @if (isset($pregunta['respuestas']))
                @foreach ($pregunta['respuestas'] as $rIndex => $respuesta)
                    <input type="hidden" name="preguntas[{{ $index }}][respuestas][{{ $rIndex }}][texto]" value="{{ $respuesta['texto'] }}">
                    <input type="hidden" name="preguntas[{{ $index }}][respuestas][{{ $rIndex }}][valor]" value="{{ $respuesta['valor'] }}">
                @endforeach
            @endif

            @if (isset($pregunta['adicionales']))
                @foreach ($pregunta['adicionales'] as $aIndex => $adicional)
                    <input type="hidden" name="preguntas[{{ $index }}][adicionales][{{ $aIndex }}][texto]" value="{{ $adicional['texto'] }}">
                    <input type="hidden" name="preguntas[{{ $index }}][adicionales][{{ $aIndex }}][tipo]" value="{{ $adicional['tipo'] }}">
                    <input type="hidden" name="preguntas[{{ $index }}][adicionales][{{ $aIndex }}][respuesta_relacionada]" value="{{ $adicional['respuesta_relacionada'] }}">
                    <input type="hidden" name="preguntas[{{ $index }}][adicionales][{{ $aIndex }}][area_id_temporal]" value="{{ $adicional['area_id_temporal'] ?? '' }}">

                    @if (isset($adicional['respuestas']))
                        @foreach ($adicional['respuestas'] as $arIndex => $respuestaAdicional)
                            <input type="hidden" name="preguntas[{{ $index }}][adicionales][{{ $aIndex }}][respuestas][{{ $arIndex }}][texto]" value="{{ $respuestaAdicional['texto'] }}">
                            <input type="hidden" name="preguntas[{{ $index }}][adicionales][{{ $aIndex }}][respuestas][{{ $arIndex }}][valor]" value="{{ $respuestaAdicional['valor'] }}">
                        @endforeach
                    @endif
                @endforeach
            @endif
        @endforeach

        @if (isset($encuesta['interpretaciones']))
            @foreach ($encuesta['interpretaciones'] as $iIndex => $interpretacion)
                <input type="hidden" name="interpretaciones[{{ $iIndex }}][texto]" value="{{ $interpretacion['texto'] }}">
                <input type="hidden" name="interpretaciones[{{ $iIndex }}][minimo]" value="{{ $interpretacion['minimo'] }}">
                <input type="hidden" name="interpretaciones[{{ $iIndex }}][maximo]" value="{{ $interpretacion['maximo'] }}">
            @endforeach
        @endif

        @if (isset($encuesta['areas']))
            @foreach ($encuesta['areas'] as $aIndex => $area)
                <input type="hidden" name="areas[{{ $aIndex }}][descripcion]" value="{{ $area['descripcion'] }}">
            @endforeach
        @endif

        <div class="form-actions">
            <button type="submit" class="btn-confirm">Confirmar y Guardar</button>
        </div>
    </form>
</div>
@endsection
