<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RolApiController;
use App\Http\Controllers\Api\UsuarioApiController;
use App\Http\Controllers\Api\CuentaApiController;
use App\Http\Controllers\Api\MetodoPagoApiController;
use App\Http\Controllers\Api\CategoriaApiController;
use App\Http\Controllers\Api\PresupuestoApiController;
use App\Http\Controllers\Api\PresupuestoItemApiController;
use App\Http\Controllers\Api\MovimientoApiController;

Route::name('api.')->group(function () {
    Route::apiResource('roles', RolApiController::class);
    Route::apiResource('usuarios', UsuarioApiController::class);
    Route::apiResource('cuentas', CuentaApiController::class);
    Route::apiResource('metodos-pago', MetodoPagoApiController::class);
    Route::apiResource('categorias', CategoriaApiController::class);
    Route::apiResource('presupuestos', PresupuestoApiController::class);
    Route::apiResource('presupuesto-items', PresupuestoItemApiController::class);
    Route::apiResource('movimientos', MovimientoApiController::class);
});