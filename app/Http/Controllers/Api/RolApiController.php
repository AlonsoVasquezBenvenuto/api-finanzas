<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RolResource;
use App\Models\Rol;
use Illuminate\Http\Request;

class RolApiController extends Controller
{
    public function index()
    {
        return RolResource::collection(Rol::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100|unique:rol,nombre',
            'description' => 'required|string',
        ]);
        return new RolResource(Rol::create($data));
    }

    public function show(Rol $rol)
    {
        return new RolResource($rol);
    }

    public function update(Request $request, Rol $rol)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|string|max:100|unique:rol,nombre,' . $rol->rol_id . ',rol_id',
            'description' => 'sometimes|string',
        ]);
        $rol->update($data);
        return new RolResource($rol);
    }

    public function destroy(Rol $rol)
    {
        $rol->delete();
        return response()->json(['message' => 'Rol eliminado'], 200);
    }
}