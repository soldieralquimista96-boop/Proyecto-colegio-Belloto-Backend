<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('respuestas_estudiantes', function (Blueprint $table) {
            // PK
            $table->id('id_respuesta_estudiante');

            // 🔗 FK SOLIDAS (según tus tablas reales)
            $table->unsignedBigInteger('id_estudiante');
            $table->unsignedBigInteger('id_prueba');
            $table->unsignedBigInteger('id_pregunta');
            $table->unsignedBigInteger('id_alternativa');

            // 🕒 fecha automática
            $table->timestamp('fecha_respuesta')->useCurrent();

            // -------- LLAVES FORÁNEAS ----------
            $table->foreign('id_estudiante')
                ->references('id_estudiante')
                ->on('estudiantes')
                ->onDelete('cascade');

            $table->foreign('id_prueba')
                ->references('id_prueba')
                ->on('pruebas')
                ->onDelete('cascade');

            $table->foreign('id_pregunta')
                ->references('id_pregunta')
                ->on('preguntas')
                ->onDelete('cascade');

            $table->foreign('id_alternativa')
                ->references('id_alternativa')
                ->on('alternativas')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuestas_estudiantes');
    }
};
 