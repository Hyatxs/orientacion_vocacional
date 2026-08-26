<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsuarioTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('usuario')->delete();
        
        \DB::table('usuario')->insert(array (
            0 => 
            array (
                'matricula' => '201949010',
                'correo' => 'jenyfer@gmail.com',
                'nombre' => 'Jenyfer',
                'rango' => 2,
                'bloque' => 'A',
                'unidad_academica' => 'Prep. Lic.Benito Juarez Garcia',
                'seccion' => '',
            ),
            1 => 
            array (
                'matricula' => 'admin',
                'correo' => 'admin@admin',
                'nombre' => 'admin',
                'rango' => 1,
                'bloque' => 'A',
                'unidad_academica' => 'Prep. Lic.Benito Juarez Garcia',
                'seccion' => '',
            ),
        ));
        
        
    }
}