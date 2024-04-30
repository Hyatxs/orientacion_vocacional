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
        Schema::create('contesto', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_alumno')->index('id_alumno');
            $table->integer('id_prueba')->index('id_prueba');
            $table->integer('evaluacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contesto');
    }
};
