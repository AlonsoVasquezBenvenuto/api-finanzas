<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CuentaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_cuenta' => $this->id_cuenta,
            'id_usuario' => $this->id_usuario,
            'usuario' => new UsuarioResource($this->whenLoaded('usuario')),
            'nombre' => $this->nombre,
            'tipo' => $this->tipo,
            'moneda' => $this->moneda,
            'saldo_inicial' => (float) $this->saldo_inicial,
            'saldo_actual' => (float) $this->saldo_actual,
            'visibilidad' => $this->visibilidad,
            'estado' => $this->estado,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}