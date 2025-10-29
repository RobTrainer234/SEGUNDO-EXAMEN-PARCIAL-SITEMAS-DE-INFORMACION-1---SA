<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reportes', function (Blueprint $table) {
            $table->id('id_reporte');
            $table->string('formato', 20)->nullable();
            $table->timestamp('fecha_generacion')->useCurrent();
            $table->unsignedBigInteger('cod_administrador')->nullable();
            
            $table->foreign('cod_administrador')
                  ->references('cod_administrador')
                  ->on('administrador')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reportes');
    }
};