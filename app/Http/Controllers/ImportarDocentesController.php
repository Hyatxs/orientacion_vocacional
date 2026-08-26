<?php

namespace App\Http\Controllers;

use App\Imports\OrientadoresImport;
use App\Imports\TutoresImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ImportarDocentesController extends Controller
{
    public function index()
    {
        return view('admin.importar_docentes');
    }

    public function subirOrientador()
    {
        return view('admin.importar_docentes');
    }

    public function subirDocentes()
    {
        return view('admin.importar_docentes');
    }

    public function importarOrientadores(Request $request)
    {
        // Validar archivo
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            Excel::import(new OrientadoresImport, $request->file('import_file'));
            return redirect()->route('admin.importarDocentes')->with('success', 'Orientadores importados correctamente.');
        }
        catch (ValidationException $e) {
            $failures = $e->failures();
            $errors = [];

            foreach ($failures as $failure) {
                $errors[] = 'Fila ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }

            // Redirigir con los errores detallados
            return redirect()->route('admin.importarDocentes')->withErrors($errors);
        }
        catch (\Exception $e) {
            // Otros errores genéricos
            return redirect()->route('admin.importarDocentes')->withErrors(['import_file' => 'Error al importar el archivo: ' . $e->getMessage()]);
        }
    }

    public function subirTutor()
    {
        return view('admin.subir_tutor');
    }

    public function importarTutores(Request $request)
    {
        // Validar archivo
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            Excel::import(new TutoresImport, $request->file('import_file'));
            return redirect()->route('admin.importarDocentes')->with('success', 'Tutores importados correctamente.');
        }
        catch (ValidationException $e) {
            $failures = $e->failures();
            $errors = [];

            foreach ($failures as $failure) {
                $errors[] = 'Fila ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }

            // Redirigir con los errores detallados
            return redirect()->route('admin.importarDocentes')->withErrors($errors);
        }
        catch (\Exception $e) {
            // Otros errores genéricos
            return redirect()->route('admin.importarDocentes')->withErrors(['import_file' => 'Error al importar el archivo: ' . $e->getMessage()]);
        }
    }
}
