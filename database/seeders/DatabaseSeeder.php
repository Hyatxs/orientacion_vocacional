<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call(CargoTableSeeder::class);
        $this->call(UsuarioTableSeeder::class);
        $this->call(PruebaTableSeeder::class);
        $this->call(PreguntaTableSeeder::class);
        $this->call(RespuestaTableSeeder::class);
        $this->call(ContestoTableSeeder::class);
        $this->call(InterpretacionTableSeeder::class);
        $this->call(MigrationsTableSeeder::class);
        $this->call(OrientadoresTableSeeder::class);
        $this->call(PersonalAccessTokensTableSeeder::class);
        $this->call(PreguntaAdicionalTableSeeder::class);
        $this->call(RespuestaAdicionalTableSeeder::class);
        $this->call(RespuestaAlumnoTableSeeder::class);
    }
}
