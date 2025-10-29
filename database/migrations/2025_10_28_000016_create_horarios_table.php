<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id('id_horario');
            $table->string('dia', 20);
            $table->time('hora_inicio');
            $table->time('hora_final');
            $table->unsignedBigInteger('id_asignacion');
            $table->unsignedBigInteger('id_infraestructura')->nullable();
            
            $table->foreign('id_asignacion')
                  ->references('id_asignacion')
                  ->on('docente_grupo_materia')
                  ->onDelete('cascade');
                  
            $table->foreign('id_infraestructura')
                  ->references('id_infraestructura')
                  ->on('infraestructura')
                  ->onDelete('set null');
        });

        // Crear índice para optimización
        Schema::table('horarios', function (Blueprint $table) {
            $table->index('id_asignacion', 'idx_horarios_asignacion');
        });
    }

    public function down()
    {
        Schema::dropIfExists('horarios');
    }
};