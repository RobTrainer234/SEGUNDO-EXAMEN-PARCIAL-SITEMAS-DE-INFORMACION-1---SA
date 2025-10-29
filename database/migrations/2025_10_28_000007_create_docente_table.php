<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('docente', function (Blueprint $table) {
            $table->id('cod_docente');
            $table->unsignedBigInteger('id_usuario')->unique();
            $table->string('especialidad', 100)->nullable();
            $table->date('fecha_contrato')->nullable();
            
            $table->foreign('id_usuario')
                  ->references('id')
                  ->on('usuario')
                  ->onDelete('cascade');
        });

        // Crear índice para id_usuario
        Schema::table('docente', function (Blueprint $table) {
            $table->index('id_usuario', 'idx_docente_usuario');
        });
    }

    public function down()
    {
        Schema::dropIfExists('docente');
    }
};