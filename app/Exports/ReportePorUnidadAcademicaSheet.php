<?php

namespace App\Exports;

use App\Models\Usuario;
use App\Models\Prueba;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class ReportePorUnidadAcademicaSheet implements FromArray, WithTitle
{
    protected $id_prueba;
    protected $titulo_prueba;

    public function __construct($id_prueba)
    {
        $this->id_prueba = $id_prueba;
        $this->titulo_prueba = Prueba::find($id_prueba)->titulo;
    }

    public function array(): array
    {
        $datos = [];
        // Encabezado modificado según lo solicitado
        $datos[] = ['Unidad Académica', $this->titulo_prueba];

        // Obtener alumnos que respondieron la prueba, agrupados por unidad
        $alumnos = Usuario::whereHas('contesto', function($query) {
                $query->where('id_prueba', $this->id_prueba);
            })
            ->with(['contesto' => function($query) {
                $query->where('id_prueba', $this->id_prueba);
            }])
            ->get()
            ->groupBy('unidad_academica');

        // Calcular promedio por unidad (sin formato decimal)
        foreach ($alumnos as $unidad => $grupo) {
            $promedio = $grupo->avg(function($alumno) {
                return $alumno->contesto->first()->evaluacion;
            });

            $datos[] = [
                $unidad,
                (int) round($promedio) // Redondeo sin decimales
            ];
        }

        return $datos;
    }

    public function title(): string
    {
        return 'Por Unidad Académica';
    }
}
