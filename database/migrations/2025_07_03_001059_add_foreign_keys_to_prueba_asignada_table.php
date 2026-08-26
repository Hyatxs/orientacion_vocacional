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
        Schema::table('prueba_asignada', function (Blueprint $table) {
            $table->foreign(['id_prueba'], 'prueba_asignada_ibfk_1')->references(['id_prueba'])->on('prueba')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prueba_asignada', function (Blueprint $table) {
            $table->dropForeign('prueba_asignada_ibfk_1');
        });
    }
};
