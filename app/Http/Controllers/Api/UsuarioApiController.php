<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioApiController extends Controller
{
    public function index()
    {
        return UsuarioResource::collection(Usuario::with('rol')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rol_id' => 'required|exists:rol,rol_id',
            'nombre' => 'required|string|max:150',
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|string|min:8',
            'estado' => 'required|string|max:20',
        ]);
        $data['password'] = Hash::make($data['password']);
        return new UsuarioResource(Usuario::create($data));
    }

    public function show(Usuario $usuario)
    {
        return new UsuarioResource($usuario->load('rol'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $data = $request->validate([
            'rol_id' => 'sometimes|exists:rol,rol_id',
            'nombre' => 'sometimes|string|max:150',
            'email' => 'sometimes|email|unique:usuarios,email,' . $usuario->id_usuario . ',id_usuario',
            'password' => 'sometimes|string|min:8',
            'estado' => 'sometimes|string|max:20',
        ]);
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $usuario->update($data);
        return new UsuarioResource($usuario);
    }

    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        return response()->json(['message' => 'Usuario eliminado'], 200);
    }
}