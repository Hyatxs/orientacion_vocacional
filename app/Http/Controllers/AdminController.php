<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportePruebaExport;
use App\Models\Area;
use App\Models\Interpretacion;
use App\Models\PreguntaAdicional;
use App\Models\Preguntum;
use App\Models\Prueba;
use App\Models\Usuario;
use App\Models\Cargo;
use App\Models\RespuestaAdicional;
use App\Models\RespuestaAlumno;
use App\Models\Respuestum;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class AdminController extends Controller
{
    public function index()
    {
        $totalAlumnos = Usuario::where('rango', 2)->count();
        $totalOrientadores = Usuario::where('rango', 3)->count();
        $totalEncuestas = Prueba::count();
        return view('admin.admin', compact('totalAlumnos', 'totalOrientadores', 'totalEncuestas'));
    }
    public function exportarPrueba($id_prueba)
    {
        $prueba = Prueba::findOrFail($id_prueba);
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $nombreArchivo = "REPORTE - {$prueba->titulo} - {$timestamp}.xlsx";

        return Excel::download(new ReportePruebaExport($id_prueba), $nombreArchivo);
    }
    public function crearNuevaPrueba()
    {
        return view('admin.evaluaciones.crearprueba');
    }
    public function preview(Request $request)
    {
        // Validación básica (sin guardar en BD)
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            //preguntas
            'preguntas' => 'required|array',
            'preguntas.*.tipo' => 'required|in:cerrada,abierta,condicional_una_opcion',  // Asegura que el tipo sea válido
            'preguntas.*.texto' => 'required|string|max:255',
            'preguntas.*.area_id_temporal' => 'nullable|integer',
            // Respuestas para preguntas cerradas o condicionales
            'preguntas.*.respuestas' => 'nullable|array',  // Solo válido si la pregunta es cerrada
            'preguntas.*.respuestas.*.texto' => 'nullable|string|max:255',  // Respuestas solo si existe
            'preguntas.*.respuestas.*.valor' => 'nullable|integer|min:0',
            // Preguntas adicionales (solo para condicionales)
            'preguntas.*.adicionales' => 'nullable|array',
            'preguntas.*.adicionales.*.tipo' => 'nullable|in:abierta,cerrada',
            'preguntas.*.adicionales.*.texto' => 'nullable|string|max:255',
            'preguntas.*.adicionales.*.respuesta_relacionada' => 'nullable|string|max:255',
            'preguntas.*.adicionales.*.area_id_temporal' => 'nullable|integer',
            // Respuestas para preguntas adicionales cerradas
            'preguntas.*.adicionales.*.respuestas' => 'nullable|array',
            'preguntas.*.adicionales.*.respuestas.*.texto' => 'nullable|string|max:255',
            'preguntas.*.adicionales.*.respuestas.*.valor' => 'nullable|integer|min:0',
            // Interpretaciones
            'interpretaciones' => 'nullable|array',
            'interpretaciones.*.texto' => 'nullable|string|max:255',
            'interpretaciones.*.minimo' => 'nullable|integer',
            'interpretaciones.*.maximo' => 'nullable|integer|gt:interpretaciones.*.minimo',
            // Areas
            'areas' => 'nullable|array',
            'areas.*.descripcion' => 'nullable|string'
        ]);

        // Pasa los datos validados a la vista
        return view('admin.evaluaciones.preview', [
            'encuesta' => $validated // Pasa todos los datos a la vista
        ]);
    }
    public function guardarEncuesta(Request $request)
    {
        // Validar los datos
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            //preguntas
            'preguntas' => 'required|array',
            'preguntas.*.tipo' => 'required|in:cerrada,abierta,condicional_una_opcion',
            'preguntas.*.texto' => 'required|string|max:255',
            'preguntas.*.area_id_temporal' => 'nullable|integer',
            // Respuestas para preguntas cerradas o condicionales
            'preguntas.*.respuestas' => 'nullable|array',
            'preguntas.*.respuestas.*.texto' => 'nullable|string|max:255',
            'preguntas.*.respuestas.*.valor' => 'nullable|integer|min:0',
            // Preguntas adicionales (solo para condicionales)
            'preguntas.*.adicionales' => 'nullable|array',
            'preguntas.*.adicionales.*.tipo' => 'nullable|in:abierta,cerrada',
            'preguntas.*.adicionales.*.texto' => 'nullable|string|max:255',
            'preguntas.*.adicionales.*.respuesta_relacionada' => 'nullable|string|max:255',
            'preguntas.*.adicionales.*.area_id_temporal' => 'nullable|integer',
            // Respuestas para preguntas adicionales cerradas
            'preguntas.*.adicionales.*.respuestas' => 'nullable|array',
            'preguntas.*.adicionales.*.respuestas.*.texto' => 'nullable|string|max:255',
            'preguntas.*.adicionales.*.respuestas.*.valor' => 'nullable|integer|min:0',
            // Interpretaciones
            'interpretaciones' => 'nullable|array',
            'interpretaciones.*.texto' => 'nullable|string|max:255',
            'interpretaciones.*.minimo' => 'nullable|integer',
            'interpretaciones.*.maximo' => 'nullable|integer|gt:interpretaciones.*.minimo',
            // Areas
            'areas' => 'nullable|array',
            'areas.*.descripcion' => 'nullable|string'
        ]);

        //guardar prueba
        $Prueba = Prueba::create([
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'] ?? null,
        ]);
        // Guardar áreas y mapear ids temporales a reales
        $areaIdMap = [];
        if (!empty($validated['areas'])) {
            foreach ($validated['areas'] as $tempId => $areaData) {
                if ($areaData['descripcion'] !== '') {
                    continue;
                }
                $area = Area::create([
                    'descripcion' => $areaData['descripcion'] ?? null,
                ]);
                $areaIdMap[$tempId] = $area->id; // id real de la tabla
            }
        }
        //guardar pregunta
        foreach ($validated['preguntas'] as $index => $preguntaData) {
            $idArea = isset($preguntaData['area_id_temporal']) && isset($areaIdMap[$preguntaData['area_id_temporal']])
                ? $areaIdMap[$preguntaData['area_id_temporal']]
                : null;
            $pregunta = Preguntum::create([
                'id_prueba' => $Prueba->id_prueba,
                'id_pregunta' => $index + 1,
                'pregunta_descripcion' => $preguntaData['texto'],
                'tipo' => $preguntaData['tipo'],
                'id_area' => $idArea,
            ]);
            // Guardar respuestas si es cerrada o condicional
            if (in_array($preguntaData['tipo'], ['cerrada', 'condicional_una_opcion']) && isset($preguntaData['respuestas'])) {
                foreach ($preguntaData['respuestas'] as $respuestaData) {
                    if (!empty($respuestaData['texto'])) {
                        Respuestum::create([
                            'id_prueba' => $Prueba->id_prueba,
                            'id_pregunta' => $pregunta->id_pregunta,
                            'respuesta_descripcion' => $respuestaData['texto'],
                            'valor' => $respuestaData['valor'] ?? 0,
                        ]);
                    }
                }
            }
            // Guardar preguntas adicionales si existen
            if (isset($preguntaData['adicionales'])) {
                foreach ($preguntaData['adicionales'] as $adicionalData) {
                    $idAreaAdicional = isset($adicionalData['area_id_temporal']) && isset($areaIdMap[$adicionalData['area_id_temporal']])
                        ? $areaIdMap[$adicionalData['area_id_temporal']]
                        : null;
                    $preguntaAdicional = PreguntaAdicional::create([
                        'id_prueba' => $Prueba->id_prueba,
                        'id_pregunta_condicional' => $pregunta->id_pregunta,
                        'opcion' => $adicionalData['respuesta_relacionada'],
                        'pregunta_descripcion' => $adicionalData['texto'],
                        'tipo' => $adicionalData['tipo'],
                        'id_area' => $idAreaAdicional,
                    ]);
                    // Si es cerrada, guardar sus respuestas
                    if ($adicionalData['tipo'] === 'cerrada' && isset($adicionalData['respuestas'])) {
                        foreach ($adicionalData['respuestas'] as $respuestaAdicionalData) {
                            RespuestaAdicional::create([
                                'id_prueba' => $Prueba->id_prueba,
                                'id_pregunta_adicional' => $preguntaAdicional->id_pregunta_adicional,
                                'respuesta_descripcion' => $respuestaAdicionalData['texto'],
                                'respuesta_valor' => $respuestaAdicionalData['valor'],
                            ]);
                        }
                    }
                }
            }
        }
        // Guardar interpretaciones solo si hay datos
        if (!empty($validated['interpretaciones'])) {
            foreach ($validated['interpretaciones'] as $interpretacionesData) {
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
        return redirect()->route('admin.evaluaciones')->with('success', 'Prueba guardada exitosamente.');
    }
    public function evaluaciones(Request $request)
    {
        // Obtener los alumnos filtrados con paginación
        $query = Prueba::query();
        // Filtrar por nombre, si se aplica un filtro de búsqueda
        if ($request->has('search') && !empty($request->search)) {
            $query->where('titulo', 'LIKE', '%' . $request->search . '%');
        }
         // Paginación
        $pruebas = $query->paginate(10)->appends(['search' => $request->search]);
        return view('admin.evaluaciones', compact('pruebas'));
    }
    public function editarPrueba($id)
    {
        // Obtener la prueba con sus preguntas
        $prueba = Prueba::findOrFail($id);

        // Obtener todas las respuestas asociadas a la prueba, ordenadas por id_pregunta
        $respuestas = Respuestum::where('id_prueba', $id)
            ->orderBy('id_pregunta', 'asc')
            ->get();

        // Pasar la prueba y las respuestas a la vista
        return view('admin.evaluaciones.editarPrueba', compact('prueba', 'respuestas'));
    }
    public function actualizarInterpretacion(Request $request, $id)
    {
        foreach ($request->rango as $index => $rango) {
            $interpretacion = Interpretacion::findOrFail($request->interpretacion_id[$index]);
            $interpretacion->update([
                'rango' => $rango,
                'resultado' => $request->resultado[$index],
            ]);
        }

        return redirect()->back()->with('success', 'Interpretaciones actualizadas correctamente.');
    }
    public function actualizarRespuesta(Request $request, $id)
    {
        foreach ($request->respuesta_descripcion as $index => $descripcion) {
            $respuesta = Respuestum::findOrFail($request->respuesta_id[$index]);
            $respuesta->update([
                'respuesta_descripcion' => $descripcion,
                'valor' => $request->valor[$index],
            ]);
        }

        return redirect()->back()->with('success', 'Respuestas actualizadas correctamente.');
    }
    public function eliminarPrueba($id)
    {
        $prueba = Prueba::find($id);
        if (!$prueba) {
            return redirect()->route('admin.evaluaciones')->with('error', 'Prueba no encontrada.');
        }

        $prueba->delete();

        return redirect()->route('admin.evaluaciones')->with('succes', 'Prueba eliminada correctamente.');
    }
    public function baseDatos()
    {
        return view('admin.basededatos');
    }
    public function exportarDB()
    {
        // Obtener el nombre de la base de datos
        $databaseName = DB::getDatabaseName();

        // Nombre del archivo SQL
        $fileName = 'backup-' . $databaseName . '-' . date('Y-m-d-H-i-s') . '.sql';

        // Ruta temporal para el archivo SQL
        $filePath = storage_path('app/' . $fileName);

        // Abrir el archivo para escritura
        $file = fopen($filePath, 'w');

        // Obtener todas las tablas de la base de datos
        $tables = DB::select('SHOW TABLES');

        foreach ($tables as $table) {
            $tableName = $table->{'Tables_in_' . $databaseName};

            // Obtener la estructura de la tabla
            $createTable = DB::selectOne('SHOW CREATE TABLE ' . $tableName);
            fwrite($file, $createTable->{'Create Table'} . ";\n\n");

            // Obtener los datos de la tabla
            $rows = DB::table($tableName)->get();

            foreach ($rows as $row) {
                $values = array_map(function ($value) {
                    return "'" . addslashes($value) . "'";
                }, (array) $row);

                $insertQuery = "INSERT INTO $tableName VALUES (" . implode(', ', $values) . ");\n";
                fwrite($file, $insertQuery);
            }

            fwrite($file, "\n");
        }

        // Cerrar el archivo
        fclose($file);

        // Descargar el archivo
        return Response::download($filePath, $fileName)->deleteFileAfterSend(true);
    }
    public function importarDB(Request $request)
    {
        $request->validate([
            'sql_file' => 'required|file|mimes:sql',
        ]);

        $file = $request->file('sql_file');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'El archivo no es válido.');
        }

        // Ruta temporal del archivo SQL
        $filePath = $file->getRealPath();

        // Comando para importar el archivo SQL
        $command = "mysql --user=" . env('DB_USERNAME') .
            " --password=" . env('DB_PASSWORD') .
            " --host=" . env('DB_HOST') .
            " " . env('DB_DATABASE') .
            " < " . $filePath;

        // Ejecutar el comando
        exec($command, $output, $returnVar);

        // Verificar si el comando se ejecutó correctamente
        if ($returnVar !== 0) {
            return redirect()->back()->with('error', 'Error al importar la base de datos. Verifica la configuración del servidor.');
        }

        return redirect()->back()->with('success', 'Base de datos importada correctamente.');
    }
    public function refreshDB()
    {
        try {
            // Vaciar la base de datos y ejecutar migraciones
            Artisan::call('migrate:fresh', [
                '--force' => true, // Forzar en producción
            ]);

            // Cargar los seeders
            Artisan::call('db:seed', [
                '--force' => true, // Forzar en producción
            ]);

            return redirect()->back()->with('success', 'Base de datos vaciada y seeders cargados correctamente.');
        } catch (\Exception $e) {
            // Manejar errores
            return redirect()->back()->with('error', 'Error al vaciar la base de datos: ' . $e->getMessage());
        }
    }
    // Mostrar formulario de registro de alumno
    public function formularioRegistro()
    {
        return view('admin.registrar_alumno');
    }
    // Guardar alumno
    public function guardar(Request $request)
    {
        $rules = [
            'matricula.*' => 'required|unique:usuario,matricula|digits:9',
            'correo.*' => 'required|email|unique:usuario,correo',
            'nombre.*' => 'required|string|max:100',
            'bloque.*' => 'required|string|max:10',
            'unidad_academica.*' => 'required|string|max:100',
            'seccion.*' => 'required|string|max:10',
        ];

        $messages = [
            'matricula.*.required' => 'La matrícula es obligatoria.',
            'matricula.*.unique' => 'La matrícula ya está registrada.',
            'matricula.*.digits' => 'La matrícula debe tener exactamente 9 dígitos.',
            'correo.*.required' => 'El correo es obligatorio.',
            'correo.*.email' => 'El correo debe ser válido.',
            'correo.*.unique' => 'El correo ya está registrado.',
            'nombre.*.required' => 'El nombre es obligatorio.',
            'nombre.*.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.*.max' => 'El nombre no debe exceder los 100 caracteres.',
            'bloque.*.required' => 'El bloque es obligatorio.',
            'unidad_academica.*.required' => 'La unidad académica es obligatoria.',
            'seccion.*.required' => 'La sección es obligatoria.',
        ];

        // Validar los datos correctamente
        $data = $request->all();
        $request->validate($rules, $messages);

        foreach ($data['matricula'] as $index => $matricula) {
            Usuario::create([
                'matricula' => $matricula,
                'correo' => $data['correo'][$index],
                'nombre' => $data['nombre'][$index],
                'bloque' => $data['bloque'][$index],
                'unidad_academica' => $data['unidad_academica'][$index],
                'seccion' => $data['seccion'][$index],
                'rango' => 2,
            ]);
        }

        return redirect()->route('admin.administrarAlumno')->with('success', 'Alumnos registrados exitosamente.');
    }

    // Mostrar alumnos (solo los de rango 2) y permitir filtrado por unidad académica y matrícula
    public function administrar(Request $request)
    {
        // Obtener todas las unidades académicas disponibles
        $unidadesAcademicas = Usuario::distinct()->pluck('unidad_academica');
        // Obtener el valor de la unidad académica seleccionada en el filtro
        $unidadSeleccionada = $request->input('unidad_academica', '');
        $matriculaBuscada = $request->input('matricula', ''); // Obtener el valor de matrícula
        // Crear la consulta base para obtener los alumnos
        $query = Usuario::where('rango', 2); // Solo alumnos
        // Filtrar por unidad académica si está seleccionado
        if ($unidadSeleccionada) {
            $query->where('unidad_academica', $unidadSeleccionada);
        }
        // Filtrar por matrícula si está presente
        if ($matriculaBuscada) {
            $query->where('matricula', 'LIKE', '%' . $matriculaBuscada . '%');
        }
        // Obtener los alumnos filtrados con paginación
        $alumnos = $query->orderBy('id', 'desc')->paginate(15); // Cambiar a paginate(10)
        // Verificar si no se encontraron alumnos
        $noResultados = $alumnos->isEmpty();
        return view('admin.administrar_alumno', compact('alumnos', 'unidadesAcademicas', 'unidadSeleccionada', 'matriculaBuscada', 'noResultados'));
    }
    // Eliminar alumno
    public function eliminar($matricula)
    {
        Usuario::where('matricula', $matricula)->delete();
        return redirect()->route('admin.administrarAlumno')->with('success', 'Alumno eliminado correctamente.');
    }

    public function actualizarAlumno(Request $request, $matricula)
    {
        // Buscar al alumno por la matrícula
        $alumno = Usuario::where('matricula', $matricula)->first();
        if (!$alumno) {
            return redirect()->back()->with('error', 'Alumno no encontrado');
        }
        // Validar los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email',
            'unidad_academica' => 'required|string|max:255',
            'seccion' => 'required|string|max:255',
            'bloque' => 'required|string|max:255',
        ]);
        // Actualizar los datos del alumno
        $alumno->update($request->only('nombre', 'correo', 'unidad_academica', 'seccion', 'bloque'));
        return redirect()->route('admin.administrarAlumno')->with('success', '¡Alumno actualizado con éxito!');
    }
    // Mostrar formulario para registrar orientador
    public function registrarOrientador()
    {
        return view('admin.registrar_orientador');
    }

    // Guardar orientador
    public function guardarOrientador(Request $request)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|array',
            'nombre.*' => 'required|max:50',
            'unidad_academica' => 'required|array',
            'unidad_academica.*' => 'required|max:50',
            'rango' => 'required|in:3,4',
            'bloque' => 'nullable|array',
            'bloque' => 'nullable|required_if:rango,4|max:10',
        ]);
        // Recorremos todos los nombres para guardar cada entrada
        foreach ($validatedData['nombre'] as $index => $nombre) {
            $unidad_academica = $validatedData['unidad_academica'][$index];
            $bloque = $validatedData['bloque'][$index] ?? null;
            $rango = $validatedData['rango'];
            // Verificamos si ya existe el usuario para evitar duplicados
            $existing = Usuario::where('nombre', $nombre)
                ->where('unidad_academica', $unidad_academica)
                ->where('rango', $rango)
                ->when($rango == 4 && !empty($bloque), function ($query) use ($bloque) {
                    $query->where('bloque', $bloque);
                })
                ->first();
            if ($existing) {
                $errorDetails = 'Nombre: ' . $nombre . ', Unidad Académica: ' . $unidad_academica;
                if ($rango == 4) {
                    $errorDetails .= ', Bloque: ' . $bloque;
                }
                return back()->withErrors(['duplicate' => 'El docente ya existe en la base de datos. (' . $errorDetails . ')'])->withInput();
            }
            // Si no existe, lo guardamos
            $usuario = new Usuario();
            $usuario->nombre = $nombre;
            $usuario->unidad_academica = $unidad_academica;
            $usuario->bloque = $bloque;
            $usuario->rango = $rango;
            $usuario->save();
        }
        return redirect()->route('admin.administrarOrientadores')->with('success', 'Docentes registrados correctamente.');
    }

    public function mostrarFormulario($tipo)
    {
        // $tipo puede ser 'orientador' o 'tutor' para personalizar la vista
        $usuarios = Usuario::where('rango', $tipo == 'orientador' ? 3 : 4)->get();
        return view('admin.registrar_usuario', compact('tipo', 'usuarios'));
    }

    // Mostrar lista de orientadores
    public function administrarOrientadores(Request $request)
    {
        // Creamos la consulta base para los usuarios
        $query = Usuario::query();
        // Filtrar por tipo (rango), si se aplica un filtro
        if ($request->has('filtro_rango') && in_array($request->filtro_rango, [3, 4])) {
            // Filtramos solo por orientadores (rango = 3) o tutores (rango = 4)
            $query->where('rango', $request->filtro_rango);
        } else {
            // Si no hay filtro, mostramos todos los orientadores y tutores
            $query->whereIn('rango', [3, 4]);
        }
        // Filtrar por nombre, si se aplica un filtro de búsqueda
        if ($request->has('search') && !empty($request->search)) {
            $query->where('nombre', 'LIKE', '%' . $request->search . '%');
        }
        // Ordenar los registros por ID en orden descendente (más reciente primero)
        $orientadores = $query->orderBy('id', 'desc')->paginate(15);
        // Mantener los parámetros de búsqueda y filtro al cambiar de página
        $orientadores = $orientadores->appends([
            'filtro_rango' => $request->filtro_rango,
            'search' => $request->search
        ]);
        // Retornamos la vista con los orientadores paginados
        return view('admin.administrar_orientador', compact('orientadores'));
    }

    // Eliminar orientador
    public function eliminarOrientador($id)
    {
        $orientador = Usuario::find($id);
        if ($orientador) {
            $orientador->delete();
            return redirect()->route('admin.administrarOrientadores')->with('success', 'Orientador eliminado correctamente');
        }
        return redirect()->route('admin.administrarOrientadores')->with('error', 'Orientador no encontrado');
    }

    public function vistaProgreso()
    {
        return view('admin.progreso_examenes');
    }

    // Método para mostrar el selector de pruebas
    public function seleccionarPrueba()
    {
        $pruebas = Prueba::all();
        return view('admin.seleccionar_prueba', compact('pruebas'));
    }

    // Método para mostrar el progreso de una prueba específica
    public function mostrarProgreso($id)
    {
        $prueba = Prueba::findOrFail($id);
        return view('admin.progreso_examenes', compact('prueba'));
    }

    // Método para obtener los datos (modificado para una prueba específica)
    public function progresoPrueba($id)
    {
        $prueba = Prueba::findOrFail($id);
        $unidades = Usuario::where('rango', 2)
            ->select('unidad_academica')
            ->distinct()
            ->get();
        $data = [];
        foreach ($unidades as $unidad) {
            $totalEsperado = Usuario::where('unidad_academica', $unidad->unidad_academica)
                ->where('rango', 2)
                ->count();
            $contestados = RespuestaAlumno::where('id_prueba', $prueba->id_prueba)
                ->whereHas('usuario', function ($query) use ($unidad) {
                    $query->where('unidad_academica', $unidad->unidad_academica);
                })
                ->distinct('matricula_alumno')
                ->count('matricula_alumno');
            $data[] = [
                'id_prueba' => $prueba->id_prueba,
                'titulo' => $prueba->titulo,
                'unidad_academica' => $unidad->unidad_academica,
                'total_esperado' => $totalEsperado,
                'contestados' => $contestados
            ];
        }
        return response()->json($data);
    }
}
