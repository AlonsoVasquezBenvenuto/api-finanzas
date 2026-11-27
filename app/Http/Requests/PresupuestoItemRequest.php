<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PresupuestoItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_presupuesto' => 'required|exists:presupuestos,id_presupuesto',
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'monto_asignado' => 'required|numeric|min:0',
            'monto_ejecutado' => 'required|numeric|min:0',
        ];
    }
}