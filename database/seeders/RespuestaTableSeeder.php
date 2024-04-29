<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RespuestaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('respuesta')->delete();
        
        \DB::table('respuesta')->insert(array (
            0 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 1,
                'id_respuesta' => 1,
                'valor' => 0,
                'respuesta_descripcion' => 'Si',
            ),
            1 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 1,
                'id_respuesta' => 2,
                'valor' => 0,
                'respuesta_descripcion' => 'No',
            ),
            2 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 2,
                'id_respuesta' => 1,
                'valor' => 0,
                'respuesta_descripcion' => 'Si me gusta',
            ),
            3 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 2,
                'id_respuesta' => 2,
                'valor' => 0,
                'respuesta_descripcion' => 'No me gusta',
            ),
            4 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 1,
                'id_respuesta' => 1,
                'valor' => 1,
                'respuesta_descripcion' => 'Si, me da mucho miedo',
            ),
            5 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 1,
                'id_respuesta' => 2,
                'valor' => 2,
                'respuesta_descripcion' => 'No, no me da miedo',
            ),
            6 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 2,
                'id_respuesta' => 1,
                'valor' => 1,
                'respuesta_descripcion' => 'Si, no quiero mojarme',
            ),
            7 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 2,
                'id_respuesta' => 2,
                'valor' => 2,
                'respuesta_descripcion' => 'No, soy valiente',
            ),
            8 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 3,
                'id_respuesta' => 1,
                'valor' => 1,
                'respuesta_descripcion' => 'Si, me duelen las pompis',
            ),
            9 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 3,
                'id_respuesta' => 2,
                'valor' => 2,
                'respuesta_descripcion' => 'No, soy rapido y furioso',
            ),
        ));
        
        
    }
}