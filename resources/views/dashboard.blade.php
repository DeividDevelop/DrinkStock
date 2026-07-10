@extends('adminlte::page')

@section('title', 'Panel Principal - DrinkStock')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>🍹 Panel Principal - DrinkStock</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <!-- Welcome Section -->
    <div class="row">
        <div class="col-lg-12">
            <div class="alert alert-info alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-info"></i> ¡Bienvenido!</h5>
                Bienvenido al sistema de gestión de <strong>DrinkStock</strong>. Tu tienda de bebidas en línea. 
                Aquí puedes administrar productos, inventario, pedidos y más.
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <!-- Products Card -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>24</h3>
                    <p>Productos Disponibles</p>
                </div>
                <div class="icon">
                    <i class="fas fa-wine-bottle"></i>
                </div>
                <a href="#" class="small-box-footer">Más info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>156</h3>
                    <p>Pedidos Totales</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <a href="#" class="small-box-footer">Más info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <!-- Revenue Card -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>$12,500</h3>
                    <p>Ingresos Este Mes</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <a href="#" class="small-box-footer">Más info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <!-- Inventory Card -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>8</h3>
                    <p>Productos Bajos</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <a href="#" class="small-box-footer">Más info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Left Column - Recent Orders -->
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">📦 Pedidos Recientes</h3>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID Pedido</th>
                                <th>Cliente</th>
                                <th>Producto</th>
                                <th>Monto</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#P001</td>
                                <td>Juan García</td>
                                <td>Cerveza Artesanal Pack x6</td>
                                <td>$45.99</td>
                                <td><span class="badge badge-success">Entregado</span></td>
                            </tr>
                            <tr>
                                <td>#P002</td>
                                <td>María López</td>
                                <td>Jugo Natural Cítrico</td>
                                <td>$12.50</td>
                                <td><span class="badge badge-warning">En Preparación</span></td>
                            </tr>
                            <tr>
                                <td>#P003</td>
                                <td>Carlos Mendez</td>
                                <td>Vino Tinto Premium</td>
                                <td>$89.99</td>
                                <td><span class="badge badge-info">Pendiente</span></td>
                            </tr>
                            <tr>
                                <td>#P004</td>
                                <td>Ana Rodríguez</td>
                                <td>Agua Mineral Pack x12</td>
                                <td>$8.99</td>
                                <td><span class="badge badge-success">Entregado</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="#" class="btn btn-sm btn-info">Ver Todos los Pedidos</a>
                </div>
            </div>
        </div>

        <!-- Right Column - Quick Actions -->
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">⚡ Acciones Rápidas</h3>
                </div>
                <div class="card-body">
                    <a href="#" class="btn btn-block btn-primary mb-2">
                        <i class="fas fa-plus"></i> Nuevo Producto
                    </a>
                    <a href="#" class="btn btn-block btn-info mb-2">
                        <i class="fas fa-list"></i> Ver Inventario
                    </a>
                    <a href="#" class="btn btn-block btn-warning mb-2">
                        <i class="fas fa-file"></i> Reportes
                    </a>
                    <a href="#" class="btn btn-block btn-secondary">
                        <i class="fas fa-cog"></i> Configuración
                    </a>
                </div>
            </div>

            <!-- Featured Products -->
            <div class="card card-warning mt-3">
                <div class="card-header">
                    <h3 class="card-title">🌟 Productos Destacados</h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <strong>Cerveza Artesanal IPA</strong>
                        <p class="text-muted small">★★★★★ (124 reviews)</p>
                        <p class="text-success"><strong>$15.99 / Six Pack</strong></p>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <strong>Vino Tinto Selección</strong>
                        <p class="text-muted small">★★★★☆ (89 reviews)</p>
                        <p class="text-success"><strong>$24.99 / Botella</strong></p>
                    </div>
                    <hr>
                    <div>
                        <strong>Jugo Premium Natural</strong>
                        <p class="text-muted small">★★★★★ (156 reviews)</p>
                        <p class="text-success"><strong>$5.99 / Litro</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">📊 Ventas Últimos 7 Días</h3>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <p class="text-center text-muted">
                            <i class="fas fa-chart-bar"></i> Gráfico de ventas diarias
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">🎯 Distribución de Categorías</h3>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <p class="text-center text-muted">
                            <i class="fas fa-pie-chart"></i> Productos por categoría
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
