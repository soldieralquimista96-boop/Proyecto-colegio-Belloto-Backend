<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega la columna 'rol' a la tabla usuario_profesor.
     */
    public function up(): void
    {
        Schema::table('usuario_profesor', function (Blueprint $table) {
            $table->enum('rol', ['admin_profesor', 'profesor'])
                  ->default('profesor')
                  ->after('telefono');
        });
    }

    /**
     * Revierte los cambios.
     */
    public function down(): void
    {
        Schema::table('usuario_profesor', function (Blueprint $table) {
            $table->dropColumn('rol');
        });
    }
};
 