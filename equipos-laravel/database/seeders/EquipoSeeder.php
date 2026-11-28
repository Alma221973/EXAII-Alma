<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipo;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        if (Equipo::count() === 0) {
            Equipo::factory()->count(10)->create();
        }
    }
}
