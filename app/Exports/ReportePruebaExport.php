<?php

namespace App\Exports;

use App\Models\Prueba;
use App\Models\Usuario;
use App\Models\RespuestaAlumno;
use App\Models\Respuestum;
use App\Models\Contesto;
use App\Models\Preguntum;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class ReportePruebaExport implements FromArray, WithTitle
{
    protected $id_prueba;

    public function __construct($id_prueba)
    {
        $this->id_prueba = $id_prueba;
    }

    public function title(): string
    {
        return 'Reporte Prueba';
    }

    public function array(): array
    {
        $data = [];

        // 1. Recuperamos todas las respuestas de la prueba
        $respuestasBase = Respuestum::where('id_prueba', $this->id_prueba)
            ->with('respuesta_area.area')
            ->get();

        if ($respuestasBase->isEmpty()) {
            return $data; // no hay respuestas
        }

        // 2. Crear numeración consecutiva global para todas las respuestas de la prueba
        $numeracion = [];
        $contador = 1;
        foreach ($respuestasBase as $resp) {
            $numeracion[$resp->id_respuesta] = $contador;
            $contador++;
        }

        // 3. Determinar las áreas usando las respuestas de la primera pregunta
        $primeraPregunta = Preguntum::where('id_prueba', $this->id_prueba)
            ->orderBy('id_pregunta')
            ->first();

        if (!$primeraPregunta) {
            return $data; // no hay preguntas
        }

        $respuestasPrimeraPregunta = $respuestasBase->where('id_pregunta', $primeraPregunta->id_pregunta);

        $areas = $respuestasPrimeraPregunta->map(function ($r) {
            return [
                'id_area' => $r->respuesta_area->id_area,
                'descripcion' => $r->respuesta_area->area->descripcion
            ];
        })->unique('id_area')->values();

        // 4. Traer todos los alumnos que contestaron la prueba
        $alumnos = Usuario::whereHas('respuesta_alumnos', function ($q) {
            $q->where('id_prueba', $this->id_prueba);
        })->get();

        foreach ($alumnos as $alumno) {
            // -------------------------------
            // Datos del alumno
            // -------------------------------
            $data[] = [
                'Matrícula: ' . $alumno->matricula,
                'Nombre: ' . $alumno->nombre,
                'Sección: ' . $alumno->seccion,
                'Unidad Académica: ' . $alumno->unidad_academica,
            ];

            // -------------------------------
            // Respuestas del alumno
            // -------------------------------
            $respuestasAlumno = RespuestaAlumno::where('id_prueba', $this->id_prueba)
                ->where('matricula_alumno', $alumno->matricula)
                ->orderBy('id_pregunta')
                ->get()
                ->groupBy('id_pregunta');

            foreach ($respuestasAlumno as $preguntaId => $respuestas) {
                $fila = [];
                foreach ($areas as $area) {
                    // Buscar la respuesta del alumno que pertenece a este área
                    $respuesta = $respuestas->first(function ($resp) use ($area) {
                        return optional($resp->respuestum->respuesta_area)->id_area == $area['id_area'];
                    });

                    if ($respuesta) {
                        $numeroConsecutivo = $numeracion[$respuesta->opcion_id] ?? $respuesta->opcion_id;
                        $fila[] = $numeroConsecutivo . ".(" . $respuesta->respuesta_texto . ")";
                    } else {
                        $fila[] = '';
                    }
                }
                $data[] = $fila;
            }

            // -------------------------------
            // Totales por área
            // -------------------------------
            $totalesFila = [];
            foreach ($areas as $area) {
                $contesto = Contesto::where('id_prueba', $this->id_prueba)
                    ->where('id_alumno', $alumno->matricula)
                    ->where('id_area', $area['id_area'])
                    ->first();

                $totalesFila[] = $contesto ? $contesto->evaluacion : 0;
            }
            $data[] = $totalesFila;

            // -------------------------------
            // Nombres de áreas
            // -------------------------------
            $data[] = $areas->pluck('descripcion')->toArray();

            // -------------------------------
            // Fila en blanco
            // -------------------------------
            $data[] = [];
        }

        return $data;
    }
}
