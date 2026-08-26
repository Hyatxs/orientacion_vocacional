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
        Schema::create('pregunta', function (Blueprint $table) {
            $table->integer('id_prueba');
            $table->integer('id_pregunta');
            $table->string('pregunta_descripcion');
            $table->enum('tipo', ['cerrada', 'abierta', 'condicional_una_opcion', 'condicional_multiple_opciones', 'lista', 'jerarquia']);
            $table->integer('id_area')->nullable()->index('fk_pregunta_area');

            $table->primary(['id_prueba', 'id_pregunta']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pregunta');
    }
};
