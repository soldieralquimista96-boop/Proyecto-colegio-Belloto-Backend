<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('asignatura_profesor', function (Blueprint $table) {
            $table->id('id_asignatura_profesor');
            $table->unsignedBigInteger('id_profesor');
            $table->unsignedBigInteger('id_asignatura');
            $table->timestamps();

            // 🔗 Llaves foráneas
            $table->foreign('id_profesor')
                  ->references('id_profesor')->on('usuario_profesor')
                  ->onDelete('cascade');

            $table->foreign('id_asignatura')
                  ->references('id_asignatura')->on('asignaturas')
                  ->onDelete('cascade');

            // Evita duplicados
            $table->unique(['id_profesor', 'id_asignatura']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignatura_profesor');
    }
};
 