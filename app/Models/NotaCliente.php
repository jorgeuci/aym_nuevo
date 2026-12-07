<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotaCliente extends Model
{
    use HasFactory;

    protected $table = 'nota_cliente';

    use HasFactory;

    public function notacliente_det(){
        return $this->hasMany('App\Models\NotaCliente_det','notacliente_id');
    }

    public function productos(){
        return $this->belongsTo('App\Models\Producto','producto_id');
    }

    public function clientes(){
        return $this->belongsTo('App\Models\Cliente','cliente_id');
    }
}
