<?php

namespace App\Http\Controllers;

use App\Imports\UsuarioImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class SubirAlumnoController extends Controller
{
    // Mostrar la vista para subir alumnos
    public function index()
    {
        return view('admin.subir_alumno');
    }

    // Método que procesa la importación del archivo Excel
    public function importarExcel(Request $request)
    {
        // Validar archivo
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,xls,csv|max:500000' // 10 MB máximo
        ]);

        try {
            // Importar datos usando Laravel Excel
            Excel::import(new UsuarioImport, $request->file('import_file'));

            // Redireccionar con mensaje de éxito
            return redirect()->route('admin.subirAlumno')->with('success', 'Alumnos importados correctamente.');
        }
        catch (ValidationException $e) {
            $failures = $e->failures();
            $errors = [];

            foreach ($failures as $failure) {
                $errors[] = 'Fila ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }

            // Redirigir con los errores detallados
            return redirect()->route('admin.subirAlumno')->withErrors($errors);
        }
        catch (\Exception $e) {
            // Otros errores genéricos
            return redirect()->route('admin.subirAlumno')->withErrors(['import_file' => 'Error al importar el archivo: ' . $e->getMessage()]);
        }
    }
}
