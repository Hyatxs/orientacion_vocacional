<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MigrationsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('migrations')->delete();
        
        \DB::table('migrations')->insert(array (
            0 => 
            array (
                'id' => 1,
                'migration' => '2019_12_14_000001_create_personal_access_tokens_table',
                'batch' => 1,
            ),
            1 => 
            array (
                'id' => 2,
                'migration' => '2024_05_15_234444_create_cargo_table',
                'batch' => 1,
            ),
            2 => 
            array (
                'id' => 3,
                'migration' => '2024_05_15_234444_create_contesto_table',
                'batch' => 1,
            ),
            3 => 
            array (
                'id' => 4,
                'migration' => '2024_05_15_234444_create_interpretacion_table',
                'batch' => 1,
            ),
            4 => 
            array (
                'id' => 5,
                'migration' => '2024_05_15_234444_create_orientadores_table',
                'batch' => 1,
            ),
            5 => 
            array (
                'id' => 6,
                'migration' => '2024_05_15_234444_create_pregunta_adicional_table',
                'batch' => 2,
            ),
            6 => 
            array (
                'id' => 7,
                'migration' => '2024_05_15_234444_create_pregunta_table',
                'batch' => 2,
            ),
            7 => 
            array (
                'id' => 8,
                'migration' => '2024_05_15_234444_create_prueba_table',
                'batch' => 2,
            ),
            8 => 
            array (
                'id' => 9,
                'migration' => '2024_05_15_234444_create_respuesta_adicional_table',
                'batch' => 2,
            ),
            9 => 
            array (
                'id' => 10,
                'migration' => '2024_05_15_234444_create_respuesta_alumno_table',
                'batch' => 2,
            ),
            10 => 
            array (
                'id' => 11,
                'migration' => '2024_05_15_234444_create_respuesta_table',
                'batch' => 2,
            ),
            11 => 
            array (
                'id' => 12,
                'migration' => '2024_05_15_234444_create_usuario_table',
                'batch' => 2,
            ),
            12 => 
            array (
                'id' => 13,
                'migration' => '2024_05_15_234447_add_foreign_keys_to_contesto_table',
                'batch' => 2,
            ),
            13 => 
            array (
                'id' => 14,
                'migration' => '2024_05_15_234447_add_foreign_keys_to_interpretacion_table',
                'batch' => 2,
            ),
            14 => 
            array (
                'id' => 15,
                'migration' => '2024_05_15_234447_add_foreign_keys_to_pregunta_adicional_table',
                'batch' => 2,
            ),
            15 => 
            array (
                'id' => 16,
                'migration' => '2024_05_15_234447_add_foreign_keys_to_pregunta_table',
                'batch' => 2,
            ),
            16 => 
            array (
                'id' => 17,
                'migration' => '2024_05_15_234447_add_foreign_keys_to_respuesta_adicional_table',
                'batch' => 2,
            ),
            17 => 
            array (
                'id' => 18,
                'migration' => '2024_05_15_234447_add_foreign_keys_to_respuesta_alumno_table',
                'batch' => 2,
            ),
            18 => 
            array (
                'id' => 19,
                'migration' => '2024_05_15_234447_add_foreign_keys_to_respuesta_table',
                'batch' => 2,
            ),
            19 => 
            array (
                'id' => 20,
                'migration' => '2024_05_15_234447_add_foreign_keys_to_usuario_table',
                'batch' => 2,
            ),
        ));
        
        
    }
}