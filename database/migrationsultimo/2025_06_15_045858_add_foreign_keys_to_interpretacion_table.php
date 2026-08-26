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
        Schema::table('interpretacion', function (Blueprint $table) {
            $table->foreign(['id_area'], 'fk_interpretacion_area')->references(['id'])->on('area')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['id_prueba'], 'interpretacion_ibfk_1')->references(['id_prueba'])->on('prueba')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interpretacion', function (Blueprint $table) {
            $table->dropForeign('fk_interpretacion_area');
            $table->dropForeign('interpretacion_ibfk_1');
        });
    }
};
