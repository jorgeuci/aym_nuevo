<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cuota extends Model
{
    protected $table = 'cuotas';

    use HasFactory;

    /**
     * Recalcula los saldos de todas las cuotas en una sola pasada.
     * Equivale a sp_update_pagos() sin subconsultas correlacionadas.
     */
    public static function recalcularSaldos()
    {
        DB::statement("
            UPDATE cuotas c
            LEFT JOIN (SELECT cuota_id, SUM(capital) s FROM cuotas_det GROUP BY cuota_id) t ON t.cuota_id = c.id
            LEFT JOIN (SELECT cuota_id, SUM(capital) s FROM pagos GROUP BY cuota_id) p ON p.cuota_id = c.id
            LEFT JOIN (SELECT cuota_id, SUM(capital) s FROM cuotas_det
                       WHERE estado_cuota = 'P' AND fec_vto < CURDATE() GROUP BY cuota_id) v ON v.cuota_id = c.id
            LEFT JOIN (SELECT cd.cuota_id, SUM(p.capital) s FROM pagos p
                       JOIN cuotas_det cd ON p.cuota_id = cd.cuota_id AND p.cuota = cd.cuota_nro
                       WHERE cd.estado_cuota = 'P' AND cd.fec_vto = CURDATE() GROUP BY cd.cuota_id) pv ON pv.cuota_id = c.id
            SET c.total_cuo = COALESCE(t.s, 0),
                c.pagos_cuo = COALESCE(p.s, 0),
                c.saldo_cuo = COALESCE(t.s, 0) - COALESCE(p.s, 0),
                c.saldo_ven = v.s,
                c.pagos_ven = pv.s
        ");
    }

    public function cuotas_det(){
        return $this->hasMany('App\Models\Cuota_det','cuota_id');
    }

    public function inmuebles(){
        return $this->belongsTo('App\Models\Inmueble','inmueble_id');
    }

    public function cliente(){
        return $this->belongsTo('App\Models\Cliente','cliente_id');
    }
}
