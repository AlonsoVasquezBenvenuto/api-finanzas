<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReporteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_reporte_guardado' => $this->id_reporte_guardado,
            'id_usuario' => $this->id_usuario,
            'usuario' => new UsuarioResource($this->whenLoaded('usuario')),
            'nombre' => $this->nombre,
            'tipo' => $this->tipo,
            'parametros' => $this->parametros,
            'visibilidad' => $this->visibilidad,
            'created_at' => $this->created_at,
        ];
    }
}