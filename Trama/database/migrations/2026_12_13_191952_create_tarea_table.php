<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarea', function (Blueprint $table) {

            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();

            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();

            $table->foreignId('id_proyecto')->constrained('proyectos');
            $table->foreignId('id_usuario_creado')->constrained('usuarios');
            $table->foreignId('id_usuario_asignado')->nullable()->constrained('usuarios');
            $table->foreignId('id_tipo')->nullable()->constrained('tipos');
            $table->foreignId('id_estado')->constrained('estados');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarea');
    }
};