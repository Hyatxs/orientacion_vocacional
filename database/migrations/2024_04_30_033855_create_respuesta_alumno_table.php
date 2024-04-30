<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('respuesta_alumno', function (Blueprint $table) {
            $table->integer('matricula_alumno')->index('matricula_alumno');
            $table->integer('id_prueba');
            $table->integer('id_pregunta');
            $table->integer('opcion_id')->nullable();
            $table->text('respuesta_texto')->nullable();
            $table->integer('id', true);

            $table->index(['id_prueba', 'id_pregunta'], 'id_prueba');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuesta_alumno');
    }
};
