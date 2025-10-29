<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rol_usuario', function (Blueprint $table) {
            $table->unsignedBigInteger('id_rol');
            $table->unsignedBigInteger('id_usuario');
            
            $table->foreign('id_rol')
                  ->references('id_rol')
                  ->on('roles')
                  ->onDelete('cascade');
                  
            $table->foreign('id_usuario')
                  ->references('id')
                  ->on('usuario')
                  ->onDelete('cascade');
                  
            $table->primary(['id_rol', 'id_usuario']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('rol_usuario');
    }
};