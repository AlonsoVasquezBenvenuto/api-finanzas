<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CuentaResource;
use App\Models\Cuenta;
use Illuminate\Http\Request;

class CuentaApiController extends Controller
{
    public function index()
    {
        return CuentaResource::collection(Cuenta::with('usuario')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'nombre' => 'required|string|max:150',
            'tipo' => 'required|string|max:30',
            'moneda' => 'required|string|max:3',
            'saldo_inicial' => 'required|numeric',
            'visibilidad' => 'required|string|max:20',
            'estado' => 'required|string|max:20',
        ]);
        $data['saldo_actual'] = $data['saldo_inicial'];
        $cuenta = Cuenta::create($data);
        return new CuentaResource($cuenta);
    }

    public function show(Cuenta $cuenta)
    {
        return new CuentaResource($cuenta->load('usuario'));
    }

    public function update(Request $request, Cuenta $cuenta)
    {
        $data = $request->validate([
            'id_usuario' => 'sometimes|exists:usuarios,id_usuario',
            'nombre' => 'sometimes|string|max:150',
            'tipo' => 'sometimes|string|max:30',
            'moneda' => 'sometimes|string|max:3',
            'saldo_inicial' => 'sometimes|numeric',
            'visibilidad' => 'sometimes|string|max:20',
            'estado' => 'sometimes|string|max:20',
        ]);
        $cuenta->update($data);
        return new CuentaResource($cuenta);
    }

    public function destroy(Cuenta $cuenta)
    {
        $cuenta->delete();
        return response()->json(['message' => 'Cuenta eliminada'], 200);
    }
}