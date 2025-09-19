<?php

namespace App\Policies;

use App\Models\Inmueble;
use App\Models\Usuario;

class InmueblePolicy
{
    public function viewAny(?Usuario $user): bool
    {
        return true;
    }
    public function view(?Usuario $user, Inmueble $inmueble): bool
    {
        return true;
    }
    public function create(Usuario $user): bool
    {
        return in_array($user->rol, ['admin', 'agente']);
    }
    public function update(Usuario $user, Inmueble $inmueble): bool
    {
        return in_array($user->rol, ['admin', 'agente']);
    }
    public function delete(Usuario $user, Inmueble $inmueble): bool
    {
        return in_array($user->rol, ['admin']);
    }
}
