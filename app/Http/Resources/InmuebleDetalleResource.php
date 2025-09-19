<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InmuebleDetalleResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'ciudad' => [
                'id' => $this->ciudad_id,
                'nombre' => $this->ciudad->nombre
            ],
            'direccion' => $this->direccion,
            'coordenadas' => [
                'latitud' => $this->latitud,
                'longitud' => $this->longitud
            ],
            'habitaciones' => $this->habitaciones,
            'banos' => $this->banos,
            'tipo_consignacion' => $this->tipo_consignacion,
            'valor_arriendo' => $this->valor_arriendo,
            'valor_venta' => $this->valor_venta,
            'descripcion' => $this->descripcion,
            'imagenes' => $this->imagenes->map(fn($i) => asset('storage/' . $i->ruta))->values(),
            'caracteristicas' => $this->caracteristicas->map(fn($c) => ['id' => $c->id, 'nombre' => $c->nombre, 'slug' => $c->slug])->values(),
            'creado' => $this->created_at,
            'actualizado' => $this->updated_at
        ];
    }
}
