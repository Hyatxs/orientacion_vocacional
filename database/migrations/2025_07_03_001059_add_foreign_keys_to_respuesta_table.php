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
        Schema::table('respuesta', function (Blueprint $table) {
            $table->foreign(['id_prueba', 'id_pregunta'], 'respuesta_ibfk_1')->references(['id_prueba', 'id_pregunta'])->on('pregunta')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('respuesta', function (Blueprint $table) {
            $table->dropForeign('respuesta_ibfk_1');
        });
    }
};
