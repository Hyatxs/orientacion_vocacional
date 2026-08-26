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
        Schema::table('respuesta_alumno', function (Blueprint $table) {
            $table->foreign(['matricula_alumno'], 'respuesta_alumno_ibfk_1')->references(['matricula'])->on('usuario')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['id_prueba', 'id_pregunta'], 'respuesta_alumno_ibfk_2')->references(['id_prueba', 'id_pregunta'])->on('pregunta')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['id_pregunta_adicional'], 'respuesta_alumno_ibfk_3')->references(['id_pregunta_adicional'])->on('pregunta_adicional')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('respuesta_alumno', function (Blueprint $table) {
            $table->dropForeign('respuesta_alumno_ibfk_1');
            $table->dropForeign('respuesta_alumno_ibfk_2');
            $table->dropForeign('respuesta_alumno_ibfk_3');
        });
    }
};
