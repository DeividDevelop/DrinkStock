<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados = Empleado::paginate(10);
        return view('empleados.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cargos = ['gerente', 'vendedor', 'almacenero', 'repartidor', 'administrador'];
        $departamentos = ['ventas', 'almacen', 'entrega', 'administracion'];
        return view('empleados.create', compact('cargos', 'departamentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:empleados',
            'telefono' => 'nullable|string|max:20',
            'documento' => 'nullable|string|unique:empleados',
            'cargo' => 'required|in:gerente,vendedor,almacenero,repartidor,administrador',
            'departamento' => 'required|in:ventas,almacen,entrega,administracion',
            'fecha_ingreso' => 'required|date',
            'salario' => 'required|numeric|min:0',
        ]);

        Empleado::create($validated);
        return redirect()->route('empleados.index')->with('success', 'Empleado creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        return view('empleados.show', compact('empleado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado)
    {
        $cargos = ['gerente', 'vendedor', 'almacenero', 'repartidor', 'administrador'];
        $departamentos = ['ventas', 'almacen', 'entrega', 'administracion'];
        return view('empleados.edit', compact('empleado', 'cargos', 'departamentos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empleado $empleado)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:empleados,email,' . $empleado->id,
            'telefono' => 'nullable|string|max:20',
            'documento' => 'nullable|string|unique:empleados,documento,' . $empleado->id,
            'cargo' => 'required|in:gerente,vendedor,almacenero,repartidor,administrador',
            'departamento' => 'required|in:ventas,almacen,entrega,administracion',
            'fecha_ingreso' => 'required|date',
            'salario' => 'required|numeric|min:0',
            'estado' => 'required|in:activo,inactivo,licencia',
        ]);

        $empleado->update($validated);
        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        $empleado->delete();
        return redirect()->route('empleados.index')->with('success', 'Empleado eliminado exitosamente.');
    }

    /**
     * Generate PDF report of all employees
     */
    public function reportePdf()
    {
        $empleados = Empleado::all();
        $pdf = Pdf::loadView('empleados.reporte', compact('empleados'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('reporte-empleados-drinkstock.pdf');
    }
}

