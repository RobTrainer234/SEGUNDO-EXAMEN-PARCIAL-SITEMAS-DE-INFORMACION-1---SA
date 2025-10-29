<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('carrera_materia', function (Blueprint $table) {
            $table->unsignedBigInteger('id_carrera');
            $table->string('sigla_materia', 20);
            
            $table->foreign('id_carrera')
                  ->references('id_carrera')
                  ->on('carrera')
                  ->onDelete('cascade');
                  
            $table->foreign('sigla_materia')
                  ->references('sigla')
                  ->on('materia')
                  ->onDelete('cascade');
                  
            $table->primary(['id_carrera', 'sigla_materia']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('carrera_materia');
    }
};