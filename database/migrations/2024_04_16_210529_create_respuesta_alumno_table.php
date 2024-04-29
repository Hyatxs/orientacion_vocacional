<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('respuesta_alumno', function (Blueprint $table) {
            $table->integer('matricula_alumno')->index('matricula_alumno');
            $table->integer('id_prueba');
            $table->integer('id_pregunta');
            $table->integer('id_respuesta_contestada');
            $table->integer('id', true);

            $table->index(['id_prueba', 'id_pregunta'], 'id_prueba');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('respuesta_alumno');
    }
};
