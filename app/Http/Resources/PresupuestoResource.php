<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PresupuestoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_presupuesto' => $this->id_presupuesto,
            'id_usuario' => $this->id_usuario,
            'usuario' => new UsuarioResource($this->whenLoaded('usuario')),
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'monto_total' => (float) $this->monto_total,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'estado' => $this->estado,
            'visibilidad' => $this->visibilidad,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}