<?php

namespace Database\Seeders;

use App\Models\Caracteristica;
use App\Models\Ciudad;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatosBasicosSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Bogotá','Medellín','Cali','Barranquilla','Bucaramanga','Cartagena','Pereira','Manizales','Ibagué','Cúcuta'] as $c) {
            Ciudad::firstOrCreate(['nombre'=>$c]);
        }

        $base = [
            ['nombre'=>'Piscina','slug'=>'piscina'],
            ['nombre'=>'Ascensor','slug'=>'ascensor'],
            ['nombre'=>'Parqueadero','slug'=>'parqueadero'],
            ['nombre'=>'Parqueadero Comunal','slug'=>'parqueadero-comunal'],
            ['nombre'=>'Zonas Verdes','slug'=>'zonas-verdes'],
            ['nombre'=>'Portería 24h','slug'=>'porteria-24h'],
        ];
        foreach ($base as $b) {
            Caracteristica::firstOrCreate(['slug'=>$b['slug']], $b);
        }

        Usuario::firstOrCreate(
            ['email'=>'admin@demo.com'],
            ['nombre'=>'Admin','password'=>Hash::make('secret123'),'rol'=>'admin']
        );
    }
}
