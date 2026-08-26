<?php

namespace App\Exports;

use App\Models\Contesto;
use App\Models\RespuestaAlumno;
use App\Models\Usuario;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class ReportePorEstudianteSheet implements FromArray, WithTitle
{
    protected $id_prueba;

    public function __construct($id_prueba)
    {
        $this->id_prueba = $id_prueba;
    }

    public function array(): array
    {
        $datos = [];
        $datos[] = ['Matrícula', 'Nombre', 'Bloque', 'Sección', 'Unidad Académica', 'Resultado'];

        $matriculas = RespuestaAlumno::where('id_prueba', $this->id_prueba)
            ->pluck('matricula_alumno')
            ->unique();

        foreach ($matriculas as $matricula) {
            // Obtener contesto directamente con las condiciones correctas
            $contesto = Contesto::where('id_alumno', $matricula)
                ->where('id_prueba', $this->id_prueba)
                ->with('interpretacion')
                ->first();

            $alumno = Usuario::find($matricula);
            $interpretacion = $contesto->interpretacion->resultado ?? 'Sin resultado';

            $datos[] = [
                $matricula,
                $alumno->nombre,
                $alumno->bloque,
                $alumno->seccion,
                $alumno->unidad_academica,
                $interpretacion
            ];
        }

        return $datos;
    }

    public function title(): string
    {
        return 'Por Estudiante';
    }
}
