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
        Schema::create('interpretacion', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_prueba')->index('id_prueba');
            $table->integer('rango');
            $table->text('resultado');
            $table->integer('id_area')->nullable()->index('interpretacion_ibfk_2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interpretacion');
    }
};
