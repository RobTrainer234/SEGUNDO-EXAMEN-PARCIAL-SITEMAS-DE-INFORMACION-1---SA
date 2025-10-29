<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gestion', function (Blueprint $table) {
            $table->id('id_gestion');
            $table->integer('anio');
            $table->string('periodo', 20);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            
            $table->unique(['anio', 'periodo'], 'uq_gestion');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gestion');
    }
};