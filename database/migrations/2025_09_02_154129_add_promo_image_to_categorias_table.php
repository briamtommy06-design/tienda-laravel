<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('categorias', function (Blueprint $t) {
            $t->string('promo_image')->nullable()->after('activo');
        });
    }
    public function down(): void {
        Schema::table('categorias', function (Blueprint $t) {
            $t->dropColumn('promo_image');
        });
    }
};
