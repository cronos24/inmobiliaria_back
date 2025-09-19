<?php

namespace Database\Factories;

use App\Models\Caracteristica;
use App\Models\Ciudad;
use App\Models\Imagen;
use App\Models\Inmueble;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InmuebleFactory extends Factory
{
    protected $model = Inmueble::class;

    public function definition(): array
    {
        $tipo = $this->faker->randomElement(['arriendo','venta']);
        $valorArriendo = $tipo === 'arriendo' ? $this->faker->numberBetween(650000, 5000000) : null;
        $valorVenta    = $tipo === 'venta'    ? $this->faker->numberBetween(90000000, 2000000000) : null;

        return [
            'ciudad_id'         => Ciudad::query()->inRandomOrder()->value('id') ?? Ciudad::factory(),
            'direccion'         => $this->faker->streetAddress(),
            'latitud'           => $this->faker->randomFloat(7, 1.0, 12.0),  // Colombia aprox
            'longitud'          => $this->faker->randomFloat(7, -79.0, -66.0),
            'habitaciones'      => $this->faker->numberBetween(1, 6),
            'banos'             => $this->faker->numberBetween(1, 4),
            'tipo_consignacion' => $tipo,
            'valor_arriendo'    => $valorArriendo,
            'valor_venta'       => $valorVenta,
            'descripcion'       => $this->faker->paragraph(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Inmueble $inmueble) {
            // Adjunta 0-4 características
            $carIds = Caracteristica::query()->inRandomOrder()->limit(rand(0,4))->pluck('id')->all();
            if ($carIds) {
                $inmueble->caracteristicas()->sync($carIds);
            }

            // Crea 1-4 imágenes de ejemplo en storage/public/inmuebles
            $count = rand(1,4);
            for ($i=0; $i<$count; $i++) {
                $filename = 'inmuebles/'.Str::random(20).'.jpg';
                $bytes = $this->descargarImagenEjemplo();
                Storage::disk('public')->put($filename, $bytes);
                Imagen::create(['inmueble_id' => $inmueble->id, 'ruta' => $filename]);
            }
        });
    }

    private function descargarImagenEjemplo(): string
    {
        // Intenta descargar de picsum; si falla, usa un PNG 1x1 base64
        $seed = Str::random(10);
        $url = "https://picsum.photos/seed/{$seed}/800/600";
        try {
            $ctx = stream_context_create(['http' => ['timeout' => 3]]);
            $data = @file_get_contents($url, false, $ctx);
            if ($data !== false) return $data;
        } catch (\Throwable $e) {}

        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAASsJTYQAAAAASUVORK5CYII=');
    }
}
