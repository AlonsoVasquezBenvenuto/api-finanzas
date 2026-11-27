<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PresupuestoResource;
use App\Models\Presupuesto;
use Illuminate\Http\Request;

class PresupuestoApiController extends Controller
{
    public function index()
    {
        return PresupuestoResource::collection(Presupuesto::with('usuario')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'monto_total' => 'required|numeric',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|string|max:20',
            'visibilidad' => 'required|string|max:20',
        ]);
        return new PresupuestoResource(Presupuesto::create($data));
    }

    public function show(Presupuesto $presupuesto)
    {
        return new PresupuestoResource($presupuesto->load('usuario'));
    }

    public function update(Request $request, Presupuesto $presupuesto)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|max:150',
            'descripcion' => 'nullable|string',
            'monto_total' => 'sometimes|numeric',
            'fecha_inicio' => 'sometimes|date',
            'fecha_fin' => 'sometimes|date|after_or_equal:fecha_inicio',
            'estado' => 'sometimes|string|max:20',
            'visibilidad' => 'sometimes|string|max:20',
        ]);
        $presupuesto->update($data);
        return new PresupuestoResource($presupuesto);
    }

    public function destroy(Presupuesto $presupuesto)
    {
        $presupuesto->delete();
        return response()->json(['message' => 'Presupuesto eliminado'], 200);
    }
}