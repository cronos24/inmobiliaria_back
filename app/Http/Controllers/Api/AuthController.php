<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function registrar(Request $request) {
        $data = $request->validate([
            'nombre'=>'required|string|max:120',
            'email'=>'required|email|unique:usuarios,email',
            'password'=>'required|string|min:6',
            'rol'=>'in:admin,agente,visitante'
        ]);

        $user = Usuario::create([
            'nombre'=>$data['nombre'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
            'rol'=>$data['rol'] ?? 'agente'
        ]);

        $token = JWTAuth::fromUser($user);
        return response()->json(['token'=>$token,'usuario'=>$user]);
    }

    public function login(Request $request) {
        $cred = $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if (! $token = JWTAuth::attempt($cred)) {
            return response()->json(['message'=>'Credenciales inválidas'], 401);
        }

        return response()->json(['token'=>$token,'usuario'=>JWTAuth::user()]);
    }

    public function yo() {
        return response()->json(JWTAuth::user());
    }

    public function refrescar() {
        $nuevo = JWTAuth::refresh(JWTAuth::getToken());
        return response()->json(['token'=>$nuevo]);
    }

    public function salir() {
        JWTAuth::invalidate(JWTAuth::getToken());
        return response()->json(['ok'=>true]);
    }
}
