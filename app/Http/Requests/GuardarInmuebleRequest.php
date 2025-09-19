<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarInmuebleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'ciudad_id' => 'required|exists:ciudades,id',
            'direccion' => 'required|string|max:255',
            'habitaciones' => 'required|integer|min:0',
            'banos' => 'required|integer|min:0',
            'tipo_consignacion' => 'required|in:arriendo,venta',
            'valor_arriendo' => 'nullable|integer|min:0',
            'valor_venta' => 'nullable|integer|min:0',
            'descripcion' => 'nullable|string',
            'caracteristicas' => 'array',
            'caracteristicas.*' => 'integer|exists:caracteristicas,id',
            'imagenes' => 'array',
            'imagenes.*' => 'file|image|max:4096'
        ];
    }
}
