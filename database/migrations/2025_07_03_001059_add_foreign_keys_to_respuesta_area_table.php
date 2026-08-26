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
        Schema::table('respuesta_area', function (Blueprint $table) {
            $table->foreign(['id_respuesta'], 'respuesta_area_ibfk_1')->references(['id_respuesta'])->on('respuesta')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['id_area'], 'respuesta_area_ibfk_2')->references(['id'])->on('area')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('respuesta_area', function (Blueprint $table) {
            $table->dropForeign('respuesta_area_ibfk_1');
            $table->dropForeign('respuesta_area_ibfk_2');
        });
    }
};
