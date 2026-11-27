<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rol = $this->route('rol');
        $id = $rol ? $rol->rol_id : null;

        return [
            'nombre' => 'required|string|max:100|unique:rol,nombre,' . $id . ',rol_id',
            'description' => 'required|string|max:255',
        ];
    }
}