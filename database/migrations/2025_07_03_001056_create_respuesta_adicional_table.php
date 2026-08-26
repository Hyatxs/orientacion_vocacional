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
        Schema::create('respuesta_adicional', function (Blueprint $table) {
            $table->integer('id_respuesta_adicional', true);
            $table->integer('id_pregunta_adicional')->index('id_pregunta_adicional');
            $table->integer('id_prueba');
            $table->integer('respuesta_valor');
            $table->string('respuesta_descripcion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuesta_adicional');
    }
};
