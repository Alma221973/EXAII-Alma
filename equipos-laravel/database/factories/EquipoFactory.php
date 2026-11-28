<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Equipo;

class EquipoFactory extends Factory
{
    protected $model = Equipo::class;

    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->numerify('EQ-#####'),
            'nombre' => fake()->randomElement([
                'Computadora de escritorio',
                'Computadora portátil',
                'Monitor',
                'Impresora',
                'Teclado',
                'Servidor',
                'Proyector',
                'Escáner'
            ]),
            'marca' => fake()->randomElement([
                'Dell',
                'HP',
                'Lenovo',
                'Acer',
                'Asus',
                'Samsung'
            ]),
            'fecha_adquisicion' => fake()->dateTimeBetween(
                '-5 years',
                'now'
            )->format('Y-m-d'),
            'estado' => fake()->randomElement([
                'disponible',
                'asignado',
                'mantenimiento'
            ]),
        ];
    }
}
