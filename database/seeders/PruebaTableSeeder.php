<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PruebaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('prueba')->delete();
        
        \DB::table('prueba')->insert(array (
            0 => 
            array (
                'id_prueba' => 1,
                'titulo' => 'hola mundo',
                'descripcion' => 'prueba ejemplo',
            ),
            1 => 
            array (
                'id_prueba' => 2,
                'titulo' => 'encuesta larga',
                'descripcion' => 'Segunda',
            ),
        ));
        
        
    }
}