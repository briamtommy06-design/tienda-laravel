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
        Schema::create('pedido_items', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        $table->foreignId('pedido_id')->constrained('pedidos')->cascadeOnDelete();
        $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
        $table->foreignId('variante_id')->constrained('producto_variantes')->restrictOnDelete();

        // snapshot de datos
        $table->string('nombre_producto');
        $table->string('color')->nullable();
        $table->string('talla')->nullable();

        $table->decimal('precio', 10, 2);
        $table->unsignedInteger('qty');
        $table->decimal('subtotal', 10, 2);
        $table->timestamps();
    });
    }
    public function down(): void
    {
        Schema::dropIfExists('pedido_items');
    }

};
