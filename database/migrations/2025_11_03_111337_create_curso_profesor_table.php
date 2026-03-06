 <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración.
     */
    public function up(): void
    {
        Schema::create('curso_profesor', function (Blueprint $table) {
            $table->id('id_curso_profesor'); // 🔑 PK de la tabla pivote
            $table->unsignedBigInteger('id_profesor'); // FK a usuario_profesor
            $table->unsignedBigInteger('id_curso'); // FK a cursos
            $table->timestamps();

            // 🔗 Relaciones foráneas
            $table->foreign('id_profesor')
                  ->references('id_profesor')
                  ->on('usuario_profesor')
                  ->onDelete('cascade');

            $table->foreign('id_curso')
                  ->references('id_curso')
                  ->on('cursos')
                  ->onDelete('cascade');

            // 🔒 Restricción para evitar duplicados
            $table->unique(['id_profesor', 'id_curso']);
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('curso_profesor');
    }
};
