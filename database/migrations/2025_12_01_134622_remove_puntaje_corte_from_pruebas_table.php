<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pruebas', function (Blueprint $table) {
            if (Schema::hasColumn('pruebas', 'puntaje_corte')) {
                $table->dropColumn('puntaje_corte');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pruebas', function (Blueprint $table) {
            $table->integer('puntaje_corte')->nullable()->after('puntaje_total');
        });
    }
};
 