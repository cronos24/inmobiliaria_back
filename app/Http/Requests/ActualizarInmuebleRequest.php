<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarInmuebleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'ciudad_id' => 'sometimes|exists:ciudades,id',
            'direccion' => 'sometimes|string|max:255',
            'habitaciones' => 'sometimes|integer|min:0',
            'banos' => 'sometimes|integer|min:0',
            'tipo_consignacion' => 'sometimes|in:arriendo,venta',
            'valor_arriendo' => 'nullable|integer|min:0',
            'valor_venta' => 'nullable|integer|min:0',
            'descripcion' => 'nullable|string',
            'caracteristicas' => 'array',
            'caracteristicas.*' => 'integer|exists:caracteristicas,id',
            'imagenes' => 'array',
            'imagenes.*' => 'file|image|max:4096',
            'eliminar_imagenes' => 'array',
            'eliminar_imagenes.*' => 'integer|exists:imagenes,id'
        ];
    }
}
