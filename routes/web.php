<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\PresupuestoItemController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\ReportesController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::resource('categorias', CategoriaController::class);
Route::resource('roles', RolController::class)->parameters(['roles' => 'rol']);
Route::resource('usuarios', UsuarioController::class);
Route::resource('cuentas', CuentaController::class);
Route::resource('presupuestos', PresupuestoController::class);
Route::resource('movimientos', MovimientoController::class);
Route::resource('presupuesto-items', PresupuestoItemController::class);
Route::resource('reportes', ReportesController::class);

Route::get('auditorias', [AuditoriaController::class, 'index'])->name('auditorias.index');
Route::get('historiales', [HistorialController::class, 'index'])->name('historials.index');