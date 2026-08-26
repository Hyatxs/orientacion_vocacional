<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PreguntaAdicionalTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('pregunta_adicional')->delete();
        
        \DB::table('pregunta_adicional')->insert(array (
            0 => 
            array (
                'id_pregunta_adicional' => 1,
                'id_prueba' => 2,
                'id_pregunta_condicional' => 6,
                'opcion' => 'Si',
            'pregunta_descripcion' => '¿Cómo contactaste a tu Orientador(a) Educativo(a)?',
                'tipo' => 'cerrada',
            ),
            1 => 
            array (
                'id_pregunta_adicional' => 2,
                'id_prueba' => 2,
                'id_pregunta_condicional' => 6,
                'opcion' => 'Si',
                'pregunta_descripcion' => '¿Por qué medio se llevó la sesión de orientación?',
                'tipo' => 'cerrada',
            ),
            2 => 
            array (
                'id_pregunta_adicional' => 3,
                'id_prueba' => 2,
                'id_pregunta_condicional' => 6,
                'opcion' => 'Si',
            'pregunta_descripcion' => 'El apoyo que me brindó mi Orientador(a) Educativo(a) fue...',
                'tipo' => 'cerrada',
            ),
            3 => 
            array (
                'id_pregunta_adicional' => 4,
                'id_prueba' => 2,
                'id_pregunta_condicional' => 6,
                'opcion' => 'Si',
            'pregunta_descripcion' => 'El apoyo que me brindó mi Orientador(a) Educativo(a) me resultó útil.',
                'tipo' => 'cerrada',
            ),
            4 => 
            array (
                'id_pregunta_adicional' => 5,
                'id_prueba' => 2,
                'id_pregunta_condicional' => 6,
                'opcion' => 'Si',
            'pregunta_descripcion' => 'En caso de que requerirlo nuevamente, volvería a contactar al/la mismo(a) Orientador(a) educativo(a).',
                'tipo' => 'cerrada',
            ),
        ));
        
        
    }
}