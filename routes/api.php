<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CaracteristicaController;
use App\Http\Controllers\Api\CiudadController;
use App\Http\Controllers\Api\InmuebleController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('registrar',[AuthController::class,'registrar']);
    Route::post('login',[AuthController::class,'login']);
    Route::middleware('auth:api')->group(function () {
        Route::get('yo',[AuthController::class,'yo']);
        Route::post('refrescar',[AuthController::class,'refrescar']);
        Route::post('salir',[AuthController::class,'salir']);
    });
});

Route::get('ciudades',[CiudadController::class,'index']);
Route::get('caracteristicas',[CaracteristicaController::class,'index']);

Route::get('inmuebles',[InmuebleController::class,'index']);
Route::get('inmuebles/{inmueble}',[InmuebleController::class,'show']);

Route::middleware('auth:api')->group(function () {
    Route::post('inmuebles',[InmuebleController::class,'store']);
    Route::post('inmuebles/{inmueble}',[InmuebleController::class,'update']);
    Route::delete('inmuebles/{inmueble}',[InmuebleController::class,'destroy']);
});
