<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RespuestaAdicionalTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('respuesta_adicional')->delete();
        
        \DB::table('respuesta_adicional')->insert(array (
            0 => 
            array (
                'id_respuesta_adicional' => 1,
                'id_pregunta_adicional' => 1,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
                'respuesta_descripcion' => 'Yo solicité el apoyo',
            ),
            1 => 
            array (
                'id_respuesta_adicional' => 2,
                'id_pregunta_adicional' => 1,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
                'respuesta_descripcion' => 'Mi tutor/a me canalizó.',
            ),
            2 => 
            array (
                'id_respuesta_adicional' => 3,
                'id_pregunta_adicional' => 1,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
                'respuesta_descripcion' => 'Mi orientador/a me contacto directamente.',
            ),
            3 => 
            array (
                'id_respuesta_adicional' => 4,
                'id_pregunta_adicional' => 1,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
            'respuesta_descripcion' => 'Mi Orientador(a) es mi profesor(a).',
            ),
            4 => 
            array (
                'id_respuesta_adicional' => 5,
                'id_pregunta_adicional' => 1,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
                'respuesta_descripcion' => 'Mis padres o tutores legales solicitarón el apoyo',
            ),
            5 => 
            array (
                'id_respuesta_adicional' => 6,
                'id_pregunta_adicional' => 2,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
                'respuesta_descripcion' => 'Presencial',
            ),
            6 => 
            array (
                'id_respuesta_adicional' => 7,
                'id_pregunta_adicional' => 2,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
                'respuesta_descripcion' => 'Microsoft Teams / Zoom / Google Meets',
            ),
            7 => 
            array (
                'id_respuesta_adicional' => 8,
                'id_pregunta_adicional' => 2,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
                'respuesta_descripcion' => 'Teléfono',
            ),
            8 => 
            array (
                'id_respuesta_adicional' => 9,
                'id_pregunta_adicional' => 2,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
                'respuesta_descripcion' => 'Videollamada',
            ),
            9 => 
            array (
                'id_respuesta_adicional' => 10,
                'id_pregunta_adicional' => 2,
                'id_prueba' => 2,
                'respuesta_valor' => 0,
                'respuesta_descripcion' => 'Otro',
            ),
            10 => 
            array (
                'id_respuesta_adicional' => 11,
                'id_pregunta_adicional' => 3,
                'id_prueba' => 2,
                'respuesta_valor' => 1,
                'respuesta_descripcion' => 'Muy malo',
            ),
            11 => 
            array (
                'id_respuesta_adicional' => 12,
                'id_pregunta_adicional' => 3,
                'id_prueba' => 2,
                'respuesta_valor' => 2,
                'respuesta_descripcion' => 'Malo',
            ),
            12 => 
            array (
                'id_respuesta_adicional' => 13,
                'id_pregunta_adicional' => 3,
                'id_prueba' => 2,
                'respuesta_valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            13 => 
            array (
                'id_respuesta_adicional' => 14,
                'id_pregunta_adicional' => 3,
                'id_prueba' => 2,
                'respuesta_valor' => 4,
                'respuesta_descripcion' => 'Bueno',
            ),
            14 => 
            array (
                'id_respuesta_adicional' => 15,
                'id_pregunta_adicional' => 3,
                'id_prueba' => 2,
                'respuesta_valor' => 5,
                'respuesta_descripcion' => 'Muy bueno',
            ),
            15 => 
            array (
                'id_respuesta_adicional' => 16,
                'id_pregunta_adicional' => 4,
                'id_prueba' => 2,
                'respuesta_valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            16 => 
            array (
                'id_respuesta_adicional' => 17,
                'id_pregunta_adicional' => 4,
                'id_prueba' => 2,
                'respuesta_valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            17 => 
            array (
                'id_respuesta_adicional' => 18,
                'id_pregunta_adicional' => 4,
                'id_prueba' => 2,
                'respuesta_valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            18 => 
            array (
                'id_respuesta_adicional' => 19,
                'id_pregunta_adicional' => 4,
                'id_prueba' => 2,
                'respuesta_valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            19 => 
            array (
                'id_respuesta_adicional' => 20,
                'id_pregunta_adicional' => 4,
                'id_prueba' => 2,
                'respuesta_valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            20 => 
            array (
                'id_respuesta_adicional' => 21,
                'id_pregunta_adicional' => 5,
                'id_prueba' => 2,
                'respuesta_valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            21 => 
            array (
                'id_respuesta_adicional' => 22,
                'id_pregunta_adicional' => 5,
                'id_prueba' => 2,
                'respuesta_valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            22 => 
            array (
                'id_respuesta_adicional' => 23,
                'id_pregunta_adicional' => 5,
                'id_prueba' => 2,
                'respuesta_valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            23 => 
            array (
                'id_respuesta_adicional' => 24,
                'id_pregunta_adicional' => 5,
                'id_prueba' => 2,
                'respuesta_valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            24 => 
            array (
                'id_respuesta_adicional' => 25,
                'id_pregunta_adicional' => 5,
                'id_prueba' => 2,
                'respuesta_valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
        ));
        
        
    }
}