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
        Schema::table('productos', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->index('categoria_id');
            $table->index('slug');
            $table->index('nombre');
        });

        Schema::table('producto_variantes', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->index('color');
            $table->index('talla');
            $table->index('precio');
            $table->index('stock');
        });

        Schema::table('producto_imagenes', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->index(['producto_id','posicion']);
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->dropIndex(['categoria_id']);
            $table->dropIndex(['slug']);
            $table->dropIndex(['nombre']);
        });

        Schema::table('producto_variantes', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->dropIndex(['color']);
            $table->dropIndex(['talla']);
            $table->dropIndex(['precio']);
            $table->dropIndex(['stock']);
        });

        Schema::table('producto_imagenes', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->dropIndex(['producto_id','posicion']);
        });
    }

};
