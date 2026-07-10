<?php

namespace Database\Factories;

use App\Models\Empleado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Empleado>
 */
class EmpleadoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cargos = ['gerente', 'vendedor', 'almacenero', 'repartidor', 'administrador'];
        $departamentos = ['ventas', 'almacen', 'entrega', 'administracion'];
        
        return [
            'nombre' => $this->faker->firstName(),
            'apellido' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'telefono' => $this->faker->phoneNumber(),
            'documento' => $this->faker->unique()->regexify('[0-9]{8}[A-Z]'),
            'cargo' => $this->faker->randomElement($cargos),
            'departamento' => $this->faker->randomElement($departamentos),
            'fecha_ingreso' => $this->faker->dateTimeBetween('-3 years', 'now'),
            'salario' => $this->faker->numberBetween(1200, 3500),
            'estado' => $this->faker->randomElement(['activo', 'inactivo', 'licencia']),
        ];
    }
}
