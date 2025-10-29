<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('asistencia', function (Blueprint $table) {
            $table->id('id_asistencia');
            $table->date('fecha');
            $table->time('hora');
            $table->string('estado', 20)->check('estado in (\'PRESENTE\',\'AUSENTE\',\'ATRASO\')');
            $table->string('metodo', 50)->nullable();
            $table->text('observacion')->nullable();
            $table->unsignedBigInteger('id_asignacion');
            
            $table->foreign('id_asignacion')
                  ->references('id_asignacion')
                  ->on('docente_grupo_materia')
                  ->onDelete('cascade');
        });

        // Crear índice para optimización
        Schema::table('asistencia', function (Blueprint $table) {
            $table->index('id_asignacion', 'idx_asistencia_asignacion');
        });
    }

    public function down()
    {
        Schema::dropIfExists('asistencia');
    }
};