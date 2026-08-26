<?php

namespace App\Imports;

use App\Models\Usuario;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class TutoresImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Ignorar filas completamente vacías
        if (empty(trim($row['nombre'] ?? '')) && empty(trim($row['unidad_academica'] ?? '')) && empty(trim($row['bloque'] ?? ''))) {
            return null;
        }

        return Usuario::updateOrCreate(
            [
                'nombre' => $row['nombre'],
                'rango' => 4, // Tutor
            ],
            [
                'unidad_academica' => $row['unidad_academica'],
                'bloque' => $row['bloque'],
            ]
        );
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|max:50',
            'unidad_academica' => 'required|max:50',
            'bloque' => 'required|max:10',
        ];
    }

    public function prepareForValidation(array $row)
    {
        // Ignorar filas completamente vacías
        if (empty(trim($row['nombre'] ?? '')) && empty(trim($row['unidad_academica'] ?? '')) && empty(trim($row['bloque'] ?? ''))) {
            return [];
        }

        return $row;
    }

    public function customValidationMessages()
    {
        return [
            'nombre.required' => 'El nombre del tutor es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de 50 caracteres.',
            'unidad_academica.required' => 'La unidad académica es obligatoria.',
            'unidad_academica.max' => 'La unidad académica no puede tener más de 50 caracteres.',
            'bloque.required' => 'El bloque es obligatorio.',
            'bloque.max' => 'El bloque no puede tener más de 10 caracteres.',
        ];
    }
}
