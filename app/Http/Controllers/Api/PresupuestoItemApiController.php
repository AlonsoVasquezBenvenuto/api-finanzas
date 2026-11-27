<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PresupuestoItemResource;
use App\Models\PresupuestoItem;
use Illuminate\Http\Request;

class PresupuestoItemApiController extends Controller
{
    public function index()
    {
        return PresupuestoItemResource::collection(PresupuestoItem::with(['presupuesto', 'categoria'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_presupuesto' => 'required|exists:presupuestos,id_presupuesto',
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'monto_asignado' => 'required|numeric',
            'monto_ejecutado' => 'required|numeric',
        ]);
        return new PresupuestoItemResource(PresupuestoItem::create($data));
    }

    public function show(PresupuestoItem $presupuestoItem)
    {
        return new PresupuestoItemResource($presupuestoItem->load(['presupuesto', 'categoria']));
    }

    public function update(Request $request, PresupuestoItem $presupuestoItem)
    {
        $data = $request->validate([
            'monto_asignado' => 'sometimes|numeric',
            'monto_ejecutado' => 'sometimes|numeric',
        ]);
        $presupuestoItem->update($data);
        return new PresupuestoItemResource($presupuestoItem);
    }

    public function destroy(PresupuestoItem $presupuestoItem)
    {
        $presupuestoItem->delete();
        return response()->json(['message' => 'Ítem eliminado'], 200);
    }
}