<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_categoria' => $this->id_categoria,
            'id_usuario' => $this->id_usuario,
            'id_categoria_padre' => $this->id_categoria_padre,
            'nombre' => $this->nombre,
            'tipo' => $this->tipo,
            'visibilidad' => $this->visibilidad,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}