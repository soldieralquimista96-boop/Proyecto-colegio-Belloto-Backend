<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resultados', function (Blueprint $table) {

            $table->bigIncrements('id_resultado');

            // Foreign keys
            $table->unsignedBigInteger('id_prueba');
            $table->unsignedBigInteger('id_estudiante');

            // Datos del resultado
            $table->decimal('puntaje_obtenido', 5, 2)->default(0);
            $table->decimal('puntaje_total', 5, 2)->default(0);
            $table->decimal('porcentaje_logro', 5, 2)->default(0);
            $table->string('nivel_logro', 50)->nullable();
            $table->decimal('nota_final', 3, 1)->default(1.0);
            $table->boolean('aprobado')->default(0);

            $table->timestamps();

            // Relaciones
            $table->foreign('id_prueba')
                  ->references('id_prueba')
                  ->on('pruebas')
                  ->onDelete('cascade');

            $table->foreign('id_estudiante')
                  ->references('id_estudiante')
                  ->on('estudiantes')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultados');
    }
};
