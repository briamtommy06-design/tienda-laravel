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
        Schema::create('pedidos', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        $table->string('codigo')->unique();           // p.ej. ABCD1234
        $table->string('email');
        $table->string('nombre');
        $table->string('telefono')->nullable();

        // envío (simple, en esta versión)
        $table->string('direccion');
        $table->string('ciudad')->nullable();
        $table->string('region')->nullable();         // dpto/prov
        $table->string('distrito')->nullable();
        $table->string('referencia')->nullable();

        $table->decimal('total', 10, 2);
        $table->string('estado')->default('pendiente'); // pendiente|pagado|enviado|entregado
        $table->timestamps();
    });
    }
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }

};
