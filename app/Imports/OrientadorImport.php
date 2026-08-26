<?php

namespace App\Imports;

use App\Models\Orientadore;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class OrientadorImport implements ToCollection, WithHeadingRow
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            Orientadore::create([
                'nombre' => $row['nombre'],
                'unidad_academica' => $row['unidad_academica']
            ]);
        }
    }
}
