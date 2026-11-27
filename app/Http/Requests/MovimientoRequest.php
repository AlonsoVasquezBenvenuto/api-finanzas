<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovimientoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_cuenta' => 'required|exists:cuentas,id_cuenta',
            'id_cuenta_destino' => 'nullable|exists:cuentas,id_cuenta',
            'id_categoria' => 'nullable|exists:categorias,id_categoria',
            'id_presupuesto' => 'nullable|exists:presupuestos,id_presupuesto',
            'tipo' => 'required|string|max:20',
            'monto' => 'required|numeric|min:0.01',
            'tasa_cambio' => 'nullable|numeric',
            'fecha' => 'required|date',
            'descripcion' => 'nullable|string',
            'estado' => 'required|string|max:20',
            'visibilidad' => 'required|string|max:20',
        ];
    }
}