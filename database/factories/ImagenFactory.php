<?php

namespace Database\Factories;

use App\Models\Imagen;
use Illuminate\Database\Eloquent\Factories\Factory;

class ImagenFactory extends Factory
{
    protected $model = Imagen::class;

    public function definition(): array
    {
        return [
            'inmueble_id' => null,
            'ruta' => 'inmuebles/demo.jpg',
        ];
    }
}
