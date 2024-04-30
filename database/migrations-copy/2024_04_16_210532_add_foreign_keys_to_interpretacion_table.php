<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('interpretacion', function (Blueprint $table) {
            $table->foreign(['id_prueba'], 'interpretacion_ibfk_1')->references(['id_prueba'])->on('prueba')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('interpretacion', function (Blueprint $table) {
            $table->dropForeign('interpretacion_ibfk_1');
        });
    }
};
