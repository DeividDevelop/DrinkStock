<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Empleados - DrinkStock</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
            font-size: 28px;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 12px;
        }
        .info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        thead {
            background-color: #007bff;
            color: white;
        }
        th {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            padding: 10px 12px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        tbody tr:hover {
            background-color: #e9ecef;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 9px;
        }
        .status-activo {
            background-color: #28a745;
            color: white;
        }
        .status-inactivo {
            background-color: #6c757d;
            color: white;
        }
        .status-licencia {
            background-color: #ffc107;
            color: black;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .total-row {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .page-break {
            page-break-after: always;
        }
        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            font-size: 11px;
        }
        .summary-item {
            display: inline-block;
            margin-right: 30px;
            margin-bottom: 10px;
        }
        .summary-item strong {
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🍹 DrinkStock</h1>
        <h2>Reporte de Empleados</h2>
        <p>Sistema de Gestión de Tienda de Bebidas</p>
    </div>

    <div class="info">
        <div>
            <strong>Fecha de Generación:</strong> {{ now()->format('d/m/Y H:i:s') }}
        </div>
        <div>
            <strong>Total de Empleados:</strong> {{ $empleados->count() }}
        </div>
    </div>

    <div class="summary">
        <div class="summary-item">
            <strong>Activos:</strong> {{ $empleados->where('estado', 'activo')->count() }}
        </div>
        <div class="summary-item">
            <strong>Inactivos:</strong> {{ $empleados->where('estado', 'inactivo')->count() }}
        </div>
        <div class="summary-item">
            <strong>En Licencia:</strong> {{ $empleados->where('estado', 'licencia')->count() }}
        </div>
        <div class="summary-item">
            <strong>Nómina Total:</strong> ${{ number_format($empleados->sum('salario'), 2, ',', '.') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 15%;">Nombre</th>
                <th style="width: 15%;">Email</th>
                <th style="width: 12%;">Cargo</th>
                <th style="width: 12%;">Departamento</th>
                <th style="width: 12%;">Teléfono</th>
                <th style="width: 12%;">Salario</th>
                <th style="width: 10%;">Estado</th>
                <th style="width: 7%;">F. Ingreso</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($empleados as $empleado)
                <tr>
                    <td>#{{ $empleado->id }}</td>
                    <td>{{ $empleado->nombre }} {{ $empleado->apellido }}</td>
                    <td>{{ $empleado->email }}</td>
                    <td>{{ ucfirst($empleado->cargo) }}</td>
                    <td>{{ ucfirst($empleado->departamento) }}</td>
                    <td>{{ $empleado->telefono ?? '-' }}</td>
                    <td style="text-align: right;">${{ number_format($empleado->salario, 2, ',', '.') }}</td>
                    <td>
                        <span class="status-badge status-{{ $empleado->estado }}">
                            {{ ucfirst($empleado->estado) }}
                        </span>
                    </td>
                    <td>{{ $empleado->fecha_ingreso->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;">
                        No hay empleados registrados
                    </td>
                </tr>
            @endforelse

            @if ($empleados->count() > 0)
                <tr class="total-row">
                    <td colspan="6" style="text-align: right;">
                        <strong>TOTAL NÓMINA MENSUAL:</strong>
                    </td>
                    <td style="text-align: right;">
                        <strong>${{ number_format($empleados->sum('salario'), 2, ',', '.') }}</strong>
                    </td>
                    <td colspan="2"></td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="summary">
        <h3 style="color: #007bff; margin-bottom: 10px;">Resumen por Departamento</h3>
        @php
            $por_departamento = $empleados->groupBy('departamento');
        @endphp
        @foreach ($por_departamento as $dept => $emps)
            <div class="summary-item">
                <strong>{{ ucfirst($dept) }}:</strong> {{ $emps->count() }} empleado(s) - 
                ${{ number_format($emps->sum('salario'), 2, ',', '.') }}
            </div>
        @endforeach
    </div>

    <div class="footer">
        <p>Este reporte fue generado automáticamente por el sistema DrinkStock el {{ now()->format('d/m/Y \\a \\l\\a\\s H:i:s') }}</p>
        <p>Para más información, contacte con el administrador del sistema.</p>
    </div>
</body>
</html>
