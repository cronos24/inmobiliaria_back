<?php

namespace Database\Seeders;

use App\Models\Ciudad;
use App\Models\Inmueble;
use Illuminate\Database\Seeder;

class InmuebleSeeder extends Seeder
{
    public function run(): void
    {
        $ciudades = Ciudad::query()->pluck('id')->all();

        if (empty($ciudades)) {
            $this->command->warn('No hay ciudades. Ejecuta DatosBasicosSeeder primero.');
            return;
        }

        // Crea 120 inmuebles distribuidos
        Inmueble::factory()->count(120)->create();
    }
}
