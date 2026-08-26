<?php
namespace App\Exports;

use App\Models\RespuestaAlumno;
use App\Models\Respuestum;
use App\Models\Orientadore;
use App\Models\Preguntum;
use App\Models\PreguntaAdicional;
use App\Models\RespuestaAdicional;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Support\Facades\DB;

class ReporteConcentradoSheet implements FromArray, WithTitle
{
    protected $id_prueba;

    public function __construct($id_prueba)
    {
        $this->id_prueba = $id_prueba;
    }

    public function array(): array
    {
        $datos = [];
        $datos[] = ['ID', 'Nombre', 'Número de Pregunta', 'Pregunta', 'Respuesta', 'Valor', 'Puntaje', 'Interpretación'];

        // Cambiar el orden para primero obtener las preguntas normales
        $respuestas = RespuestaAlumno::where('id_prueba', $this->id_prueba)
            ->orderBy('matricula_alumno')
            ->orderByRaw('id_pregunta IS NULL, id_pregunta') // Primero las preguntas normales
            ->orderBy('id_pregunta_adicional') // Después las adicionales
            ->get();

        foreach ($respuestas as $respuesta) {
            $alumno = $respuesta->usuario()->first();
            $nombre = $alumno ? $alumno->nombre : 'Sin nombre';
            $matricula = $respuesta->matricula_alumno;

            $numero = $respuesta->id_pregunta ?? 'A' . $respuesta->id_pregunta_adicional;

            // Obtener texto de la pregunta
            if ($respuesta->id_pregunta) {
                $pregunta = Preguntum::where('id_prueba', $this->id_prueba)
                    ->where('id_pregunta', $respuesta->id_pregunta)
                    ->first();
            } else {
                $pregunta = PreguntaAdicional::where('id_pregunta_adicional', $respuesta->id_pregunta_adicional)
                    ->where('id_prueba', $this->id_prueba)
                    ->first();
            }

            $preguntaTexto = $pregunta ? $pregunta->pregunta_descripcion : 'Pregunta no encontrada';

            // Inicializar valores
            $respuestaTexto = '';
            $valor = 0;

            // Procesar tipo de respuesta
            if ($respuesta->id_pregunta && $respuesta->opcion_id) {
                // Pregunta normal con opción
                $opcion = Respuestum::find($respuesta->opcion_id);
                if ($opcion) {
                    $respuestaTexto = $opcion->respuesta_descripcion;
                    $valor = $opcion->valor;
                }
            } elseif ($respuesta->respuesta_texto) {
                // Pregunta abierta
                $respuestaTexto = $respuesta->respuesta_texto;
                $valor = 0;
            } elseif ($respuesta->tutor) {
                // Lista tipo tutor
                $orientador = Orientadore::find($respuesta->tutor);
                $respuestaTexto = $orientador ? $orientador->nombre : 'Desconocido';
                $valor = 0;
            }
            // Pregunta adicional con opción
            elseif ($respuesta->id_pregunta_adicional && $respuesta->opcion_id) {
                $respuestaAdicional = \App\Models\RespuestaAdicional::where('id_prueba', $this->id_prueba)
                    ->where('id_pregunta_adicional', $respuesta->id_pregunta_adicional)
                    ->where('id_respuesta_adicional', $respuesta->opcion_id)
                    ->first();

                if ($respuestaAdicional) {
                    $respuestaTexto = $respuestaAdicional->respuesta_descripcion;
                    $valor = $respuestaAdicional->respuesta_valor;
                }
            }

            // Puntaje (de la evaluación relacionada con el contesto)
            $puntaje = $respuesta->contesto ? ($respuesta->contesto->evaluacion ?? 'Sin puntaje') : 'Sin puntaje';

            // Interpretación
            $interpretacion = $respuesta->contesto ? ($respuesta->contesto->interpretacion->resultado ?? 'Sin interpretación') : 'Sin interpretación';

            $datos[] = [
                $matricula,
                $nombre,
                $numero,
                $preguntaTexto,
                $respuestaTexto,
                $valor,
                $puntaje,
                $interpretacion
            ];
        }

        return $datos;
    }

    public function title(): string
    {
        return 'Concentrado';
    }
}
