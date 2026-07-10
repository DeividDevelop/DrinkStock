@extends('adminlte::page')

@section('title', 'Detalles del Empleado - DrinkStock')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>👤 Detalles del Empleado</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}">Empleados</a></li>
                <li class="breadcrumb-item active">Detalles</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <!-- Profile Image -->
            <div class="card card-primary card-outline">
                <div class="card-body box-profile">
                    <div class="text-center">
                        <img class="profile-user-img img-fluid img-circle" src="https://www.gravatar.com/avatar/{{ md5(strtolower(trim($empleado->email))) }}?s=160&d=mm" alt="Foto de perfil">
                    </div>
                    <h3 class="profile-username text-center">{{ $empleado->nombre }} {{ $empleado->apellido }}</h3>
                    <p class="text-muted text-center">
                        <span class="badge badge-primary">{{ ucfirst($empleado->cargo) }}</span>
                    </p>

                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>Email:</b> <a href="mailto:{{ $empleado->email }}">{{ $empleado->email }}</a>
                        </li>
                        <li class="list-group-item">
                            <b>Teléfono:</b> {{ $empleado->telefono ?? 'N/A' }}
                        </li>
                        <li class="list-group-item">
                            <b>Documento:</b> {{ $empleado->documento ?? 'N/A' }}
                        </li>
                        <li class="list-group-item">
                            <b>Estado:</b>
                            @if ($empleado->estado === 'activo')
                                <span class="badge badge-success">Activo</span>
                            @elseif ($empleado->estado === 'licencia')
                                <span class="badge badge-warning">Licencia</span>
                            @else
                                <span class="badge badge-secondary">Inactivo</span>
                            @endif
                        </li>
                    </ul>

                    <div class="btn-group btn-group-vertical btn-block" role="group">
                        <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('empleados.index') }}" class="btn btn-info">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <!-- About Me Box -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Información Laboral</h3>
                </div>
                <div class="card-body">
                    <strong>📋 Departamento</strong>
                    <p class="text-muted">{{ ucfirst($empleado->departamento) }}</p>
                    <hr>

                    <strong>🎯 Cargo</strong>
                    <p class="text-muted">{{ ucfirst($empleado->cargo) }}</p>
                    <hr>

                    <strong>📅 Fecha de Ingreso</strong>
                    <p class="text-muted">{{ $empleado->fecha_ingreso->format('d de F de Y') }}</p>
                    <hr>

                    <strong>💰 Salario Mensual</strong>
                    <p class="text-muted">
                        <strong class="text-success">${{ number_format($empleado->salario, 2, ',', '.') }}</strong>
                    </p>
                    <hr>

                    <strong>⏱️ Antigüedad</strong>
                    <p class="text-muted">
                        @php
                            $meses = $empleado->fecha_ingreso->diffInMonths(now());
                            $años = floor($meses / 12);
                            $meses_restantes = $meses % 12;
                        @endphp
                        {{ $años }} año(s) y {{ $meses_restantes }} mes(es)
                    </p>
                </div>
            </div>

            <!-- Timeline -->
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">📊 Historial del Sistema</h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="time-label">
                            <span class="bg-info">{{ $empleado->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="timeline-item">
                            <span class="timeline-icon bg-blue"><i class="fas fa-plus"></i></span>
                            <div class="timeline-content">
                                <h3 class="timeline-header">Empleado Creado</h3>
                                <div class="timeline-body">
                                    {{ $empleado->created_at->format('d/m/Y H:i:s') }}
                                </div>
                            </div>
                        </div>

                        @if ($empleado->updated_at != $empleado->created_at)
                            <div class="time-label">
                                <span class="bg-warning">{{ $empleado->updated_at->format('d M Y') }}</span>
                            </div>
                            <div class="timeline-item">
                                <span class="timeline-icon bg-yellow"><i class="fas fa-edit"></i></span>
                                <div class="timeline-content">
                                    <h3 class="timeline-header">Última Actualización</h3>
                                    <div class="timeline-body">
                                        {{ $empleado->updated_at->format('d/m/Y H:i:s') }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div>
                            <i class="fas fa-clock bg-gray"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
