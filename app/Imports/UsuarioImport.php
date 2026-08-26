<?php

namespace App\Imports;

use App\Models\Usuario;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsuarioImport implements ToCollection, WithHeadingRow
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $usuario = Usuario::where('matricula', $row['matricula'])->first();
            if ($usuario) {
                $usuario->update([
                    'correo' => $row['email_inst'],
                    'nombre' => $row['nombre'],
                    'rango' => 2,
                    'bloque' => $row['bloque'],
                    'unidad_academica' => $row['preparatoria'],
                    'seccion' => $row['seccion']
                ]);
            } else {
                Usuario::create([
                    'matricula' => $row['matricula'],
                    'correo' => $row['email_inst'],
                    'nombre' => $row['nombre'],
                    'rango' => 2,
                    'bloque' => $row['bloque'],
                    'unidad_academica' => $row['preparatoria'],
                    'seccion' => $row['seccion']
                ]);
            }
        }
    }
}
