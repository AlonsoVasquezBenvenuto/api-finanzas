<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovimientoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_movimiento' => $this->id_movimiento,
            'id_usuario' => $this->id_usuario,
            'usuario' => new UsuarioResource($this->whenLoaded('usuario')),
            'id_cuenta' => $this->id_cuenta,
            'cuenta' => new CuentaResource($this->whenLoaded('cuenta')),
            'id_cuenta_destino' => $this->id_cuenta_destino,
            'id_categoria' => $this->id_categoria,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'id_presupuesto' => $this->id_presupuesto,
            'tipo' => $this->tipo,
            'monto' => (float) $this->monto,
            'tasa_cambio' => $this->tasa_cambio ? (float) $this->tasa_cambio : null,
            'fecha' => $this->fecha,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
            'visibilidad' => $this->visibilidad,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}