@extends('adminlte::page')

@section('title', 'Crear Empleado - DrinkStock')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>➕ Crear Nuevo Empleado</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}">Empleados</a></li>
                <li class="breadcrumb-item active">Crear</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Información del Empleado</h3>
                </div>

                <form action="{{ route('empleados.store') }}" method="POST" class="form-horizontal">
                    @csrf
                    <div class="card-body">
                        <!-- Nombres -->
                        <div class="form-group">
                            <label for="nombre">Nombre *</label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ej: Juan" required>
                            @error('nombre')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="apellido">Apellido *</label>
                            <input type="text" class="form-control @error('apellido') is-invalid @enderror" id="apellido" name="apellido" value="{{ old('apellido') }}" placeholder="Ej: García" required>
                            @error('apellido')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="correo@drinkstock.com" required>
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Teléfono -->
                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="+34 600 123 456">
                            @error('telefono')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Documento -->
                        <div class="form-group">
                            <label for="documento">Documento (DNI/NIE/Pasaporte)</label>
                            <input type="text" class="form-control @error('documento') is-invalid @enderror" id="documento" name="documento" value="{{ old('documento') }}" placeholder="12345678X">
                            @error('documento')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Cargo y Departamento -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cargo">Cargo *</label>
                                    <select class="form-control @error('cargo') is-invalid @enderror" id="cargo" name="cargo" required>
                                        <option value="">-- Selecciona un cargo --</option>
                                        @foreach ($cargos as $cargo)
                                            <option value="{{ $cargo }}" {{ old('cargo') === $cargo ? 'selected' : '' }}>
                                                {{ ucfirst($cargo) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cargo')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="departamento">Departamento *</label>
                                    <select class="form-control @error('departamento') is-invalid @enderror" id="departamento" name="departamento" required>
                                        <option value="">-- Selecciona un departamento --</option>
                                        @foreach ($departamentos as $dpto)
                                            <option value="{{ $dpto }}" {{ old('departamento') === $dpto ? 'selected' : '' }}>
                                                {{ ucfirst($dpto) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('departamento')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Fecha de Ingreso y Salario -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fecha_ingreso">Fecha de Ingreso *</label>
                                    <input type="date" class="form-control @error('fecha_ingreso') is-invalid @enderror" id="fecha_ingreso" name="fecha_ingreso" value="{{ old('fecha_ingreso') }}" required>
                                    @error('fecha_ingreso')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="salario">Salario Mensual ($) *</label>
                                    <input type="number" class="form-control @error('salario') is-invalid @enderror" id="salario" name="salario" value="{{ old('salario') }}" step="0.01" min="0" placeholder="1500.00" required>
                                    @error('salario')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Empleado
                        </button>
                        <a href="{{ route('empleados.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Información -->
        <div class="col-md-4">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">ℹ️ Información</h3>
                </div>
                <div class="card-body">
                    <p><strong>Cargos disponibles:</strong></p>
                    <ul class="small">
                        <li>🧑‍💼 Gerente</li>
                        <li>👤 Vendedor</li>
                        <li>📦 Almacenero</li>
                        <li>🚚 Repartidor</li>
                        <li>⚙️ Administrador</li>
                    </ul>
                    <hr>
                    <p><strong>Departamentos:</strong></p>
                    <ul class="small">
                        <li>💼 Ventas</li>
                        <li>📦 Almacén</li>
                        <li>🚚 Entrega</li>
                        <li>⚙️ Administración</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop
