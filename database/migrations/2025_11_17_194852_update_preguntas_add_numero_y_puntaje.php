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
        Schema::table('preguntas', function (Blueprint $table) {

            // 🆕 Número visible de la pregunta (1,2,3...)
            $table->unsignedInteger('numero_pregunta')
                  ->nullable()
                  ->after('texto_pregunta');

            // 🆕 Puntaje que vale la pregunta
            $table->unsignedInteger('puntaje_pregunta')
                  ->default(1)
                  ->after('numero_pregunta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('preguntas', function (Blueprint $table) {
            $table->dropColumn(['numero_pregunta', 'puntaje_pregunta']);
        });
    }
};
 