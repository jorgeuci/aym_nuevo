<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    use HasFactory;

    protected $table = 'consultas';

    use HasFactory;

    public function consultas_det(){
        return $this->hasMany('App\Models\Consulta_det','consulta_id');
    }

    public function productos(){
        return $this->belongsTo('App\Models\Producto','producto_id');
    }
}
