<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ciudad;

class CiudadController extends Controller
{
    public function index()
    {
        return Ciudad::orderBy('nombre')->get(['id', 'nombre']);
    }
}
