<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PresupuestoItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_presupuesto_item' => $this->id_presupuesto_item,
            'id_presupuesto' => $this->id_presupuesto,
            'presupuesto' => new PresupuestoResource($this->whenLoaded('presupuesto')),
            'id_categoria' => $this->id_categoria,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'monto_asignado' => (float) $this->monto_asignado,
            'monto_ejecutado' => (float) $this->monto_ejecutado,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}