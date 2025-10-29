<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('administrador', function (Blueprint $table) {
            $table->id('cod_administrador');
            $table->unsignedBigInteger('id_usuario')->unique();
            $table->date('fecha_contrato');
            
            $table->foreign('id_usuario')
                  ->references('id')
                  ->on('usuario')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('administrador');
    }
};