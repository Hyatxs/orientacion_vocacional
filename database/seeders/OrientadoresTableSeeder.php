<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class OrientadoresTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('orientadores')->delete();
        
        \DB::table('orientadores')->insert(array (
            0 => 
            array (
                'id' => 2,
                'nombre' => 'Hernández Cruz Martha Concepción',
                'unidad_academica' => 'Prep. Izucar de Matamoros',
            ),
            1 => 
            array (
                'id' => 3,
                'nombre' => 'Rios Lezama Fernando',
                'unidad_academica' => 'Prep. Izucar de Matamoros',
            ),
            2 => 
            array (
                'id' => 4,
                'nombre' => 'Rivera Quiroz Guadalupe',
                'unidad_academica' => 'Prep. Izucar de Matamoros',
            ),
            3 => 
            array (
                'id' => 5,
                'nombre' => 'Rojas Mariano Roberto',
                'unidad_academica' => 'Preparatoria Chiautla de Tapia',
            ),
            4 => 
            array (
                'id' => 6,
                'nombre' => 'Degante Reyes Monica',
                'unidad_academica' => 'Pre. Lazaro Cardenas',
            ),
            5 => 
            array (
                'id' => 7,
                'nombre' => 'Fuentes Martinez María del Consuelo',
                'unidad_academica' => 'Pre. Lazaro Cardenas',
            ),
            6 => 
            array (
                'id' => 8,
                'nombre' => 'Luna Peralta Ana Laura',
                'unidad_academica' => 'Pre. Lazaro Cardenas',
            ),
            7 => 
            array (
                'id' => 9,
                'nombre' => 'Moreno Mendez Maria Alejandra',
                'unidad_academica' => 'Pre. Lazaro Cardenas',
            ),
            8 => 
            array (
                'id' => 10,
                'nombre' => 'Merino Alcalá Diana Ali',
                'unidad_academica' => 'Prep. Urb. Enrique Cabrera B.',
            ),
            9 => 
            array (
                'id' => 11,
                'nombre' => 'Paredes Cabrera Isabel',
                'unidad_academica' => 'Prep. Urb. Enrique Cabrera B.',
            ),
            10 => 
            array (
                'id' => 12,
                'nombre' => 'Montoya Vázquez Maricruz',
                'unidad_academica' => 'Prep. Urb. Enrique Cabrera B.',
            ),
            11 => 
            array (
                'id' => 13,
                'nombre' => 'González Castillo Massiel',
                'unidad_academica' => 'Prep. Urb. Enrique Cabrera B.',
            ),
            12 => 
            array (
                'id' => 14,
                'nombre' => 'De Martino Gutierrez Gina Jocelyn',
                'unidad_academica' => 'Prep. Urb. Enrique Cabrera B.',
            ),
            13 => 
            array (
                'id' => 15,
                'nombre' => 'González Treviño Olga Ileana',
                'unidad_academica' => 'Prep. Urb. Enrique Cabrera B.',
            ),
            14 => 
            array (
                'id' => 16,
                'nombre' => 'Amador Lezama Itzel',
                'unidad_academica' => 'Prep. 2 de Octubre de 1968',
            ),
            15 => 
            array (
                'id' => 17,
                'nombre' => 'Juárez Pérez Gabriela',
                'unidad_academica' => 'Prep. 2 de Octubre de 1968',
            ),
            16 => 
            array (
                'id' => 18,
                'nombre' => 'Morales Pérez María del Carmen',
                'unidad_academica' => 'Prep. 2 de Octubre de 1968',
            ),
            17 => 
            array (
                'id' => 19,
                'nombre' => 'Peña Guzmán Arturo',
                'unidad_academica' => 'Prep. 2 de Octubre de 1968',
            ),
            18 => 
            array (
                'id' => 20,
                'nombre' => 'Romero Juárez Lucía',
                'unidad_academica' => 'Prep. 2 de Octubre de 1968',
            ),
            19 => 
            array (
                'id' => 21,
                'nombre' => 'Perez Limon Romualdo',
                'unidad_academica' => 'Prep. 2 de Octubre de 1968',
            ),
            20 => 
            array (
                'id' => 22,
                'nombre' => 'Villalva Rojas María Beatriz',
                'unidad_academica' => 'Prep. 2 de Octubre de 1968',
            ),
            21 => 
            array (
                'id' => 23,
                'nombre' => 'Casco Aráoz María de Lourdes',
            'unidad_academica' => 'Prep. Simón Bolivar (Atlixco)',
            ),
            22 => 
            array (
                'id' => 24,
                'nombre' => 'Molina Oropeza Paulina Denisse',
            'unidad_academica' => 'Prep. Simón Bolivar (Atlixco)',
            ),
            23 => 
            array (
                'id' => 25,
                'nombre' => 'Oropeza Largher Margarita',
            'unidad_academica' => 'Prep. Simón Bolivar (Atlixco)',
            ),
            24 => 
            array (
                'id' => 26,
                'nombre' => 'Ortega Merino Mario',
            'unidad_academica' => 'Prep. Simón Bolivar (Atlixco)',
            ),
            25 => 
            array (
                'id' => 27,
                'nombre' => 'Aguilar Rosas Liliana',
                'unidad_academica' => 'Prep. Enrique Cabrera Regional',
            ),
            26 => 
            array (
                'id' => 28,
                'nombre' => 'Castro Rosas Alma Delia',
                'unidad_academica' => 'Prep. Enrique Cabrera Regional',
            ),
            27 => 
            array (
                'id' => 29,
                'nombre' => 'Mellado Chávez Honoria',
                'unidad_academica' => 'Prep. Enrique Cabrera Regional',
            ),
            28 => 
            array (
                'id' => 30,
                'nombre' => 'Navarro Jiménez Martha Olga',
                'unidad_academica' => 'Prep. Enrique Cabrera Regional',
            ),
            29 => 
            array (
                'id' => 31,
                'nombre' => 'Sánchez Reyes Gloria',
                'unidad_academica' => 'Prep. Enrique Cabrera Regional',
            ),
            30 => 
            array (
                'id' => 32,
                'nombre' => 'Martínez Márquez Hilda Luz',
                'unidad_academica' => 'Prep. Venustiano Carranza',
            ),
            31 => 
            array (
                'id' => 33,
                'nombre' => 'Muñoz Herrera Yaneth',
                'unidad_academica' => 'Preparatoria Zacatlán',
            ),
            32 => 
            array (
                'id' => 34,
                'nombre' => 'Vargas Sampayo Jaqueline',
                'unidad_academica' => 'Preparatoria Zacatlán',
            ),
            33 => 
            array (
                'id' => 35,
                'nombre' => 'Hernández Vega Reyna',
                'unidad_academica' => 'Preparatoria Chignahuapan',
            ),
            34 => 
            array (
                'id' => 36,
                'nombre' => 'Cortés Hernández Genoveva',
                'unidad_academica' => 'Preparatoria Chignahuapan',
            ),
            35 => 
            array (
                'id' => 37,
                'nombre' => 'Rodriguez Rosas Karen',
                'unidad_academica' => 'Prep. Tlacotepec de BJ',
            ),
            36 => 
            array (
                'id' => 38,
                'nombre' => 'Azaar Miranda Guadalupe',
                'unidad_academica' => 'Prep. Tlacotepec de BJ',
            ),
            37 => 
            array (
                'id' => 39,
                'nombre' => 'Trujillo Alducin Maria Eugenia Ariana',
                'unidad_academica' => 'Prep. Tehuacán',
            ),
            38 => 
            array (
                'id' => 40,
                'nombre' => 'Arguelles Macias Beatriz',
                'unidad_academica' => 'Prep. Tehuacán',
            ),
            39 => 
            array (
                'id' => 41,
                'nombre' => 'Hernández López Noé',
                'unidad_academica' => 'Prep. Alfonso Calderón Moreno',
            ),
            40 => 
            array (
                'id' => 42,
                'nombre' => 'Islas Pozos Barbara',
                'unidad_academica' => 'Prep. Alfonso Calderón Moreno',
            ),
            41 => 
            array (
                'id' => 43,
                'nombre' => 'Terreros Flores Esperanza',
                'unidad_academica' => 'Prep. Alfonso Calderón Moreno',
            ),
            42 => 
            array (
                'id' => 44,
                'nombre' => 'Aguirre Luna Gerardo',
                'unidad_academica' => 'Prep. Alfonso Calderón Moreno',
            ),
            43 => 
            array (
                'id' => 45,
                'nombre' => 'Velazquez Moguel María Teresa',
                'unidad_academica' => 'Prep. Alfonso Calderón Moreno',
            ),
            44 => 
            array (
                'id' => 46,
                'nombre' => 'Leyva Peralta Arturo',
                'unidad_academica' => 'Prep. Ciudad Serdán',
            ),
            45 => 
            array (
                'id' => 47,
                'nombre' => 'Huerta Aguas Cindy Elisa',
                'unidad_academica' => 'Prep. San Salvador El Seco',
            ),
            46 => 
            array (
                'id' => 48,
                'nombre' => 'Lopez Ortiz Laura',
                'unidad_academica' => 'Preparatoria Acajete',
            ),
            47 => 
            array (
                'id' => 49,
                'nombre' => 'Velazquez Ramos Luisa',
                'unidad_academica' => 'Preparatoria Acatzingo',
            ),
            48 => 
            array (
                'id' => 50,
                'nombre' => 'Cortés Bravo Azucena Amira',
                'unidad_academica' => 'Preparatoria Tepeaca',
            ),
            49 => 
            array (
                'id' => 51,
                'nombre' => 'Romero Juárez Lucía',
                'unidad_academica' => 'Preparatoria Tepeaca',
            ),
            50 => 
            array (
                'id' => 52,
                'nombre' => 'Sanchez Vargas Ariadna',
                'unidad_academica' => 'Preparatoria Tepeaca',
            ),
            51 => 
            array (
                'id' => 53,
                'nombre' => 'Arroyo Aldana Kenya Alina',
                'unidad_academica' => 'Prep. Amozoc',
            ),
            52 => 
            array (
                'id' => 54,
                'nombre' => 'Martínez Bucio Lizbeth',
                'unidad_academica' => 'Bachillerato Tecnológico San José Chiapa',
            ),
            53 => 
            array (
                'id' => 55,
                'nombre' => 'Gallareta Gomez Eva',
                'unidad_academica' => 'Prep. Cuetzalan',
            ),
            54 => 
            array (
                'id' => 56,
                'nombre' => 'Hernández Desión María del Rocío',
                'unidad_academica' => 'Prep. Ixtepec',
            ),
            55 => 
            array (
                'id' => 57,
                'nombre' => 'Rosas Rodriguez Karla',
                'unidad_academica' => 'Prep. Regional Libres',
            ),
            56 => 
            array (
                'id' => 58,
                'nombre' => 'Rojas Juarez Teresita',
                'unidad_academica' => 'Prep. Regional Libres',
            ),
            57 => 
            array (
                'id' => 59,
                'nombre' => 'Rojas Mendez Maria del Rayo',
                'unidad_academica' => 'Prep. Regional Libres',
            ),
            58 => 
            array (
                'id' => 60,
                'nombre' => 'Picazo Sánchez Alberto',
                'unidad_academica' => 'Preparatoria Teziutlán',
            ),
            59 => 
            array (
                'id' => 61,
                'nombre' => 'Alvarez Talteno Nallely',
                'unidad_academica' => 'Preparatoria Tlatlauquitepec',
            ),
            60 => 
            array (
                'id' => 62,
                'nombre' => 'Hernández Desión María del Rocío',
                'unidad_academica' => 'Prep. Ixtepec',
            ),
            61 => 
            array (
                'id' => 63,
                'nombre' => 'Águila Jiménez Elizabeth Patricia',
                'unidad_academica' => 'Prep. Lic.Benito Juarez Garcia',
            ),
            62 => 
            array (
                'id' => 64,
                'nombre' => 'Cano Aldaco Valeria',
                'unidad_academica' => 'Prep. Lic.Benito Juarez Garcia',
            ),
            63 => 
            array (
                'id' => 65,
                'nombre' => 'Domínguez Nieves José Cuauhtémoc',
                'unidad_academica' => 'Prep. Lic.Benito Juarez Garcia',
            ),
            64 => 
            array (
                'id' => 66,
                'nombre' => 'Amador Lezama Itzel',
                'unidad_academica' => 'Prep. Lic.Benito Juarez Garcia',
            ),
            65 => 
            array (
                'id' => 67,
                'nombre' => 'Juárez Harnández Guadalupe',
                'unidad_academica' => 'Prep. Lic.Benito Juarez Garcia',
            ),
            66 => 
            array (
                'id' => 68,
                'nombre' => 'Bautísta Vara Margarita Daniela',
                'unidad_academica' => 'Prep. Emiliano Zapata',
            ),
            67 => 
            array (
                'id' => 69,
                'nombre' => 'Martinez Zamora Belen',
                'unidad_academica' => 'Prep. Emiliano Zapata',
            ),
            68 => 
            array (
                'id' => 70,
                'nombre' => 'Mauleón Bautísta Olga',
                'unidad_academica' => 'Prep. Emiliano Zapata',
            ),
            69 => 
            array (
                'id' => 71,
                'nombre' => 'Tepoz Pavon Julia',
                'unidad_academica' => 'Prep. Emiliano Zapata',
            ),
            70 => 
            array (
                'id' => 72,
                'nombre' => 'Balderas Reyes Haydee Abigail',
                'unidad_academica' => 'Prep. Emiliano Zapata',
            ),
            71 => 
            array (
                'id' => 73,
                'nombre' => 'Aguilar Zarate Guadalupe Aidé ',
                'unidad_academica' => 'Bachillerato Internacional 5 de Mayo',
            ),
            72 => 
            array (
                'id' => 74,
                'nombre' => 'De Los Santos Gómez Anahi',
                'unidad_academica' => 'Bachillerato Internacional 5 de Mayo',
            ),
            73 => 
            array (
                'id' => 75,
                'nombre' => 'Netzahualcóyotl Sánchez María Gabriela',
                'unidad_academica' => 'Bachillerato Internacional 5 de Mayo',
            ),
        ));
        
        
    }
}