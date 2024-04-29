<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CargoTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('cargo')->delete();
        
        \DB::table('cargo')->insert(array (
            0 => 
            array (
                'id' => 1,
                'descripcion' => 'admin',
            ),
            1 => 
            array (
                'id' => 2,
                'descripcion' => 'alumno',
            ),
        ));
        
        
    }
}