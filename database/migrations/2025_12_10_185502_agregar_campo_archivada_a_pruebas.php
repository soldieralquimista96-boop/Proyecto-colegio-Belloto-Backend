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
            // Campo para archivar pruebas (colocado después de nota_max)
            $table->boolean('archivada')->default(false)->after('nota_max');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pruebas', function (Blueprint $table) {
            // Eliminar el campo si se revierte la migración
            $table->dropColumn('archivada');
        });
    }
};
 