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
                'respuesta_descripcion' => '1 año/2do semestre',
            ),
            1 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 1,
                'id_respuesta' => 2,
                'valor' => 0,
                'respuesta_descripcion' => '2 año/4do semestre',
            ),
            2 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 1,
                'id_respuesta' => 3,
                'valor' => 0,
                'respuesta_descripcion' => '3 año/6do semestre',
            ),
            3 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 2,
                'id_respuesta' => 4,
                'valor' => 0,
                'respuesta_descripcion' => 'Muy malo',
            ),
            4 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 2,
                'id_respuesta' => 5,
                'valor' => 0,
                'respuesta_descripcion' => 'Malo',
            ),
            5 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 2,
                'id_respuesta' => 6,
                'valor' => 0,
                'respuesta_descripcion' => 'Regular',
            ),
            6 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 2,
                'id_respuesta' => 7,
                'valor' => 0,
                'respuesta_descripcion' => 'Bueno',
            ),
            7 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 2,
                'id_respuesta' => 8,
                'valor' => 0,
                'respuesta_descripcion' => 'Excelente',
            ),
            8 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 3,
                'id_respuesta' => 9,
                'valor' => 0,
                'respuesta_descripcion' => 'Más de 3',
            ),
            9 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 3,
                'id_respuesta' => 10,
                'valor' => 0,
                'respuesta_descripcion' => 'Tres',
            ),
            10 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 3,
                'id_respuesta' => 11,
                'valor' => 0,
                'respuesta_descripcion' => 'Dos',
            ),
            11 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 3,
                'id_respuesta' => 12,
                'valor' => 0,
                'respuesta_descripcion' => 'Una',
            ),
            12 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 3,
                'id_respuesta' => 13,
                'valor' => 0,
                'respuesta_descripcion' => 'Ninguna',
            ),
            13 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 4,
                'id_respuesta' => 14,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            14 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 4,
                'id_respuesta' => 15,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            15 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 4,
                'id_respuesta' => 16,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            16 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 4,
                'id_respuesta' => 17,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            17 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 4,
                'id_respuesta' => 18,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            18 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 5,
                'id_respuesta' => 19,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            19 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 5,
                'id_respuesta' => 20,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            20 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 5,
                'id_respuesta' => 21,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            21 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 5,
                'id_respuesta' => 22,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            22 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 5,
                'id_respuesta' => 23,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            23 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 6,
                'id_respuesta' => 24,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            24 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 6,
                'id_respuesta' => 25,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            25 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 6,
                'id_respuesta' => 26,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            26 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 6,
                'id_respuesta' => 27,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            27 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 6,
                'id_respuesta' => 28,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            28 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 7,
                'id_respuesta' => 29,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            29 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 7,
                'id_respuesta' => 30,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            30 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 7,
                'id_respuesta' => 31,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            31 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 7,
                'id_respuesta' => 32,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            32 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 7,
                'id_respuesta' => 33,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            33 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 8,
                'id_respuesta' => 34,
                'valor' => 1,
                'respuesta_descripcion' => 'Muy malo',
            ),
            34 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 8,
                'id_respuesta' => 35,
                'valor' => 2,
                'respuesta_descripcion' => 'Malo',
            ),
            35 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 8,
                'id_respuesta' => 36,
                'valor' => 3,
                'respuesta_descripcion' => 'Regular',
            ),
            36 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 8,
                'id_respuesta' => 37,
                'valor' => 4,
                'respuesta_descripcion' => 'Bueno',
            ),
            37 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 8,
                'id_respuesta' => 38,
                'valor' => 5,
                'respuesta_descripcion' => 'Excelente',
            ),
            38 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 9,
                'id_respuesta' => 39,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            39 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 9,
                'id_respuesta' => 40,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            40 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 9,
                'id_respuesta' => 41,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            41 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 9,
                'id_respuesta' => 42,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            42 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 9,
                'id_respuesta' => 43,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            43 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 10,
                'id_respuesta' => 44,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            44 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 10,
                'id_respuesta' => 45,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            45 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 10,
                'id_respuesta' => 46,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            46 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 10,
                'id_respuesta' => 47,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            47 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 10,
                'id_respuesta' => 48,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            48 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 11,
                'id_respuesta' => 49,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            49 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 11,
                'id_respuesta' => 50,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            50 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 11,
                'id_respuesta' => 51,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            51 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 11,
                'id_respuesta' => 52,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            52 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 11,
                'id_respuesta' => 53,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            53 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 12,
                'id_respuesta' => 54,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            54 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 12,
                'id_respuesta' => 55,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            55 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 12,
                'id_respuesta' => 56,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            56 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 12,
                'id_respuesta' => 57,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            57 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 12,
                'id_respuesta' => 58,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            58 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 13,
                'id_respuesta' => 59,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            59 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 13,
                'id_respuesta' => 60,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            60 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 13,
                'id_respuesta' => 61,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            61 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 13,
                'id_respuesta' => 62,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            62 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 13,
                'id_respuesta' => 63,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            63 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 14,
                'id_respuesta' => 64,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            64 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 14,
                'id_respuesta' => 65,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            65 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 14,
                'id_respuesta' => 66,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            66 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 14,
                'id_respuesta' => 67,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            67 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 14,
                'id_respuesta' => 68,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            68 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 15,
                'id_respuesta' => 69,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            69 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 15,
                'id_respuesta' => 70,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            70 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 15,
                'id_respuesta' => 71,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            71 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 15,
                'id_respuesta' => 72,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            72 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 15,
                'id_respuesta' => 73,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            73 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 16,
                'id_respuesta' => 74,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            74 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 16,
                'id_respuesta' => 75,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            75 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 16,
                'id_respuesta' => 76,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            76 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 16,
                'id_respuesta' => 77,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            77 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 16,
                'id_respuesta' => 78,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            78 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 17,
                'id_respuesta' => 79,
                'valor' => 1,
                'respuesta_descripcion' => 'No me ha ayudado a mejorar mis calificaciones',
            ),
            79 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 17,
                'id_respuesta' => 80,
                'valor' => 2,
                'respuesta_descripcion' => 'El tutor no asiste regularmente.',
            ),
            80 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 17,
                'id_respuesta' => 81,
                'valor' => 3,
                'respuesta_descripcion' => 'Es aburrida.',
            ),
            81 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 17,
                'id_respuesta' => 82,
                'valor' => 4,
                'respuesta_descripcion' => 'La clase me parece interesante.',
            ),
            82 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 17,
                'id_respuesta' => 83,
                'valor' => 5,
                'respuesta_descripcion' => 'La clase me parece interesante y me da herramientas para mejorar mi rendimiento académico.',
            ),
            83 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 18,
                'id_respuesta' => 84,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            84 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 18,
                'id_respuesta' => 85,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            85 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 18,
                'id_respuesta' => 86,
                'valor' => 3,
                'respuesta_descripcion' => 'Ni de acuerdo ni en desacuerdo',
            ),
            86 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 18,
                'id_respuesta' => 87,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            87 => 
            array (
                'id_prueba' => 1,
                'id_pregunta' => 18,
                'id_respuesta' => 88,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            88 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 2,
                'id_respuesta' => 89,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            89 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 2,
                'id_respuesta' => 90,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            90 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 2,
                'id_respuesta' => 91,
                'valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            91 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 2,
                'id_respuesta' => 92,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            92 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 2,
                'id_respuesta' => 93,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            93 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 3,
                'id_respuesta' => 94,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            94 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 3,
                'id_respuesta' => 95,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            95 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 3,
                'id_respuesta' => 96,
                'valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            96 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 3,
                'id_respuesta' => 97,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            97 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 3,
                'id_respuesta' => 98,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            98 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 4,
                'id_respuesta' => 99,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            99 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 4,
                'id_respuesta' => 100,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            100 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 4,
                'id_respuesta' => 101,
                'valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            101 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 4,
                'id_respuesta' => 102,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            102 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 4,
                'id_respuesta' => 103,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            103 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 5,
                'id_respuesta' => 104,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            104 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 5,
                'id_respuesta' => 105,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            105 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 5,
                'id_respuesta' => 106,
                'valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            106 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 5,
                'id_respuesta' => 107,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            107 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 5,
                'id_respuesta' => 108,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            108 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 6,
                'id_respuesta' => 109,
                'valor' => 0,
                'respuesta_descripcion' => 'Si',
            ),
            109 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 6,
                'id_respuesta' => 110,
                'valor' => 0,
                'respuesta_descripcion' => 'No',
            ),
            110 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 7,
                'id_respuesta' => 111,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            111 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 7,
                'id_respuesta' => 112,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            112 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 7,
                'id_respuesta' => 113,
                'valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            113 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 7,
                'id_respuesta' => 114,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            114 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 7,
                'id_respuesta' => 115,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            115 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 8,
                'id_respuesta' => 116,
                'valor' => 0,
                'respuesta_descripcion' => 'Mis amigos',
            ),
            116 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 8,
                'id_respuesta' => 117,
                'valor' => 0,
                'respuesta_descripcion' => 'Mi familia',
            ),
            117 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 8,
                'id_respuesta' => 118,
                'valor' => 0,
                'respuesta_descripcion' => 'Mi tutor/a',
            ),
            118 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 8,
                'id_respuesta' => 119,
                'valor' => 0,
                'respuesta_descripcion' => 'Mi orientador/a educativo/a',
            ),
            119 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 8,
                'id_respuesta' => 120,
                'valor' => 0,
                'respuesta_descripcion' => 'Otro',
            ),
            120 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 9,
                'id_respuesta' => 121,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            121 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 9,
                'id_respuesta' => 122,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            122 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 9,
                'id_respuesta' => 123,
                'valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            123 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 9,
                'id_respuesta' => 124,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            124 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 9,
                'id_respuesta' => 125,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
            125 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 10,
                'id_respuesta' => 126,
                'valor' => 1,
                'respuesta_descripcion' => 'Totalmente en desacuerdo',
            ),
            126 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 10,
                'id_respuesta' => 127,
                'valor' => 2,
                'respuesta_descripcion' => 'Un poco en desacuerdo',
            ),
            127 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 10,
                'id_respuesta' => 128,
                'valor' => 3,
                'respuesta_descripcion' => 'Neutro',
            ),
            128 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 10,
                'id_respuesta' => 129,
                'valor' => 4,
                'respuesta_descripcion' => 'Un poco de acuerdo',
            ),
            129 => 
            array (
                'id_prueba' => 2,
                'id_pregunta' => 10,
                'id_respuesta' => 130,
                'valor' => 5,
                'respuesta_descripcion' => 'Totalmente de acuerdo',
            ),
        ));
        
        
    }
}