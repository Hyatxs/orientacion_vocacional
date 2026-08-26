<?php

namespace App\Http\Controllers;

use App\Imports\ExamenImport;
use App\Models\Area;
use App\Models\Interpretacion;
use App\Models\PreguntaAdicional;
use App\Models\Preguntum;
use App\Models\Prueba;
use App\Models\RespuestaAdicional;
use App\Models\Respuestum;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SubirExamenController extends Controller
{
    public function index()
    {
        return view('admin.subir_examen');
    }
    public function importarExamen(Request $request)
    {
        $request->validate(
            [
                'import_file' => 'required|file|mimes:xlsx,xls|max:5120',
            ],
            [
                'import_file.required' => 'Debes seleccionar un archivo.',
                'import_file.file'     => 'El archivo no es válido.',
                'import_file.mimes'    => 'El archivo debe ser un Excel con extensión .xlsx o .xls.',
                'import_file.max'      => 'El archivo no debe ser mayor a 5 MB.',
            ]
        );
        $file = $request->file('import_file');
        try {
            $importador = new ExamenImport();
            $encuesta = $importador->importarDesdeExcel($file->getRealPath());
            //dd($encuesta);
            if ($encuesta) {
                $this->guardar($encuesta);
                return back()->with('success', 'Prueba importada correctamente');
            }
        } catch (\Exception $e) {
            return back()->withErrors(['import_file' => 'Error al procesar el archivo: ' . $e->getMessage()]);
        }
    }
    protected function guardar($encuesta)
    {
        //guardar prueba
        $Prueba = Prueba::create([
            'titulo' => $encuesta['titulo'],
            'descripcion' => $encuesta['descripcion'] ?? null,
        ]);
        // Guardar áreas y mapear ids temporales a reales
        $areaIdMap = [];
        if (!empty($encuesta['areas'])) {
            foreach ($encuesta['areas'] as $tempId => $areaData) {
                $area = Area::create([
                    'descripcion' => $areaData['descripcion'] ?? null,
                ]);
                $areaIdMap[$tempId] = $area->id; // id real de la tabla
            }
        }
        // Mapear preguntas por número para luego poder enlazar condicionales
        $numeroIdMap = [];

        //guardar solo preguntas principales
        foreach ($encuesta['preguntas'] as $index => $preguntaData) {
            if (isset($preguntaData['es_adicional']) && $preguntaData['es_adicional']) {
                continue; // Se guardan después
            }

            $idArea = isset($preguntaData['area_id']) ? ($areaIdMap[$preguntaData['area_id']] ?? null) : null;

            if ($preguntaData['tipo'] === 'orientadores') {
                $preguntaData['tipo'] = 'lista';
            }
            if ($preguntaData['tipo'] === 'condicional') {
                $preguntaData['tipo'] = 'condicional_una_opcion';
            }

            //Pregunta principal
            $pregunta = Preguntum::create([
                'id_prueba' => $Prueba->id_prueba,
                'id_pregunta' => $index + 1,
                'pregunta_descripcion' => $preguntaData['texto'],
                'tipo' => $preguntaData['tipo'],
                'id_area' => $idArea,
            ]);
            // Mapear número => id_pregunta
            $numeroIdMap[$preguntaData['numero']] = $pregunta;

            // Guardar respuestas si es cerrada o condicional
            if (in_array($preguntaData['tipo'], ['cerrada', 'condicional_una_opcion']) && !empty($preguntaData['respuestas'])) {
                foreach ($preguntaData['respuestas'] as $respuesta) {
                    if (!empty($respuesta['texto'])) {
                        Respuestum::create([
                            'id_prueba' => $Prueba->id_prueba,
                            'id_pregunta' => $pregunta->id_pregunta,
                            'respuesta_descripcion' => $respuesta['texto'],
                            'valor' => $respuesta['valor'] ?? 0,
                        ]);
                    }
                }
            }
        }

        // Guardar preguntas adicionales
        foreach ($encuesta['preguntas'] as $preguntaData) {
            if (!isset($preguntaData['es_adicional']) || !$preguntaData['es_adicional']) {
                continue;
            }

            $areaIdAdicional = isset($preguntaData['area_id']) ? ($areaIdMap[$preguntaData['area_id']] ?? null) : null;
            // Buscar pregunta principal asociada por el número
            $numeroCondicional = explode('.', $preguntaData['numero'])[0]; // ej: "1.1" => "1"
            $preguntaPrincipal = $numeroIdMap[$numeroCondicional] ?? null;

            if (!$preguntaPrincipal) {
                continue; // No se encontró la pregunta condicional base
            }

            $preguntaAdicional = PreguntaAdicional::create([
                'id_prueba' => $Prueba->id_prueba,
                'id_pregunta_condicional' => $preguntaPrincipal->id_pregunta,
                'opcion' => $preguntaData['respuesta_relacionada'],
                'pregunta_descripcion' => $preguntaData['texto'],
                'tipo' => $preguntaData['tipo'],
                'id_area' => $areaIdAdicional,
            ]);
            // Guardar respuestas adicional si es cerrada
            if (in_array($preguntaData['tipo'],['cerrada']) && isset($preguntaData['respuestas'])) {
                foreach ($preguntaData['respuestas'] as $respuestasAdicionalesData) {
                    RespuestaAdicional::create([
                        'id_prueba' => $Prueba->id_prueba,
                        'id_pregunta_adicional' => $preguntaAdicional->id_pregunta_adicional,
                        'respuesta_descripcion' => $respuestasAdicionalesData['texto'],
                        'respuesta_valor' => $respuestasAdicionalesData['valor'] ?? 0,
                    ]);
                }
            }
        }
        // Guardar interpretaciones solo si hay datos
        if (!empty($encuesta['interpretaciones'])) {
            foreach ($encuesta['interpretaciones'] as $interpretacionesData) {
                // Verificar si 'minimo' no es nulo antes de intentar guardar
                if (!is_null($interpretacionesData['minimo'])) {
                    Interpretacion::create([
                        'id_prueba' => $Prueba->id_prueba,
                        'rango' => $interpretacionesData['minimo'],
                        'resultado' => $interpretacionesData['texto'],
                    ]);
                }
            }
        }
    }
}
