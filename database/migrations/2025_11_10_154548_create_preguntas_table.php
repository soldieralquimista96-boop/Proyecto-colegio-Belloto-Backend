<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preguntas', function (Blueprint $table) {
            $table->id('id_pregunta');
            $table->unsignedBigInteger('id_prueba');
            $table->text('texto_pregunta');
            $table->timestamps();

            // 🔗 Clave foránea
            $table->foreign('id_prueba')
                  ->references('id_prueba')
                  ->on('pruebas')
                  ->onDelete('cascade'); // Si se elimina la prueba, se borran sus preguntas
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preguntas');
    }
}; 