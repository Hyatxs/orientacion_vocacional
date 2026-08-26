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
        Schema::table('pregunta', function (Blueprint $table) {
            $table->foreign(['id_area'], 'fk_pregunta_area')->references(['id'])->on('area')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['id_prueba'], 'pregunta_ibfk_1')->references(['id_prueba'])->on('prueba')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pregunta', function (Blueprint $table) {
            $table->dropForeign('fk_pregunta_area');
            $table->dropForeign('pregunta_ibfk_1');
        });
    }
};
