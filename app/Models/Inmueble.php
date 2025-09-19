<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inmueble extends Model
{
    use HasFactory;

    protected $table = 'inmuebles';
    protected $fillable = [
        'ciudad_id',
        'direccion',
        'latitud',
        'longitud',
        'habitaciones',
        'banos',
        'tipo_consignacion',
        'valor_arriendo',
        'valor_venta',
        'descripcion'
    ];

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class);
    }
    public function imagenes()
    {
        return $this->hasMany(Imagen::class);
    }
    public function caracteristicas()
    {
        return $this->belongsToMany(Caracteristica::class, 'caracteristica_inmueble');
    }
}
