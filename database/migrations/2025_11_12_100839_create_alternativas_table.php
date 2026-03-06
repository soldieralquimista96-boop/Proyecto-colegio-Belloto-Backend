<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecutar la migración.
     */
    public function up(): void
    {
        Schema::create('alternativas', function (Blueprint $table) {
            $table->id('id_alternativa'); // 🔑 Clave primaria
            $table->unsignedBigInteger('id_pregunta'); // 🔗 FK a preguntas
            $table->string('texto_alternativa', 255); // 📝 Texto visible
            $table->boolean('es_correcta')->default(false); // ✅ Verdadero si es la correcta
            $table->timestamps();

            // ⚙️ Relación con preguntas
            $table->foreign('id_pregunta')
                  ->references('id_pregunta')
                  ->on('preguntas')
                  ->onDelete('cascade');
        });
    }

    /**
     * Revertir la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('alternativas');
    }
};
  