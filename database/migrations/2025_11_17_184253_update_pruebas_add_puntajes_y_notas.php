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
        Schema::table('pruebas', function (Blueprint $table) {

            // 🆕 Puntaje total de la prueba
            $table->integer('puntaje_total')
                  ->nullable()
                  ->after('id_profesor');

            // 🆕 Puntaje mínimo para aprobar
            $table->integer('puntaje_corte')
                  ->nullable()
                  ->after('puntaje_total');

            // 🆕 Escala mínima de notas (default 1.0)
            $table->decimal('nota_min', 3, 1)
                  ->default(1.0)
                  ->after('puntaje_corte');

            // 🆕 Escala máxima de notas (default 7.0)
            $table->decimal('nota_max', 3, 1)
                  ->default(7.0)
                  ->after('nota_min');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pruebas', function (Blueprint $table) {
            $table->dropColumn([
                'puntaje_total',
                'puntaje_corte',
                'nota_min',
                'nota_max'
            ]);
        });
    }
};
 