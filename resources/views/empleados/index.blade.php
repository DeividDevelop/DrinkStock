@extends('adminlte::page')

@section('title', 'Gestión de Empleados - DrinkStock')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>👥 Gestión de Empleados</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Empleados</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <!-- Alert Messages -->
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <h5><i class="icon fas fa-check"></i> ¡Éxito!</h5>
            {{ $message }}
        </div>
    @endif

    <!-- Card Header with Actions -->
    <div class="card">
        <div class="card-header bg-info">
            <h3 class="card-title">Listado de Empleados</h3>
            <div class="card-tools">
                <a href="{{ route('empleados.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Nuevo Empleado
                </a>
                <a href="{{ route('empleados.pdf') }}" class="btn btn-danger btn-sm">
                    <i class="fas fa-file-pdf"></i> Descargar PDF
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="card-body table-responsive">
            @if ($empleados->count() > 0)
                <table class="table table-striped table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Email</th>
                            <th>Cargo</th>
                            <th>Departamento</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($empleados as $empleado)
                            <tr>
                                <td><strong>#{{ $empleado->id }}</strong></td>
                                <td>{{ $empleado->nombre }} {{ $empleado->apellido }}</td>
                                <td>{{ $empleado->email }}</td>
                                <td>
                                    <span class="badge badge-primary">{{ ucfirst($empleado->cargo) }}</span>
                                </td>
                                <td>{{ ucfirst($empleado->departamento) }}</td>
                                <td>{{ $empleado->telefono ?? 'N/A' }}</td>
                                <td>
                                    @if ($empleado->estado === 'activo')
                                        <span class="badge badge-success">Activo</span>
                                    @elseif ($empleado->estado === 'licencia')
                                        <span class="badge badge-warning">Licencia</span>
                                    @else
                                        <span class="badge badge-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('empleados.show', $empleado) }}" class="btn btn-info btn-sm" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('empleados.destroy', $empleado) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar este empleado?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No hay empleados registrados. <a href="{{ route('empleados.create') }}">Crear uno</a>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if ($empleados->hasPages())
            <div class="card-footer">
                {{ $empleados->links() }}
            </div>
        @endif
    </div>
@stop
