<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prueba;
use App\Models\Preguntum;
use App\Models\RespuestaAlumno;
use App\Models\Respuestum;
use App\Models\PreguntaAdicional;

use App\Models\Contesto;
use App\Models\Interpretacion;
use App\Models\Usuario;
use Illuminate\Support\Str;

use App\Models\RespuestaArea;
use App\Models\AreaPrueba;
use App\Models\PruebaAsignada;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;



    use Illuminate\Support\Collection;


class PruebaController extends Controller
{

    public function mostrarPruebasDisponibles(Request $request)
    {
        $matricula = auth()->user()->matricula;

        // 1. Pruebas normales que no están asignadas a áreas y no han sido contestadas por el alumno
        $pruebasNormales = Prueba::whereNotIn('id_prueba', function ($query) {
            $query->select('id_prueba')->from('area_prueba');
        })
            ->whereNotIn('id_prueba', function ($query) use ($matricula) {
                $query->select('id_prueba')
                    ->from((new RespuestaAlumno)->getTable())
                    ->where('matricula_alumno', $matricula);
            })
            ->get();

        // 2. Pruebas asignadas que no han sido contestadas
        $pruebasAsignadas = Prueba::whereIn('id_prueba', function ($query) use ($matricula) {
            $query->select('id_prueba')->from('prueba_asignada')->where('matricula_alumno', $matricula);
        })
            ->whereNotIn('id_prueba', function ($query) use ($matricula) {
                $query->select('id_prueba')
                    ->from((new RespuestaAlumno)->getTable())
                    ->where('matricula_alumno', $matricula);
            })
            ->get();

        // 3. Combinar ambas colecciones (Collection de Laravel)
        $pruebasCombinadas = $pruebasNormales->concat($pruebasAsignadas);

        // 4. Paginar manualmente la colección combinada
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 9;
        $currentItems = $pruebasCombinadas->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginatedPruebas = new LengthAwarePaginator(
            $currentItems,
            $pruebasCombinadas->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('alumno.pruebas_disponibles', ['pruebas' => $paginatedPruebas]);
    }



    public function mostrarPrueba($prueba_id)
    {
        $unidadAcademica = auth()->user()->unidad_academica;
        $orientadores = Usuario::where('unidad_academica', $unidadAcademica)->where('rango', 3)->get();
        $prueba = Prueba::findOrFail($prueba_id);
        $preguntas = Preguntum::where('id_prueba', $prueba_id)->get();
        $respuestas = [];
        $preguntasAdicionales = [];
        foreach ($preguntas as $pregunta) {
            $respuestas[$pregunta->id_pregunta] = Respuestum::where('id_pregunta', $pregunta->id_pregunta)
                ->where('id_prueba', $prueba_id)
                ->orderBy('respuesta_descripcion')
                ->get();

            $preguntasAdicionales[$pregunta->id_pregunta] = PreguntaAdicional::where('id_prueba', $prueba_id)
                ->where('id_pregunta_condicional', $pregunta->id_pregunta)
                ->get();
        }
        return view('alumno.Prueba', compact('prueba_id', 'prueba', 'preguntas', 'respuestas', 'preguntasAdicionales', 'orientadores'));
    }

   public function guardarRespuestas(Request $request, $prueba_id)
{
    // Validación simple (si quieres asegurar que venga en la ruta y sea numérico)
    if (!$prueba_id) {
        return back()->with('error', 'Falta el ID de la prueba.');
    }

    if ($request->has('respuesta')) {
        foreach ($request->respuesta as $preguntaId => $respuestaId) {
            $this->guardarRespuestaPrincipal($prueba_id, $preguntaId, $respuestaId);
        }
    }

    if ($request->has('respuesta_adicional')) {
        foreach ($request->respuesta_adicional as $preguntaAdicionalId => $respuestaAdicionalId) {
            if (empty($respuestaAdicionalId)) {
                return back()->with('error', 'Por favor, responde todas las preguntas adicionales.');
            }
            $this->guardarRespuestaAdicional($prueba_id, $preguntaAdicionalId, $respuestaAdicionalId);
        }
    }

    if ($request->has('respuesta_abierta')) {
        foreach ($request->respuesta_abierta as $preguntaId => $respuestaAbierta) {
            $this->guardarRespuestaAbierta($prueba_id, $preguntaId, $respuestaAbierta);
        }
    }

    if ($request->has('jerarquia')) {
        foreach ($request->jerarquia as $preguntaId => $respuestasJerarquia) {
            foreach ($respuestasJerarquia as $respuestaId => $valorJerarquia) {
                $this->guardarJerarquia($prueba_id, $preguntaId, $respuestaId, $valorJerarquia);
            }
        }

        $this->procesarAreaGanadora($prueba_id, auth()->user()->matricula);
    }

    if ($request->has('orientador')) {
        foreach ($request->orientador as $preguntaId => $orientadorId) {
            $this->guardarOrientador($prueba_id, $preguntaId, $orientadorId);
        }
    }

    $evaluacion = $this->calcularEvaluacion($prueba_id);

    return redirect()->route('alumno')->with('success', 'Prueba finalizada exitosamente. Evaluación: ' . json_encode($evaluacion));
}


    protected function guardarJerarquia($idPrueba, $idPregunta, $idRespuesta, $valor)
    {
        \App\Models\RespuestaAlumno::create([
            'matricula_alumno' => auth()->user()->matricula,
            'id_prueba' => $idPrueba,
            'id_pregunta' => $idPregunta,
            'opcion_id' => $idRespuesta,
            'respuesta_texto' => $valor
        ]);
    }

     protected function procesarAreaGanadora($idPrueba, $matricula)
    {
        $respuestas = RespuestaAlumno::where('matricula_alumno', $matricula)
            ->where('id_prueba', $idPrueba)
            ->whereNotNull('opcion_id')
            ->whereNotNull('respuesta_texto')
            ->get();

        $puntajes = [];

        foreach ($respuestas as $respuesta) {
            $areas = RespuestaArea::where('id_respuesta', $respuesta->opcion_id)->pluck('id_area');

            foreach ($areas as $idArea) {
                if (!isset($puntajes[$idArea])) {
                    $puntajes[$idArea] = 0;
                }
                $puntajes[$idArea] += intval($respuesta->respuesta_texto);
            }
        }

        if (!empty($puntajes)) {
            // Ordenar de mayor a menor
            arsort($puntajes);

            // Puntaje máximo
            $maxPuntaje = reset($puntajes);

            // Verificar si hay más de un área con el puntaje máximo
            $areasMaximas = array_keys($puntajes, $maxPuntaje);

            if (count($areasMaximas) > 1) {
                // Caso 1: varias áreas empatadas en primer lugar
                $areasSeleccionadas = $areasMaximas;
            } else {
                // Caso 2: no hay empate → tomar las dos primeras áreas
                $areasSeleccionadas = array_slice(array_keys($puntajes), 0, 2);
            }

            // Asignar pruebas correspondientes
            foreach ($areasSeleccionadas as $idArea) {
                $areaPrueba = AreaPrueba::where('id_area', $idArea)->first();

                if ($areaPrueba) {
                    $yaAsignada = PruebaAsignada::where('matricula_alumno', $matricula)
                        ->where('id_prueba', $areaPrueba->id_prueba)
                        ->exists();

                    if (!$yaAsignada) {
                        PruebaAsignada::create([
                            'matricula_alumno' => $matricula,
                            'id_prueba' => $areaPrueba->id_prueba,
                        ]);
                    }
                }
            }
        }
    }
    private function guardarOrientador($pruebaId, $preguntaId, $orientadorId)
    {
        $orientadorExistente = RespuestaAlumno::where('matricula_alumno', auth()->id())
            ->where('id_prueba', $pruebaId)
            ->where('id_pregunta', $preguntaId)
            ->whereNotNull('orientador')
            ->first();
        if (!$orientadorExistente) {
            $respuesta = new RespuestaAlumno();
            $respuesta->matricula_alumno = auth()->user()->matricula;
            $respuesta->id_prueba = $pruebaId;
            $respuesta->id_pregunta = $preguntaId;
            $respuesta->orientador = $orientadorId;
            $respuesta->save();
        }
    }

    private function guardarRespuestaPrincipal($pruebaId, $preguntaId, $respuestaId)
    {
        $respuestaExistente = RespuestaAlumno::where('matricula_alumno', auth()->user()->matricula)
            ->where('id_prueba', $pruebaId)
            ->where('id_pregunta', $preguntaId)
            ->first();
        if (!$respuestaExistente) {
            $respuesta = new RespuestaAlumno();
            $respuesta->matricula_alumno = auth()->user()->matricula;
            $respuesta->id_prueba = $pruebaId;
            $respuesta->id_pregunta = $preguntaId;
            $respuesta->opcion_id = $respuestaId;
            $respuesta->save();
        }
    }

    private function guardarRespuestaAdicional($pruebaId, $preguntaAdicionalId, $respuestaAdicionalId)
    {
        $respuestaAdicionalExistente = RespuestaAlumno::where('matricula_alumno', auth()->user()->matricula)
            ->where('id_prueba', $pruebaId)
            ->where('id_pregunta_adicional', $preguntaAdicionalId)
            ->first();

        if (!$respuestaAdicionalExistente) {
            $respuestaAdicional = new RespuestaAlumno();
            $respuestaAdicional->matricula_alumno = auth()->user()->matricula;
            $respuestaAdicional->id_prueba = $pruebaId;
            $respuestaAdicional->id_pregunta_adicional = $preguntaAdicionalId;
            $respuestaAdicional->opcion_id = $respuestaAdicionalId;
            $respuestaAdicional->save();
        }
    }

    private function guardarRespuestaAbierta($pruebaId, $preguntaId, $respuestaAbierta)
    {
        $respuestaAbiertaExistente = RespuestaAlumno::where('matricula_alumno', auth()->user()->matricula)
            ->where('id_prueba', $pruebaId)
            ->where('id_pregunta', $preguntaId)
            ->first();
        if (!$respuestaAbiertaExistente) {
            $respuesta = new RespuestaAlumno();
            $respuesta->matricula_alumno = auth()->user()->matricula;
            $respuesta->id_prueba = $pruebaId;
            $respuesta->id_pregunta = $preguntaId;
            $respuesta->respuesta_texto = $respuestaAbierta;
            $respuesta->save();
        }
    }

    public function contarPruebasDisponibles()
    {
        $cantidad = Prueba::whereNotIn('id_prueba', function ($query) {
            $query->select('id_prueba')
                ->from(with(new RespuestaAlumno())->getTable())
                ->where('matricula_alumno', auth()->user()->matricula);
        })->count();

        return $cantidad;
    }



public function calcularEvaluacion($prueba_id)
{
    $alumnoId = auth()->user()->matricula;

    $respuestas = RespuestaAlumno::with([
        'respuestum',
        'respuestaAdicional',
        'pregunta_adicional.area'
    ])
        ->where('id_prueba', $prueba_id)
        ->where('matricula_alumno', $alumnoId)
        ->get();

    if ($respuestas->isEmpty()) {
        // Opcional: log para debugging
        \Log::warning("calcularEvaluacion: no hay respuestas para alumno {$alumnoId} prueba {$prueba_id}");
    }

    $evaluacionPorArea = [];
    $totalEvaluacion = 0;

    foreach ($respuestas as $respuesta) {
        // 1) Determinar el valor de la respuesta
        $valor = 0;

        // Jerarquía (valor numérico guardado en respuesta_texto)
        if (!is_null($respuesta->respuesta_texto) && is_numeric(trim($respuesta->respuesta_texto))) {
            $valor = floatval(trim($respuesta->respuesta_texto));
        }
        // Respuesta normal (opción vinculada)
        elseif ($respuesta->respuestum) {
            $valor = floatval($respuesta->respuestum->valor);
        }
        // Respuesta adicional
        elseif ($respuesta->respuestaAdicional) {
            $valor = floatval($respuesta->respuestaAdicional->respuesta_valor);
        }

        if ($valor == 0) {
            continue;
        }

        $totalEvaluacion += $valor;

        // 2) Determinar área correspondiente (prioridad)
        $idArea = null;

        // A) Pregunta principal -> usar llave compuesta (id_prueba + id_pregunta)
        if (!empty($respuesta->id_pregunta)) {
            $pregunta = Preguntum::where('id_prueba', $prueba_id)
                ->where('id_pregunta', $respuesta->id_pregunta)
                ->first();

            if ($pregunta && !empty($pregunta->id_area)) {
                $idArea = $pregunta->id_area;
            }
        }

        // B) Pregunta adicional -> área en relación cargada (pregunta_adicional.area)
        if (!$idArea && isset($respuesta->pregunta_adicional) && $respuesta->pregunta_adicional && $respuesta->pregunta_adicional->area) {
            $idArea = $respuesta->pregunta_adicional->area->id;
        }

        // C) Si aún no hay área, buscar por la respuesta (RespuestaArea) — devolverá 1 área (la primera)
        if (!$idArea && !empty($respuesta->opcion_id)) {
            $idArea = RespuestaArea::where('id_respuesta', $respuesta->opcion_id)->value('id_area');
        }

        // Si se encontró área, acumular por área
        if ($idArea) {
            $evaluacionPorArea[$idArea] = ($evaluacionPorArea[$idArea] ?? 0) + $valor;
        }
    }

    // 3) Guardar evaluación general (id_area = NULL)
    // Buscar interpretación general de forma segura (si la tabla interpretacion tiene id_area o no)
    if (Schema::hasColumn('interpretacion', 'id_area')) {
        $interpretacionGeneral = Interpretacion::where('id_prueba', $prueba_id)
            ->whereNull('id_area')
            ->where('rango', '<=', $totalEvaluacion)
            ->orderBy('rango', 'desc')
            ->first();
    } else {
        $interpretacionGeneral = Interpretacion::where('id_prueba', $prueba_id)
            ->where('rango', '<=', $totalEvaluacion)
            ->orderBy('rango', 'desc')
            ->first();
    }

    Contesto::updateOrCreate(
        [
            'id_alumno' => $alumnoId,
            'id_prueba' => $prueba_id,
            'id_area'   => null,
        ],
        [
            'evaluacion'        => $totalEvaluacion,
            'id_interpretacion' => $interpretacionGeneral ? $interpretacionGeneral->id : null,
        ]
    );

    // 4) Guardar evaluación por cada área encontrada
    foreach ($evaluacionPorArea as $idArea => $puntajeArea) {
        if (Schema::hasColumn('interpretacion', 'id_area')) {
            $interpretacionArea = Interpretacion::where('id_prueba', $prueba_id)
                ->where('id_area', $idArea)
                ->where('rango', '<=', $puntajeArea)
                ->orderBy('rango', 'desc')
                ->first();
        } else {
            $interpretacionArea = Interpretacion::where('id_prueba', $prueba_id)
                ->where('rango', '<=', $puntajeArea)
                ->orderBy('rango', 'desc')
                ->first();
        }

        Contesto::updateOrCreate(
            [
                'id_alumno' => $alumnoId,
                'id_prueba' => $prueba_id,
                'id_area'   => $idArea,
            ],
            [
                'evaluacion'        => $puntajeArea,
                'id_interpretacion' => $interpretacionArea ? $interpretacionArea->id : null,
            ]
        );
    }

    // Opcional: log para depuración
    \Log::info("calcularEvaluacion: alumno {$alumnoId} prueba {$prueba_id} => total {$totalEvaluacion}", ['areas' => $evaluacionPorArea]);

    return [
        'general' => $totalEvaluacion,
        'areas'   => $evaluacionPorArea,
    ];
}




}
