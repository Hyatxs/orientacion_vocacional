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
        Schema::create('usuario', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('matricula', 11)->nullable()->index('matricula');
            $table->string('correo', 50)->nullable();
            $table->string('nombre', 50);
            $table->integer('rango')->index('rango');
            $table->string('bloque', 10)->nullable();
            $table->string('unidad_academica', 50);
            $table->string('seccion', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
