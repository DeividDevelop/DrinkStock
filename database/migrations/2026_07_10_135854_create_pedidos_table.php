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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->string('numero_pedido')->unique();
            $table->decimal('total', 10, 2);
            $table->decimal('impuesto', 10, 2)->default(0);
            $table->text('notas')->nullable();
            $table->enum('estado', ['pendiente', 'preparando', 'enviado', 'entregado', 'cancelado'])->default('pendiente');
            $table->date('fecha_entrega')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
