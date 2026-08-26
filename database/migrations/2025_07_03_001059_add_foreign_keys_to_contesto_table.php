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
        Schema::table('contesto', function (Blueprint $table) {
            $table->foreign(['id_alumno'], 'contesto_ibfk_1')->references(['matricula'])->on('usuario')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['id_prueba'], 'contesto_ibfk_2')->references(['id_prueba'])->on('prueba')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['id_interpretacion'], 'contesto_ibfk_3')->references(['id'])->on('interpretacion')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['id_area'], 'contesto_ibfk_4')->references(['id'])->on('area')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contesto', function (Blueprint $table) {
            $table->dropForeign('contesto_ibfk_1');
            $table->dropForeign('contesto_ibfk_2');
            $table->dropForeign('contesto_ibfk_3');
            $table->dropForeign('contesto_ibfk_4');
        });
    }
};
