<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear tabla pruebas
     */
    public function up(): void
    {
        Schema::create('pruebas', function (Blueprint $table) {
            $table->id('id_prueba');
            $table->string('titulo', 255);
            $table->text('descripcion')->nullable();
            $table->date('fecha');

            // 🔗 Relaciones (FK)
            $table->unsignedBigInteger('id_asignatura');
            $table->unsignedBigInteger('id_curso');
            $table->unsignedBigInteger('id_profesor');

            $table->timestamps();

            // Claves foráneas
            $table->foreign('id_asignatura')->references('id_asignatura')->on('asignaturas')->onDelete('cascade');
            $table->foreign('id_curso')->references('id_curso')->on('cursos')->onDelete('cascade');
            $table->foreign('id_profesor')->references('id_profesor')->on('usuario_profesor')->onDelete('cascade');
        });
    }

    /**
     * Eliminar tabla
     */
    public function down(): void
    {
        Schema::dropIfExists('pruebas');
    }
};
 