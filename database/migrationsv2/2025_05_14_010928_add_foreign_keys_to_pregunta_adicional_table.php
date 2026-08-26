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
        Schema::table('pregunta_adicional', function (Blueprint $table) {
            $table->foreign(['id_area'], 'fk_pregunta_adicional_area')->references(['id'])->on('area')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['id_prueba', 'id_pregunta_condicional'], 'pregunta_adicional_ibfk_1')->references(['id_prueba', 'id_pregunta'])->on('pregunta')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pregunta_adicional', function (Blueprint $table) {
            $table->dropForeign('fk_pregunta_adicional_area');
            $table->dropForeign('pregunta_adicional_ibfk_1');
        });
    }
};
