<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CuentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'nombre' => 'required|string|max:150',
            'tipo' => 'required|string|max:30',
            'moneda' => 'required|string|max:3',
            'saldo_inicial' => 'required|numeric',
            'visibilidad' => 'required|string|max:20',
            'estado' => 'required|string|max:20',
        ];
    }
}