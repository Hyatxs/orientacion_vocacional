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
        Schema::table('respuesta_adicional', function (Blueprint $table) {
            $table->foreign(['id_pregunta_adicional'], 'respuesta_adicional_ibfk_1')->references(['id_pregunta_adicional'])->on('pregunta_adicional')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('respuesta_adicional', function (Blueprint $table) {
            $table->dropForeign('respuesta_adicional_ibfk_1');
        });
    }
};
