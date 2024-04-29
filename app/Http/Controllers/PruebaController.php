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
        // Agregar aquí reglas de validación para otros campos si es necesario
    ]);

    // Obtener el ID de la prueba del formulario
    $pruebaId = $request->input('id_prueba');

    // Verificar si se enviaron respuestas
    if ($request->has('respuesta')) {
        // Verificar si todas las preguntas han sido respondidas
        $preguntasRespondidas = count($request->respuesta);
        $preguntasTotales = Preguntum::where('id_prueba', $pruebaId)->count();

        if ($preguntasRespondidas != $preguntasTotales) {
            // No se han respondido todas las preguntas, manejar el caso apropiadamente
            return redirect()->back()->with('error', 'Por favor, responde todas las preguntas antes de enviar.');
        }

        // Procesar las respuestas enviadas
        foreach ($request->respuesta as $preguntaId => $respuestaId) {
            // Crear una nueva instancia de RespuestaAlumno y guardarla en la base de datos
            $respuesta = new RespuestaAlumno();
            $respuesta->matricula_alumno = auth()->id(); // Suponiendo que estás guardando la matrícula del alumno
            $respuesta->id_prueba = $pruebaId; // Aquí usamos el $pruebaId obtenido del formulario
            $respuesta->id_pregunta = $preguntaId;
            $respuesta->id_respuesta_contestada = $respuestaId;
            $respuesta->save();
        }
        
        // Obtener las pruebas nuevamente para pasarlas a la vista
        $pruebas = Prueba::all();

        // Redirigir a alumno
        return redirect()->route('alumno');
    } else {
        // No se enviaron respuestas, manejar el caso apropiadamente (puedes redirigir a otra página o mostrar un mensaje de error)
        return redirect()->back()->with('error', 'No se recibieron respuestas.');
    }
}





}
