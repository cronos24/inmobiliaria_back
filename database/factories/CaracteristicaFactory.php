<?php

namespace Database\Factories;

use App\Models\Caracteristica;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CaracteristicaFactory extends Factory
{
    protected $model = Caracteristica::class;

    public function definition(): array
    {
        $nombre = ucfirst($this->faker->unique()->word());
        return [
            'nombre' => $nombre,
            'slug'   => Str::slug($nombre),
        ];
    }
}
