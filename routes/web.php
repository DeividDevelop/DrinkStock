<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Recurso Empleados - CRUD Completo con autenticación Jetstream
    Route::resource('empleados', EmpleadoController::class);
    
    // Ruta para generar reporte PDF de Empleados
    Route::get('empleados-pdf', [EmpleadoController::class, 'reportePdf'])
        ->name('empleados.pdf');

    // Rutas placeholder para evitar errores (se implementarán después)
    Route::get('/productos', function() { return 'Productos'; })->name('productos.index');
    Route::get('/categorias', function() { return 'Categorías'; })->name('categorias.index');
    Route::get('/pedidos', function() { return 'Pedidos'; })->name('pedidos.index');
    Route::get('/clientes', function() { return 'Clientes'; })->name('clientes.index');
    Route::get('/reportes/ventas', function() { return 'Reporte Ventas'; })->name('reportes.ventas');
    Route::get('/reportes/inventario', function() { return 'Reporte Inventario'; })->name('reportes.inventario');
    Route::get('/admin/settings', function() { return 'Ajustes'; })->name('admin.settings');
});
