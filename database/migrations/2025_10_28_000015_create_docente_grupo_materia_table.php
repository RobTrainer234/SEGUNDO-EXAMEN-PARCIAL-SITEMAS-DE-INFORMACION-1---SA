<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('docente_grupo_materia', function (Blueprint $table) {
            $table->id('id_asignacion');
            $table->unsignedBigInteger('cod_docente');
            $table->unsignedBigInteger('id_grupo');
            $table->string('sigla_materia', 20);
            $table->unsignedBigInteger('id_gestion');
            
            $table->foreign('cod_docente')
                  ->references('cod_docente')
                  ->on('docente')
                  ->onDelete('cascade');
                  
            $table->foreign('id_grupo')
                  ->references('id_grupo')
                  ->on('grupo')
                  ->onDelete('cascade');
                  
            $table->foreign('sigla_materia')
                  ->references('sigla')
                  ->on('materia')
                  ->onDelete('cascade');
                  
            $table->foreign('id_gestion')
                  ->references('id_gestion')
                  ->on('gestion')
                  ->onDelete('cascade');
                  
            $table->unique(['cod_docente', 'id_grupo', 'sigla_materia', 'id_gestion']);
        });

        // Crear índice para optimización
        Schema::table('docente_grupo_materia', function (Blueprint $table) {
            $table->index(['sigla_materia', 'id_grupo'], 'idx_docente_grupo_materia');
        });
    }

    public function down()
    {
        Schema::dropIfExists('docente_grupo_materia');
    }
};