<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::firstOrCreate(
            ['email' => 'agente1@demo.com'],
            ['nombre'=>'Agente 1','password'=>Hash::make('agent123'),'rol'=>'agente']
        );
        Usuario::firstOrCreate(
            ['email' => 'agente2@demo.com'],
            ['nombre'=>'Agente 2','password'=>Hash::make('agent123'),'rol'=>'agente']
        );
        Usuario::factory()->count(5)->create(); // agentes/visitantes aleatorios
    }
}
