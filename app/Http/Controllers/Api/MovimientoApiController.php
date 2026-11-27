<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MovimientoResource;
use App\Models\Movimiento;
use Illuminate\Http\Request;

class MovimientoApiController extends Controller
{
    public function index()
    {
        return MovimientoResource::collection(Movimiento::with(['usuario', 'cuenta', 'categoria'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_cuenta' => 'required|exists:cuentas,id_cuenta',
            'tipo' => 'required|string|max:20',
            'monto' => 'required|numeric|min:0.01',
            'fecha' => 'required|date',
            'estado' => 'required|string|max:20',
            'visibilidad' => 'required|string|max:20',
        ]);
        return new MovimientoResource(Movimiento::create($data));
    }

    public function show(Movimiento $movimiento)
    {
        return new MovimientoResource($movimiento->load(['usuario', 'cuenta', 'categoria']));
    }

    public function update(Request $request, Movimiento $movimiento)
    {
        $data = $request->validate([
            'tipo' => 'sometimes|string|max:20',
            'monto' => 'sometimes|numeric|min:0.01',
            'fecha' => 'sometimes|date',
            'estado' => 'sometimes|string|max:20',
            'visibilidad' => 'sometimes|string|max:20',
        ]);
        $movimiento->update($data);
        return new MovimientoResource($movimiento);
    }

    public function destroy(Movimiento $movimiento)
    {
        $movimiento->delete();
        return response()->json(['message' => 'Movimiento eliminado'], 200);
    }
}