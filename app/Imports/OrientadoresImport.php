<?php

namespace App\Imports;

use App\Models\Usuario;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class OrientadoresImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return Usuario::updateOrCreate(
            [
                'nombre' => $row['nombre'],
                'rango' => 3, // Orientador
            ],
            [
                'unidad_academica' => $row['unidad_academica'],
            ]
        );
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|max:50',
            'unidad_academica' => 'required|max:50',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nombre.required' => 'El nombre del orientador es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de 50 caracteres.',
            'unidad_academica.required' => 'La unidad académica es obligatoria.',
            'unidad_academica.max' => 'La unidad académica no puede tener más de 50 caracteres.',
        ];
    }
}
