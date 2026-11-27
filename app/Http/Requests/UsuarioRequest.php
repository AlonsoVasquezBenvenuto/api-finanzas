<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuario = $this->route('usuario');
        $id = $usuario ? $usuario->id_usuario : null;

        return [
            'rol_id' => 'required|exists:rol,rol_id',
            'nombre' => 'required|string|max:150',
            'email' => 'required|email|unique:usuarios,email,' . $id . ',id_usuario',
            'password' => $this->isMethod('post') ? 'required|string|min:8' : 'nullable|string|min:8',
            'estado' => 'required|string|max:20',
        ];
    }
}