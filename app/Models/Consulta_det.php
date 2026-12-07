<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consulta_det extends Model
{
    protected $table = 'consultas_det';

    use HasFactory;

    public function consulta(){
        return $this->belongsTo('App\Models\consulta','consulta_id');
    }
}
