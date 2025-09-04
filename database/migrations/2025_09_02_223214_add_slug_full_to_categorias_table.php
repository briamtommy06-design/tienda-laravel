<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            // ruta jerárquica completa, ej: "hombre/calzados/zapatillas"
            $table->string('slug_full', 512)->nullable()->after('slug');

            // ÚNICO en toda la tabla
            $table->unique('slug_full', 'categorias_slug_full_unique');
        });
    }

    public function down(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->dropUnique('categorias_slug_full_unique');
            $table->dropColumn('slug_full');
        });
    }
};
