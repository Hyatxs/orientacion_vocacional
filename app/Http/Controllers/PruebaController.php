<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prueba;
use App\Models\Preguntum;
use App\Models\RespuestaAlumno;
use App\Models\Respuestum;

class PruebaController extends Controller
{
    public function mostrarPruebasDisponibles()
    {
        // Obtener las pruebas que el usuario aún no ha respondido
        $pruebas = Prueba::whereNotIn('id_prueba', function ($query) {
            $query->select('id_prueba')
                  ->from(with(new RespuestaAlumno())->getTable())
                  ->where('matricula_alumno', auth()->id());
        })->get();

        return view('alumno.pruebas_disponibles', ['pruebas' => $pruebas]);
    }

    public function mostrarPrueba($prueba_id)
    {
        // Buscar la prueba por su ID
        $prueba = Prueba::findOrFail($prueba_id);

        // Recuperar las preguntas asociadas a la prueba
        $preguntas = Preguntum::where('id_prueba', $prueba_id)->get();
        
        // Recuperar las respuestas asociadas a cada pregunta y a la prueba específica
        $respuestas = [];
        foreach ($preguntas as $pregunta) {
            // Obtener las respuestas para cada pregunta y la prueba específica
            $respuestas[$pregunta->id_pregunta] = Respuestum::where('id_pregunta', $pregunta->id_pregunta)
                                                            ->where('id_prueba', $prueba_id)
                                                            ->get();
        }

        // Pasar las preguntas y las respuestas a la vista 'prueba.blade.php'
        return view('alumno.prueba', ['prueba_id' => $prueba_id, 'prueba' => $prueba, 'preguntas' => $preguntas, 'respuestas' => $respuestas]);
    }
    
    
    public function guardarRespuestas(Request $request, $prueba_id)
{
    // Validar los datos del formulario
    $request->validate([
        'id_prueba' => 'required',
    ]);

    // Obtener el ID de la prueba del formulario
    $pruebaId = $request->input('id_prueba');

    // Verificar si se enviaron respuestas cerradas
    if ($request->has('respuesta')) {
        // Procesar las respuestas cerradas enviadas
        foreach ($request->respuesta as $preguntaId => $respuestaId) {
            // Crear una nueva instancia de RespuestaAlumno para respuestas cerradas y guardarla en la base de datos
            $respuesta = new RespuestaAlumno();
            $respuesta->matricula_alumno = auth()->id(); // Suponiendo que estás guardando la matrícula del alumno
            $respuesta->id_prueba = $pruebaId;
            $respuesta->id_pregunta = $preguntaId;
            $respuesta->opcion_id = $respuestaId;
            $respuesta->save();
        }
    }

    // Verificar si se enviaron respuestas abiertas
    if ($request->has('respuesta_abierta')) {
        // Procesar y guardar las respuestas abiertas
        foreach ($request->respuesta_abierta as $preguntaId => $respuestaTexto) {
            // Crear una nueva instancia de RespuestaAlumno para respuestas abiertas y guardarla en la base de datos
            $respuestaAbierta = new RespuestaAlumno();
            $respuestaAbierta->matricula_alumno = auth()->id(); // Suponiendo que estás guardando la matrícula del alumno
            $respuestaAbierta->id_prueba = $pruebaId;
            $respuestaAbierta->id_pregunta = $preguntaId;
            // Establecer respuesta_texto como null si no se proporciona una respuesta abierta
            $respuestaAbierta->respuesta_texto = $respuestaTexto ?: null;
            $respuestaAbierta->save();
        }
    }

    // Redirigir al alumno
    return redirect()->route('alumno');
}





}
