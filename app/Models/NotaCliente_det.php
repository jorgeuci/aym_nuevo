<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotaCliente_det extends Model
{
    protected $table = 'notacliente_det';

    use HasFactory;

    public function compra(){
        return $this->belongsTo('App\Models\notacliente','notacliente_id');
    }
}
