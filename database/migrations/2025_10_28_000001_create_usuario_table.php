<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('usuario', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 60);
            $table->string('apellido', 60);
            $table->string('telefono', 20)->nullable();
            $table->char('sexo', 1);
            $table->string('correo', 100)->unique();
            $table->string('ci', 20)->unique();
            $table->string('direccion', 100)->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->boolean('activo')->default(true);
            $table->string('user_name', 50)->unique()->nullable();
            $table->string('password', 100)->nullable();
        });

        // Crear índice para CI
        Schema::table('usuario', function (Blueprint $table) {
            $table->index('ci', 'idx_usuario_ci');
        });
    }

    public function down()
    {
        Schema::dropIfExists('usuario');
    }
};