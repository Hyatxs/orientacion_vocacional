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
        Schema::create('respuesta', function (Blueprint $table) {
            $table->integer('id_prueba');
            $table->integer('id_pregunta');
            $table->integer('id_respuesta', true);
            $table->integer('valor')->nullable();
            $table->string('respuesta_descripcion');

            $table->index(['id_prueba', 'id_pregunta'], 'id_prueba');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuesta');
    }
};
