<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    use HasFactory;

    protected $fillable = [
        'id',
        'ArtCode',
        'stock',
        'precio_compra', 
        'precio_venta',
        'precio_min',
        'precio_max',
        'cambios_pre',
        'almacen_id',
        'cantidad_id',
        'migrado',
        'comentarios',
    ];
}
