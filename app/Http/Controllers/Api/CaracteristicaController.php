<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Caracteristica;

class CaracteristicaController extends Controller
{
    public function index() {
        return Caracteristica::orderBy('nombre')->get(['id','nombre','slug']);
    }
}
