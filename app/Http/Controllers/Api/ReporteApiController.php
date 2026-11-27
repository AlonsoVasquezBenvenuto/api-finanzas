<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReporteResource;
use App\Models\Reporte;
use Illuminate\Http\Request;

class ReporteApiController extends Controller
{
    public function index()
    {
        return ReporteResource::collection(Reporte::with('usuario')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'nombre' => 'required|string|max:150',
            'tipo' => 'required|string|max:50',
            'parametros' => 'required|string',
            'visibilidad' => 'required|string|max:20',
        ]);
        return new ReporteResource(Reporte::create($data));
    }

    public function show(Reporte $reporte)
    {
        return new ReporteResource($reporte->load('usuario'));
    }

    public function update(Request $request, Reporte $reporte)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|max:150',
            'tipo' => 'sometimes|string|max:50',
            'parametros' => 'sometimes|string',
            'visibilidad' => 'sometimes|string|max:20',
        ]);
        $reporte->update($data);
        return new ReporteResource($reporte);
    }

    public function destroy(Reporte $reporte)
    {
        $reporte->delete();
        return response()->json(['message' => 'Reporte eliminado'], 200);
    }
}