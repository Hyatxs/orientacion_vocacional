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
        Schema::create('pregunta_adicional', function (Blueprint $table) {
            $table->integer('id_pregunta_adicional', true);
            $table->integer('id_prueba');
            $table->integer('id_pregunta_condicional');
            $table->string('opcion');
            $table->string('pregunta_descripcion');
            $table->enum('tipo', ['cerrada', 'abierta']);
            $table->integer('id_area')->nullable()->index('fk_pregunta_adicional_area');

            $table->index(['id_prueba', 'id_pregunta_condicional'], 'id_prueba');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pregunta_adicional');
    }
};
