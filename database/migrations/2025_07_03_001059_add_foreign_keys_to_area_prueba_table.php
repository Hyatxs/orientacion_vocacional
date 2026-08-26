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
        Schema::table('area_prueba', function (Blueprint $table) {
            $table->foreign(['id_area'], 'area_prueba_ibfk_1')->references(['id'])->on('area')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['id_prueba'], 'area_prueba_ibfk_2')->references(['id_prueba'])->on('prueba')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('area_prueba', function (Blueprint $table) {
            $table->dropForeign('area_prueba_ibfk_1');
            $table->dropForeign('area_prueba_ibfk_2');
        });
    }
};
