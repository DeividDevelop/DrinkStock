<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'telefono',
        'documento',
        'cargo',
        'departamento',
        'fecha_ingreso',
        'salario',
        'estado',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'salario' => 'decimal:2',
    ];

    public function getFullNameAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
