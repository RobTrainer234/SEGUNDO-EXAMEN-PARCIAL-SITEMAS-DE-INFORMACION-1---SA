<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('infraestructura', function (Blueprint $table) {
            $table->id('id_infraestructura');
            $table->string('nro', 10);
            $table->integer('piso')->nullable();
            $table->integer('capacidad')->nullable();
            $table->unsignedBigInteger('id_tipo')->nullable();
            
            $table->foreign('id_tipo')
                  ->references('id_tipo')
                  ->on('tipo')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('infraestructura');
    }
};