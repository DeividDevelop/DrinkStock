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
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('email')->unique();
            $table->string('telefono')->nullable();
            $table->string('documento')->unique()->nullable();
            $table->enum('cargo', ['gerente', 'vendedor', 'almacenero', 'repartidor', 'administrador'])->default('vendedor');
            $table->enum('departamento', ['ventas', 'almacen', 'entrega', 'administracion'])->default('ventas');
            $table->date('fecha_ingreso');
            $table->decimal('salario', 10, 2);
            $table->enum('estado', ['activo', 'inactivo', 'licencia'])->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
