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
        Schema::create('area_prueba', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_area')->index('id_area');
            $table->integer('id_prueba')->index('id_prueba');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('area_prueba');
    }
};
