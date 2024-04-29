<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PreguntaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('pregunta')->delete();
        
        \DB::table('pregunta')->insert(array (
            0 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 1,
                'pregunta_descripcion' => '¿Sabes programar?',
            ),
            1 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 2,
                'pregunta_descripcion' => '¿Te gusta programar?',
            ),
            2 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 1,
                'pregunta_descripcion' => 'Te da miedo correr?',
            ),
            3 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 2,
                'pregunta_descripcion' => 'Te da miedo nadar?',
            ),
            4 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 3,
                'pregunta_descripcion' => 'Te da miedo andar en bicicleta?',
            ),
        ));
        
        
    }
}