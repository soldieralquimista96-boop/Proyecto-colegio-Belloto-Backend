 <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alternativas', function (Blueprint $table) {
            $table->char('letra', 1)->nullable()->after('id_pregunta');
        });
    }

    public function down(): void
    {
        Schema::table('alternativas', function (Blueprint $table) {
            $table->dropColumn('letra');
        });
    }
};
