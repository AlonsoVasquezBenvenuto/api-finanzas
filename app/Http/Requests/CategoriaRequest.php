<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_usuario' => 'nullable|exists:usuarios,id_usuario',
            'id_categoria_padre' => 'nullable|exists:categorias,id_categoria',
            'nombre' => 'required|string|max:150',
            'tipo' => 'required|string|max:20',
            'visibilidad' => 'required|string|max:20',
        ];
    }
}