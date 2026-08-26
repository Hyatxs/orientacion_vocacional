<?php

namespace App\Exports;

use App\Models\PreguntaAdicional;
use App\Models\Preguntum;
use App\Models\RespuestaAlumno;
use App\Models\Respuestum;
use Maatwebsite\Excel\Concerns\FromCollection;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;


class ReportePorPreguntaSheet implements FromArray, WithTitle
{
    protected $id_prueba;

    public function __construct($id_prueba)
    {
        $this->id_prueba = $id_prueba;
    }

    public function array(): array
    {
        $datos = [];
        $datos[] = ['#Pregunta', 'Pregunta', '1', '2', '3', '4', '5', 'Moda de respuesta seleccionada'];

        $respuestas = RespuestaAlumno::where('id_prueba', $this->id_prueba)
            ->whereNotNull('id_pregunta')
            ->whereNotNull('opcion_id')
            ->get();

        $preguntas = [];

        foreach ($respuestas as $respuesta) {
            $preguntaId = $respuesta->id_pregunta;
            $opcion = Respuestum::find($respuesta->opcion_id);

            if ($opcion && in_array($opcion->valor, [1, 2, 3, 4, 5])) {
                if (!isset($preguntas[$preguntaId])) {
                    $preguntas[$preguntaId] = [
                        'descripcion' => '',
                        'respuestas' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
                    ];
                }

                // Guardamos la descripción de la pregunta si aún no la tenemos
                if ($preguntas[$preguntaId]['descripcion'] === '') {
                    $pregunta = Preguntum::where('id_prueba', $this->id_prueba)
                        ->where('id_pregunta', $preguntaId)
                        ->first();
                    $preguntas[$preguntaId]['descripcion'] = $pregunta ? $pregunta->pregunta_descripcion : 'Pregunta no encontrada';
                }

                $preguntas[$preguntaId]['respuestas'][$opcion->valor]++;
            }
        }

        // Armar los datos finales
        foreach ($preguntas as $id => $info) {
            $respuestas = $info['respuestas'];
            $moda = array_keys($respuestas, max($respuestas));
            $modaTexto = count($moda) === 1 ? $moda[0] : implode('/', $moda); // Si hay empate

            $datos[] = [
                $id,
                $info['descripcion'],
                $respuestas[1],
                $respuestas[2],
                $respuestas[3],
                $respuestas[4],
                $respuestas[5],
                $modaTexto
            ];
        }

        return $datos;
    }

    public function title(): string
    {
        return 'Por Pregunta';
    }
}
