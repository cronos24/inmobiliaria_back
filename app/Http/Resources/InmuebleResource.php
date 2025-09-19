<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InmuebleResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'ciudad' => $this->ciudad->nombre,
            'ciudad_id' => $this->ciudad_id,
            'direccion' => $this->direccion,
            'habitaciones' => $this->habitaciones,
            'banos' => $this->banos,
            'tipo_consignacion' => $this->tipo_consignacion,
            'valor_arriendo' => $this->valor_arriendo,
            'valor_venta' => $this->valor_venta,
            'imagenes' => $this->imagenes->map(fn($i) => asset('storage/' . $i->ruta))->values(),
            'caracteristicas' => $this->caracteristicas->map(fn($c) => ['id' => $c->id, 'nombre' => $c->nombre, 'slug' => $c->slug])->values(),
        ];
    }
}
