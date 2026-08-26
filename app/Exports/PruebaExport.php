<?php

namespace App\Exports;

use App\Models\Preguntum;
use App\Models\RespuestaAlumno;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;

class PruebaExport implements FromView
{
    use Exportable;

    protected $idPrueba;

    public function __construct($idPrueba)
    {
        $this->idPrueba = $idPrueba;
    }

    public function view(): View
    {
        // Obtener los datos de la prueba
        $preguntas = Preguntum::where('id_prueba', $this->idPrueba)
            ->orderBy('id_pregunta')
            ->get();
        $respuestas = RespuestaAlumno::orderBy('id_prueba')->orderBy('id_pregunta')->get();
        $respuestas = RespuestaAlumno::where('id_prueba', $this->idPrueba)
                        ->orderBy('id_pregunta')
                        ->get();

        // Organizar los datos según la estructura deseada en el archivo Excel
        $data = [];

        foreach ($preguntas as $pregunta) {
            $respuestasPregunta = $respuestas->where('id_pregunta', $pregunta->id_pregunta);

            foreach ($respuestasPregunta as $respuesta) {
                // Agregar los datos de cada respuesta a la colección de datos
                $data[] = [
                    'Nombre' => $respuesta->usuario->nombre,
                    'Matrícula' => $respuesta->usuario->matricula,
                    'Pregunta' => $pregunta->pregunta_descripcion,
                    'Respuesta' => $respuesta->respuesta_texto ?? $respuesta->respuestum->respuesta_descripcion ?? '', // Ajustar según el tipo de respuesta
                    'Pregunta Adicional' => $respuesta->pregunta_adicional->pregunta_descripcion ?? '', // Si no hay pregunta adicional, dejar en blanco
                    'Respuesta Adicional' => $respuesta->respuestaAdicional->respuesta_descripcion ?? '', // Si no hay respuesta adicional, dejar en blanco
                    'Evaluación' => $respuesta->evaluacion ?? '', // Si no hay evaluación, dejar en blanco
                    'Interpretación' => $respuesta->interpretacion->resultado ?? '', // Si no hay interpretación, dejar en blanco
                ];
            }
        }

        // Devolver la vista que renderizará los datos en el archivo Excel
        return view('exports.prueba', [
            'data' => $data,
        ]);
    }
}
