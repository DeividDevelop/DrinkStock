@extends('adminlte::page')

@section('title', 'Editar Empleado - DrinkStock')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>✏️ Editar Empleado</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}">Empleados</a></li>
                <li class="breadcrumb-item active">Editar</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Editando: <strong>{{ $empleado->nombre }} {{ $empleado->apellido }}</strong></h3>
                </div>

                <form action="{{ route('empleados.update', $empleado) }}" method="POST" class="form-horizontal">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <!-- Nombres -->
                        <div class="form-group">
                            <label for="nombre">Nombre *</label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ old('nombre', $empleado->nombre) }}" placeholder="Ej: Juan" required>
                            @error('nombre')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="apellido">Apellido *</label>
                            <input type="text" class="form-control @error('apellido') is-invalid @enderror" id="apellido" name="apellido" value="{{ old('apellido', $empleado->apellido) }}" placeholder="Ej: García" required>
                            @error('apellido')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $empleado->email) }}" placeholder="correo@drinkstock.com" required>
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Teléfono -->
                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono', $empleado->telefono) }}" placeholder="+34 600 123 456">
                            @error('telefono')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Documento -->
                        <div class="form-group">
                            <label for="documento">Documento (DNI/NIE/Pasaporte)</label>
                            <input type="text" class="form-control @error('documento') is-invalid @enderror" id="documento" name="documento" value="{{ old('documento', $empleado->documento) }}" placeholder="12345678X">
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
                                        @foreach ($cargos as $cargo)
                                            <option value="{{ $cargo }}" {{ old('cargo', $empleado->cargo) === $cargo ? 'selected' : '' }}>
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
                                        @foreach ($departamentos as $dpto)
                                            <option value="{{ $dpto }}" {{ old('departamento', $empleado->departamento) === $dpto ? 'selected' : '' }}>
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
                                    <input type="date" class="form-control @error('fecha_ingreso') is-invalid @enderror" id="fecha_ingreso" name="fecha_ingreso" value="{{ old('fecha_ingreso', $empleado->fecha_ingreso) }}" required>
                                    @error('fecha_ingreso')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="salario">Salario Mensual ($) *</label>
                                    <input type="number" class="form-control @error('salario') is-invalid @enderror" id="salario" name="salario" value="{{ old('salario', $empleado->salario) }}" step="0.01" min="0" placeholder="1500.00" required>
                                    @error('salario')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Estado -->
                        <div class="form-group">
                            <label for="estado">Estado *</label>
                            <select class="form-control @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                                <option value="activo" {{ old('estado', $empleado->estado) === 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado', $empleado->estado) === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                <option value="licencia" {{ old('estado', $empleado->estado) === 'licencia' ? 'selected' : '' }}>Licencia</option>
                            </select>
                            @error('estado')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Guardar Cambios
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
                    <h3 class="card-title">📋 Detalles del Empleado</h3>
                </div>
                <div class="card-body">
                    <p><strong>ID:</strong> {{ $empleado->id }}</p>
                    <p><strong>Creado:</strong> {{ $empleado->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Última actualización:</strong> {{ $empleado->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title">⚠️ Peligro</h3>
                </div>
                <div class="card-body">
                    <p class="text-sm">¿Quieres eliminar este empleado? Esta acción no se puede deshacer.</p>
                </div>
                <div class="card-footer">
                    <form action="{{ route('empleados.destroy', $empleado) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('¿Está seguro de que desea eliminar este empleado?')">
                            <i class="fas fa-trash"></i> Eliminar Empleado
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
