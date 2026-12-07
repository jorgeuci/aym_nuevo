<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cuota;
use App\Models\Producto;
use App\Models\Funcionario;
use App\Models\Comision_funcionario;
use Carbon\Carbon;
use DateTime;
use DateInterval;
use DatePeriod;
use DB;
use Illuminate\Http\Request;

class InformeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //SQL PARA HALLAR EL PRECIO TOTAL DE CADA INMUEBLE

        Cuota::recalcularSaldos();

        $cuotas = DB::table('cuotas as c')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'c.cliente_id', '=', 'cli.id')
            ->select('v.fact_nro', 'cli.nombre as cliente'
                , 'c.total_cuo as deuda', 'pagos_cuo as pagos', 'saldo_cuo',
                'saldo_ven', 'pagos_ven', 'cli.id as cliente_id','c.moneda','c.cuotas_atr')
            ->where('c.saldo_cuo', '>', 0)
            ->orderby('cli.nombre')
            ->get();

        return view('informe.index', ["cuotas" => $cuotas]);
    }

    public function informe_fec_prev()
    {

        return view('informe.fec_prev');
    }

    public function informe_fec_prev_urb()
    {

        return view('informe.fec_prev_urb');
    }

    public function informe_fec(Request $request)
    {
        //SQL PARA HALLAR EL PRECIO TOTAdate_format()L DE CADA INMUEBLE
        //$fecha_var= date('m-d-Y','10-31-2021');

        if ($request->fec_cal == null) {$fecha_var = date('Y-m-d');} else { $fecha_var = $request->fec_cal;}

        $fecha = DateTime::createFromFormat('Y-m-d', $fecha_var); //(1) aquí se pone el formato que tiene el dato original
        $fec = $fecha->format('Y-m-d'); //(2) aquí el formato final que quieres

        DB::select('CALL sp_update_pagos_fec ("' . $fec . '")');

        //dd($fecha_var);
        $cuotas = DB::table('cuotas as c')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'c.cliente_id', '=', 'cli.id')
            ->select('v.fact_nro as inmueble_id', 'cli.nombre as cliente'
                , 'c.total_cuo as deuda', 'pagos_cuo as pagos', 'saldo_cuo',
                'saldo_ven', 'pagos_ven')
            ->where('c.saldo_cuo', '>', 0)
            ->orderby('cli.nombre')
            ->simplePaginate(5);
        //dd($cuotas);

        $fecha_hoy = Carbon::now('America/Asuncion');
        $cuotasatrasadas = DB::table('cuotas_det as cdet')
            ->join('cuotas as c', 'cdet.cuota_id', '=', 'c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->select('v.fact_nro as inmueble_id',
                DB::raw('count(cdet.cuota_nro) as cuotasAt'))
            ->where('cdet.fec_vto', '<', $fecha_hoy)
            ->where('cdet.estado_cuota', '=', 'P')
            ->where('c.saldo_cuo', '>', 0)
            ->groupby('v.fact_nro')
            ->get();

        return view('informe.index', ["cuotas" => $cuotas, "cuotasatrasadas" => $cuotasatrasadas]);

        //return view('informe.index',["cuotas"=>$cuotas, "pagos"=>$pagos, "cantCuotas"=>$cantCuotas]);
    }
    //BUSCADOR DE CLIENTE
    public function getClienteInforme(Request $request)
    {
        //console.log("llego aca");
        $search = $request->search;

        if ($search == '') {
            $clientes = Cliente::orderby('nombre', 'asc')
                ->select('id', 'nombre')
                ->limit(10)
                ->get();
        } else {
            $search = str_replace(" ", "%", $search);
            $clientes = Cliente::orderby('nombre', 'asc')
                ->select('id', 'nombre', 'apellido', 'num_documento')
                ->where('nombre', 'like', '%' . $search . '%')
            //->orWhere('apellido','like','%'.$search.'%')
                ->orWhere('num_documento', 'like', '%' . $search . '%')
                ->limit(10)
                ->get();
        }

        $response = array();

        foreach ($clientes as $cliente) {
            $response[] = array(
                'id' => $cliente->id,
                'text' => $cliente->nombre . " - " . $cliente->num_documento,
            );
        }
        return response()->json($response);
    }

    //BUSCADOR DE CLIENTE
    public function getProInforme(Request $request)
    {
        //console.log("llego aca");
        $search = $request->search;

        if ($search == '') {
            $productos = Producto::orderby('descripcion', 'asc')
                ->select('id', 'descripcion', 'ArtCode')
                ->limit(10)
                ->get();
        } else {
            $search = str_replace(" ", "%", $search);
            $productos = Producto::orderby('descripcion', 'asc')
                ->select('id', 'descripcion', 'ArtCode')
                ->where('descripcion', 'like', '%' . $search . '%')
            //->orWhere('apellido','like','%'.$search.'%')
                ->orWhere('ArtCode', 'like', '%' . $search . '%')
                ->limit(10)
                ->get();
        }

        $response = array();

        foreach ($productos as $pro) {
            $response[] = array(
                'id' => $pro->id,
                'text' => $pro->descripcion . " - " . $pro->ArtCode,
            );
        }
        return response()->json($response);
    }

    public function pdfResumen()
    {
        Cuota::recalcularSaldos();

        $cuotas_gs = DB::table('cuotas as c')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'c.cliente_id', '=', 'cli.id')
            ->select('v.fact_nro as inmueble_id', 'cli.nombre as cliente'
                , 'c.total_cuo as deuda', 'pagos_cuo as pagos', 'saldo_cuo',
                'saldo_ven', 'pagos_ven')
            ->where('c.saldo_cuo', '>', 0)
            ->orderby('cli.nombre')
            ->get();
        //dd($cuotas);

        $fecha_hoy = Carbon::now('America/Asuncion');
        $cuotasatrasadas_gs = DB::table('cuotas_det as cdet')
            ->join('cuotas as c', 'cdet.cuota_id', '=', 'c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->select('v.fact_nro as inmueble_id',
                DB::raw('count(cdet.cuota_nro) as cuotasAt'))
            ->where('cdet.fec_vto', '<', $fecha_hoy)
            ->where('cdet.estado_cuota', '=', 'P')
            ->where('c.saldo_cuo', '>', 0)
            ->groupby('v.fact_nro')
            ->get();

        $cuotas_us = DB::table('cuotas as c')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'c.cliente_id', '=', 'cli.id')
            ->select('v.fact_nro inmueble_id', 'cli.nombre as cliente'
                , 'c.total_cuo as deuda', 'pagos_cuo as pagos', 'saldo_cuo',
                'saldo_ven', 'pagos_ven')
            ->where('c.saldo_cuo', '>', 0)
            ->orderby('cli.nombre')
            ->get();
        //dd($cuotas);

        $fecha_hoy = Carbon::now('America/Asuncion');
        $cuotasatrasadas_us = DB::table('cuotas_det as cdet')
            ->join('cuotas as c', 'cdet.cuota_id', '=', 'c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->select('v.fact_nro as inmueble_id',
                DB::raw('count(cdet.cuota_nro) as cuotasAt'))
            ->where('cdet.fec_vto', '<', $fecha_hoy)
            ->where('cdet.estado_cuota', '=', 'P')
            ->where('c.saldo_cuo', '>', 0)
            ->groupby('v-fact_nro')
            ->get();

        //return view('informe.resumenInmuebles',["cuotas"=>$cuotas,"cuotasatrasadas"=>$cuotasatrasadas]);
        //dd("Lega hasta aca");
        return $pdf = \PDF::loadView('informe.resumenInmuebles', ["cuotas_gs" => $cuotas_gs, "cuotasatrasadas_gs" => $cuotasatrasadas_gs,
            "cuotas_us" => $cuotas_us, "cuotasatrasadas_us" => $cuotasatrasadas_us])
            ->setPaper('a4', 'landscape')
            ->stream('ResumenInmuebles.pdf');

        //return $pdf = \PDF::loadView('informe.resumenInmuebles', compact('cuotas','cuotasatrasadas'));
        //return view('informe.index',["cuotas"=>$cuotas, "pagos"=>$pagos, "cantCuotas"=>$cantCuotas]);
    }

    public function cajeros($id)
    {
        //dd($resquest);

        if (isset($id)) {
            if ($id == 0) {
                //$cajeros = User::all();
                $cajeros = DB::table('cajeros as c')
                    ->join('users', 'users.id', '=', 'c.user_id')
                    ->join('roles', 'roles.id', '=', 'users.idrol')
                    ->join('sucursales', 'users.idsucursal', '=', 'sucursales.id')
                    ->select('users.id', 'users.name', 'users.email', 'users.num_documento', 'users.direccion',
                        'users.telefono', 'users.condicion', 'users.password', 'users.dob as fecha_nacimiento', 'users.avatar'
                        , 'roles.nombre as rol', 'sucursales.sucursal as sucursal', 'roles.id as idrol', 'sucursales.id as idsucursal', 'c.caja_nro', 'c.user_id', 'c.id')
                //->where('users.name','LIKE','%'.$sql.'%')
                //->orwhere('users.num_documento','LIKE','%'.$sql.'%')
                    ->orderBy('sucursales.id', 'asc')
                    ->get();
            } else {
                //$cajeros = User::whereidsucursal($id)->get();
                $cajeros = DB::table('cajeros as c')
                    ->join('users', 'users.id', '=', 'c.user_id')
                    ->join('roles', 'roles.id', '=', 'users.idrol')
                    ->join('sucursales', 'users.idsucursal', '=', 'sucursales.id')
                    ->select('users.id', 'users.name', 'users.email', 'users.num_documento', 'users.direccion',
                        'users.telefono', 'users.condicion', 'users.password', 'users.dob as fecha_nacimiento', 'users.avatar'
                        , 'roles.nombre as rol', 'sucursales.sucursal as sucursal', 'roles.id as idrol', 'sucursales.id as idsucursal', 'c.caja_nro', 'c.user_id', 'c.id')
                    ->where('users.idsucursal', '=', $id)
                //->orwhere('users.num_documento','LIKE','%'.$sql.'%')
                    ->orderBy('sucursales.id', 'asc')
                    ->get();
            }

            //dd($cajeros);
            return response()->json(
                [
                    'lista' => $cajeros,
                ]
            );
        } else {
            return response()->json(
                [
                    'success' => false,
                ]
            );
        }
    }

    public function clientes($id)
    {
        //dd($resquest);

        if (isset($id)) {
            if ($id == 0) {
                //$cajeros = User::all();
                $clientes = Inmueble::join('cuotas', 'inmuebles.id', '=', 'cuotas.inmueble_id')
                    ->join('cuotas_det', 'cuotas_det.cuota_id', '=', 'cuotas.id')
                    ->join('loteamientos', 'loteamientos.id', '=', 'inmuebles.loteamiento_id')
                    ->join('clientes', 'clientes.id', '=', 'cuotas.cliente_id')
                    ->join('estado_inm', 'inmuebles.estado', '=', 'estado_inm.id')
                    ->select('clientes.id', 'clientes.nombre', 'clientes.num_documento')
                    ->groupBy('clientes.id', 'clientes.nombre', 'clientes.num_documento')
                    ->get();
            } else {
                //$cajeros = User::whereidsucursal($id)->get();
                $clientes = Inmueble::join('cuotas', 'inmuebles.id', '=', 'cuotas.inmueble_id')
                    ->join('cuotas_det', 'cuotas_det.cuota_id', '=', 'cuotas.id')
                    ->join('loteamientos', 'loteamientos.id', '=', 'inmuebles.loteamiento_id')
                    ->join('clientes', 'clientes.id', '=', 'cuotas.cliente_id')
                    ->join('estado_inm', 'inmuebles.estado', '=', 'estado_inm.id')
                    ->select('clientes.id', 'clientes.nombre', 'clientes.num_documento')
                    ->where('loteamientos.id', '=', $id)
                    ->groupBy('clientes.id', 'clientes.nombre', 'clientes.num_documento')
                    ->get();
            }

            //dd($cajeros);
            return response()->json(
                [
                    'lista' => $clientes,
                ]
            );
        } else {
            return response()->json(
                [
                    'success' => false,
                ]
            );
        }
    }

    public function reporteComision(Request $request)
    {        
        $empleados=DB::table('funcionarios')->orderby('id','desc')->get();

        $comisiones = DB::table('comi_funcionarios as c')
            ->join('funcionarios as f', 'c.vendedor_id', '=', 'f.id')
            ->select('c.id','c.fecha','f.nombre','c.comision')
            ->orderby('c.fecha','desc')
            ->get();

        return view('informe.reporteComision',["empleados"=>$empleados,"comisiones"=>$comisiones]);

    }

    public function reporteComisionPDF(Request $request)
    {
        $vendedor_id = $request->vendedor_id;
        $date1 = $request->fecha1;
        $date2 = $request->fecha2;

        $rango_comi = DB::table('comi_param as c')
        ->select('c.id','c.desde','c.hasta','c.porcentaje')
        ->orderby('c.id','asc')
        ->get();

        if($rango_comi->isEmpty())
        {
            return back()->with('msj', 'FAVOR CARGAR LOS RANGOS DE LA COMISION');

        }

        //TRAER EL MENOR VALOR Y EL MAYOR PARA EL RANGO
        $comi_param = DB::table('comi_param as c')
        ->select(DB::raw('min(c.desde) as min_desde'), DB::raw('max(c.hasta) as max_hasta'))
        ->first();
       // dd($comi_param);
        
        $menor_valor = $comi_param->min_desde;
        $mayor_valor = $comi_param->max_hasta;
        //dd($comi_param);
        
        $ventas=DB::table('ventas as v')
        ->join('ventas_det as vdet','v.id','=','vdet.venta_id')
        ->join('clientes as c','c.id','=','v.cliente_id')
        ->select('v.id','v.fact_nro','v.iva5','v.iva10','v.ivaTotal','v.exenta','v.fecha',
        'v.total','v.estado','c.nombre','v.contable','v.nro_recibo','v.moneda',
        DB::raw('0 as comision'))
        ->where('v.vendedor_id','=',$vendedor_id)
        ->whereBetween('v.fecha', [($date1), ($date2)])
        ->whereBetween('v.total', [($menor_valor), ($mayor_valor)])
        ->groupBy('v.id','v.fact_nro','v.iva5','v.iva10','v.ivaTotal','v.exenta','v.fecha',
        'v.total','v.estado','c.nombre','v.contable','v.nro_recibo','v.moneda')
        ->get();        

        foreach($ventas as $ven)
        {
            foreach($rango_comi as $ran)
            {
                if(($ven->total >= $ran->desde) && ($ven->total <= $ran->hasta))
                {
                    $ven->comision = ($ven->total * $ran->porcentaje)/100;
                }
            }
        }
        //dd($ventas);
        $nombreVen = Funcionario::findOrfail($vendedor_id);
        $nombreVen = $nombreVen->nombre;
        //dd($nombreVen);
        
        //dd($ventas);
        return view('informe.reporteComisionVista',["ventas"=>$ventas,"nombreVen"=>$nombreVen,
        "vendedor_id"=>$vendedor_id]);

    }

    public function calcularComision(Request $request)
    {
        
        $empleados=DB::table('funcionarios')->orderby('id','desc')->get();
        
        $vendedor_id = $request->vendedor_id;
        $total_comi = 0;
        $ventas = $request->comision;
        
        $ventas2 = array_filter($ventas, function($v) {
            return $v > 0;
        });
        $ventas2 = array_values($ventas2);
        //dd($ventas2->values()->all());
        for ($i=0; $i < sizeof($ventas2) ; $i++) { 
            $total_comi = $total_comi + str_replace(".", "", $ventas2[$i]);
        }
        
        // $i=0;
        // //dd(($ventas2));
        // while ($i < sizeof($ventas2)) {
        //     $total_comi = $total_comi + str_replace(".", "", $ventas2[$i]);
        //     $i++;
        // }
        
        $nombreVen = Funcionario::findOrfail($vendedor_id);
        $nombreVen = $nombreVen->nombre;
        //dd($total_comi);
        $comisiones = DB::table('comi_funcionarios as c')
            ->join('funcionarios as f', 'c.vendedor_id', '=', 'f.id')
            ->select('*')
            ->orderby('c.fecha','desc')
            ->get();            

        return view('informe.reporteComisionCalculo',["total_comi"=>$total_comi,
        "nombreVen"=>$nombreVen,"vendedor_id"=>$vendedor_id,"empleados"=>$empleados,
        "comisiones"=>$comisiones]);

    }
    public function guardar_comision(Request $request)
    {
        //dd($request);
        $comision= new Comision_funcionario();        
        $comision->vendedor_id = $request->vendedor_id;
        $comision->comision = str_replace(".", "", $request->comision);
        $comision->fecha = $request->fecha;

        $comision->save();

        $comisiones = DB::table('comi_funcionarios as c')
            ->join('funcionarios as f', 'c.vendedor_id', '=', 'f.id')
            ->select('*')
            ->orderby('c.fecha','desc')
            ->get();

        $empleados=DB::table('funcionarios')->orderby('id','desc')->get();
       
        //dd($comisiones);
        //return view('informe.reporteComisionCalculo',["comisiones"=>$comisiones,"empleados"=>$empleados]);
        return view('informe.reporteComision',["empleados"=>$empleados,"comisiones"=>$comisiones]);
    }

    public function reporteDetalle()
    {

        return view('informe.reporteDetalle');

    }

    public function reporteDetallePDF(Request $request)
    {
        //dd($request);
        $date1 = $request->fecha1;
        $date2 = $request->fecha2;
        $cliente = $request->cliente_id;
        //$producto=$request->producto_id;
        //dd($request);
        //Consulta de Inmuebles

        $pagos = DB::table('pagos as p')
            ->join('cuotas as c', 'p.cuota_id', '=', 'c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'c.cliente_id', '=', 'cli.id')
            ->join('users as u', 'u.id', '=', 'p.usuario_id')
            ->select('v.fact_nro as inmueble_id', 'u.name', 'p.fec_pag as fechapago', 'p.cuota as cuota_nro', 'p.cuota_id as cuota_id',
                'p.cuota', 'p.capital as capital', 'p.moratorio', 'p.punitorio', 'p.iva', 'p.total_pag as totalpagado',
                'p.fec_vto', 'u.id as user_id', 'cli.nombre as nombreCliente', 'cli.num_documento', 'total_pagch',
                'total_pagtd', 'total_pagtc', 'total_pagtr', 'total_pagf', 'v.fact_nro', 'v.total as total_fact','v.moneda');
         $pagos = $pagos->where('p.moneda', '=', "GS");
        //VERIFICA SI TRAE CLIENTE
        if (empty($request->cliente_id)) {
            $cliente = null;
        } else {
            $cliente = $request->cliente_id;
            $pagos = $pagos->where('c.cliente_id', '=', $request->cliente_id);

        }
        //dd($facturas);
       
        if ($date1 == null && $date2 == null) {
            //$pagos=$pagos->orderBy('c.cliente_id','asc');
            //
            $pagos = $pagos->orderBy('v.fact_nro', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $pagos = $pagos->get();
            //dd($pagos);->groupby('a.id')

        } else {
            $pagos = $pagos->whereBetween('p.fec_pag', [($date1), ($date2)]);
            //$pagos=$pagos->orderBy('c.cliente_id','asc');
            $pagos = $pagos->orderBy('v.fact_nro', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $pagos = $pagos->get();

        }

        if ($pagos->isEmpty()) {
            $pagos = "Vacio";
        }

        $pagos_dolares = DB::table('pagos as p')
            ->join('cuotas as c', 'p.cuota_id', '=', 'c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'c.cliente_id', '=', 'cli.id')
            ->join('users as u', 'u.id', '=', 'p.usuario_id')
            ->select('v.fact_nro as inmueble_id', 'u.name', 'p.fec_pag as fechapago', 'p.cuota as cuota_nro', 'p.cuota_id as cuota_id',
                'p.cuota', 'p.capital as capital', 'p.moratorio', 'p.punitorio', 'p.iva', 'p.total_pag as totalpagado',
                'p.fec_vto', 'u.id as user_id', 'cli.nombre as nombreCliente', 'cli.num_documento', 'total_pagch',
                'total_pagtd', 'total_pagtc', 'total_pagtr', 'total_pagf', 'v.fact_nro', 'v.total as total_fact','v.moneda');
        $pagos_dolares = $pagos_dolares->where('p.moneda', '=', "USD");
        //VERIFICA SI TRAE CLIENTE
        if (empty($request->cliente_id)) {
            $cliente = null;
        } else {
            $cliente = $request->cliente_id;
            $pagos_dolares = $pagos_dolares->where('c.cliente_id', '=', $request->cliente_id);

        }
        //dd($facturas);
       
        if ($date1 == null && $date2 == null) {
            //$pagos_dolares=$pagos_dolares->orderBy('c.cliente_id','asc');
            //
            $pagos_dolares = $pagos_dolares->orderBy('v.fact_nro', 'asc');
            //$pagos_dolares=$pagos_dolares->orderBy('p.fec_pag','asc');
            $pagos_dolares = $pagos_dolares->get();
            //dd($pagos_dolares);->groupby('a.id')

        } else {
            $pagos_dolares = $pagos_dolares->whereBetween('p.fec_pag', [($date1), ($date2)]);
            //$pagos_dolares=$pagos_dolares->orderBy('c.cliente_id','asc');
            $pagos_dolares = $pagos_dolares->orderBy('v.fact_nro', 'asc');
            //$pagos_dolares=$pagos_dolares->orderBy('p.fec_pag','asc');
            $pagos_dolares = $pagos_dolares->get();

        }

        if ($pagos_dolares->isEmpty()) {
            $pagos_dolares = "Vacio";
        }
        
        return $pdf = \PDF::loadView('informe.reporteDetallePDF', ["date1" => $date1, "date2" => $date2,
            "cliente" => $cliente, "pagos" => $pagos, "pagos_dolares" => $pagos_dolares])
            ->setPaper('a4', 'landscape')
            ->stream('reporteDetallePDF.pdf');
    }

    public function reporteVentaPDF(Request $request)
    {
        //dd($request);
        $date1 = $request->fecha1;
        $date2 = $request->fecha2;
        //$producto=$request->producto_id;
        //dd($request);
        //Consulta de Inmuebles

        $ventas = DB::table('ventas as v')
            ->join('clientes as c', 'c.id', '=', 'v.cliente_id')
            ->select('v.id', 'v.fact_nro', 'v.iva5', 'v.iva10', 'v.exenta', 'v.fecha',
                 'v.estado', 'c.nombre','v.total','v.ivaTotal')
            ->where('v.estado', '=', "0")
             ->where('v.moneda', '=', "GS");

        if ($date1 == null && $date2 == null) {

            $ventas = $ventas->orderBy('v.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $ventas = $ventas->get();
            //dd($pagos);->groupby('a.id')

        } else {
            $ventas = $ventas->whereBetween('v.fecha', [($date1), ($date2)]);
            //$pagos=$pagos->orderBy('c.cliente_id','asc');

            $ventas = $ventas->orderBy('v.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $ventas = $ventas->get();

        }

        if ($ventas->isEmpty()) {
            $ventas = "Vacio";
        }

          $ventas_dolares = DB::table('ventas as v')
            ->join('clientes as c', 'c.id', '=', 'v.cliente_id')
            ->select('v.id', 'v.fact_nro', 'v.iva5', 'v.iva10', 'v.exenta', 'v.fecha',
                 'v.estado', 'c.nombre','v.total','v.ivaTotal')
            ->where('v.estado', '=', "0")
            ->where('v.moneda', '=', "USD");

        if ($date1 == null && $date2 == null) {

            $ventas_dolares = $ventas_dolares->orderBy('v.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $ventas_dolares = $ventas_dolares->get();
            //dd($pagos);->groupby('a.id')

        } else {
            $ventas_dolares = $ventas_dolares->whereBetween('v.fecha', [($date1), ($date2)]);

            $ventas_dolares = $ventas_dolares->orderBy('v.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $ventas_dolares = $ventas_dolares->get();

        }

        if ($ventas_dolares->isEmpty()) {
            $ventas_dolares = "Vacio";
        }

        return $pdf = \PDF::loadView('informe.reporteVentaPDF', ["date1" => $date1, "date2" => $date2,
            "ventas" => $ventas,"ventas_dolares" => $ventas_dolares])
            ->setPaper('a4', 'landscape')
            ->stream('reporteDetallePDF.pdf');
    }

    public function reporteCompraPDF(Request $request)
    {
        //dd($request);
        $date1 = $request->fecha1;
        $date2 = $request->fecha2;
        //$producto=$request->producto_id;
        //dd($request);
        //Consulta de Inmuebles

        $compras = DB::table('compras as com')
            ->join('proveedores as p', 'p.id', '=', 'com.proveedor_id')
            ->select('com.id', 'com.fact_compra', 'com.iva', 'com.fecha',
                'com.total', 'com.estado', 'p.nombre')
            ->where('com.estado', '=', "0");

        if ($date1 == null && $date2 == null) {

            $compras = $compras->orderBy('com.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $compras = $compras->get();
            //dd($pagos);->groupby('a.id')

        } else {
            $compras = $compras->whereBetween('com.fecha', [($date1), ($date2)]);
            //$pagos=$pagos->orderBy('c.cliente_id','asc');
            $compras = $compras->orderBy('com.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $compras = $compras->get();

        }

        if ($compras->isEmpty()) {
            $compras = "Vacio";
        }

        //////////////////////////////////////////////////////////////////////////

        $gastos = DB::table('gastos as com')
            ->join('proveedores as p', 'p.id', '=', 'com.proveedor_id')
            ->select('com.id', 'com.fact_compra', 'com.iva', 'com.fecha',
                'com.total', 'com.estado', 'p.nombre')
            ->where('com.estado', '=', "0");

        if ($date1 == null && $date2 == null) {

            $gastos = $gastos->orderBy('com.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $gastos = $gastos->get();
            //dd($pagos);->groupby('a.id')

        } else {
            $gastos = $gastos->whereBetween('com.fecha', [($date1), ($date2)]);
            //$pagos=$pagos->orderBy('c.cliente_id','asc');
            $gastos = $gastos->orderBy('com.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $gastos = $gastos->get();

        }

        if ($gastos->isEmpty()) {
            $gastos = "Vacio";
        }

        //PAGO DE SALARIOS
        $salarios = DB::table('recibo_funcionarios as s')
        ->join('funcionarios as f', 'f.id', '=', 's.funcionario_id')
        ->select('s.id', 's.nro_recibo', 's.salario_cobrar', 's.fecha_recibo',
        'f.nombre');
        //->where('com.estado', '=', "0");

        if ($date1 == null && $date2 == null) {

            $salarios = $salarios->orderBy('s.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $salarios = $salarios->get();
            //dd($pagos);->groupby('a.id')

        } else {
            $salarios = $salarios->whereBetween('s.fecha_recibo', [($date1), ($date2)]);
            //$pagos=$pagos->orderBy('c.cliente_id','asc');
            $salarios = $salarios->orderBy('s.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $salarios = $salarios->get();

        }

        if ($salarios->isEmpty()) {
            $salarios = "Vacio";
        }
        //dd($salarios);
        $moneda = "GS";
        return $pdf = \PDF::loadView('informe.reporteCompraPDF', ["date1" => $date1, "date2" => $date2,
            "compras" => $compras,"gastos" => $gastos,"salarios" => $salarios])
            ->setPaper('a4', 'landscape')
            ->stream('reporteDetallePDF.pdf');
    }

    public function reporteProductoPDF(Request $request)
    {
        //dd($request);
        $date1 = $request->fecha1;
        $date2 = $request->fecha2;

        $mes1 = Carbon::parse($date1);
        $mes2 = Carbon::parse($date2);
        $mesNombre1 = ($mes1->monthName);
        $mesNombre2 = ($mes2->monthName);
        //dd($mesNombre1 , $mesNombre2);
        // Calcular el total de meses en el rango dado
        $start = new DateTime($date1);
        $end = new DateTime($date2);
        $end->modify('last day of this month');
        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start, $interval, $end);
        $totalMonths = iterator_count($period);

        // Subconsulta para contar los meses con ventas por producto
        $monthlySales = DB::table('ventas as v')
            ->join('ventas_det as vdet', 'v.id', '=', 'vdet.venta_id')
            ->join('productos as p', 'p.id', '=', 'vdet.producto_id')
            ->select('p.ArtCode', DB::raw('YEAR(v.fecha) as year'), DB::raw('MONTH(v.fecha) as month'))
            ->where('v.estado', '=', '0')
            ->whereBetween('v.fecha', [$date1, $date2])
            ->groupBy('p.ArtCode', DB::raw('YEAR(v.fecha)'), DB::raw('MONTH(v.fecha)'))
            ->get();

        // Filtrar productos que tienen ventas en todos los meses del rango
        $filteredProducts = $monthlySales->groupBy('ArtCode')->filter(function ($sales) use ($totalMonths) {
            return count($sales) >= $totalMonths;
        })->keys()->toArray();

        // Consulta final para obtener los productos filtrados
        $ventas = DB::table('ventas as v')
            ->join('ventas_det as vdet', 'v.id', '=', 'vdet.venta_id')
            ->join('productos as p', 'p.id', '=', 'vdet.producto_id')
            ->select('p.ArtCode', 'p.descripcion', DB::raw('sum(vdet.cantidad) as total'))
            ->where('v.estado', '=', '0')
            ->whereIn('p.ArtCode', $filteredProducts)
            ->whereBetween('v.fecha', [$date1, $date2])
            ->groupBy('p.ArtCode', 'p.descripcion')
            ->orderBy('total', 'desc')
            ->get();
        //dd($ventas );

        //$producto=$request->producto_id;
        //dd($request);
        //Consulta de Inmuebles
        // if (($date1 == null) || ($date2 == null)) {
        //     $ventas = DB::table('ventas as v')
        //         ->join('ventas_det as vdet', 'v.id', '=', 'vdet.venta_id')
        //         ->join('productos as p', 'p.id', '=', 'vdet.producto_id')
        //         ->select('p.ArtCode', 'p.descripcion', DB::raw('sum(vdet.cantidad) as total'))
        //         ->where('v.estado', '=', "0")
        //         ->groupBy('p.ArtCode', 'p.descripcion')
        //         ->orderBy('total', 'desc')
        //         ->get();

        // } else {
        //     $ventas = DB::table('ventas as v')
        //         ->join('ventas_det as vdet', 'v.id', '=', 'vdet.venta_id')
        //         ->join('productos as p', 'p.id', '=', 'vdet.producto_id')
        //         ->select('p.ArtCode', 'p.descripcion', DB::raw('sum(vdet.cantidad) as total'))
        //         ->where('v.estado', '=', "0")
        //         ->whereBetween('v.fecha', [$date1, $date2])
        //         ->groupBy('p.ArtCode', 'p.descripcion')
        //         ->orderBy('total', 'desc')
        //         ->get();

        // }

        //dd($ventas);
        if ($ventas->count() < 0) {
            $ventas = "Vacio";
        }

        return $pdf = \PDF::loadView('informe.reporteProductoPDF', ["date1" => $date1, "date2" => $date2,
            "ventas" => $ventas , "mesNombre1" => $mesNombre1 , "mesNombre2" => $mesNombre2])
            ->setPaper('a4', 'portrait')
            ->stream('reporteProductoPDF.pdf');
    }

    public function reporteProductoGSPDF(Request $request)
    {
        //dd($request);
        $date1 = $request->fecha1;
        $date2 = $request->fecha2;

        $mes1 = Carbon::parse($date1);
        $mes2 = Carbon::parse($date2);
        $mesNombre1 = ($mes1->monthName);
        $mesNombre2 = ($mes2->monthName);
        //dd($mesNombre1 , $mesNombre2);
        // Calcular el total de meses en el rango dado
        $start = new DateTime($date1);
        $end = new DateTime($date2);
        $end->modify('last day of this month');
        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start, $interval, $end);
        $totalMonths = iterator_count($period);

        // Subconsulta para contar los meses con ventas por producto
        $monthlySales = DB::table('ventas as v')
            ->join('ventas_det as vdet', 'v.id', '=', 'vdet.venta_id')
            ->join('productos as p', 'p.id', '=', 'vdet.producto_id')
            ->select('p.ArtCode', DB::raw('YEAR(v.fecha) as year'), DB::raw('MONTH(v.fecha) as month'))
            ->where('v.estado', '=', '0')
            ->whereBetween('v.fecha', [$date1, $date2])
            ->groupBy('p.ArtCode', DB::raw('YEAR(v.fecha)'), DB::raw('MONTH(v.fecha)'))
            ->get();

        // Filtrar productos que tienen ventas en todos los meses del rango
        $filteredProducts = $monthlySales->groupBy('ArtCode')->filter(function ($sales) use ($totalMonths) {
            return count($sales) >= $totalMonths;
        })->keys()->toArray();

        // Consulta final para obtener los productos filtrados
        $ventas = DB::table('ventas as v')
        ->join('ventas_det as vdet', 'v.id', '=', 'vdet.venta_id')
        ->join('productos as p', 'p.id', '=', 'vdet.producto_id')
        ->select('p.ArtCode', 'p.descripcion', DB::raw('sum(vdet.cantidad) as cantidad'), 
            DB::raw('sum(vdet.cantidad * vdet.precio) as total'))
        ->where('v.estado', '=', '0')
        ->whereIn('p.ArtCode', $filteredProducts)
        ->whereBetween('v.fecha', [$date1, $date2])
        ->groupBy('p.ArtCode', 'p.descripcion')
        ->orderBy('total', 'desc')
        ->get();
        //$producto=$request->producto_id;
        //dd($request);
        //Consulta de Inmuebles
        // if (($date1 == null) || ($date2 == null)) {
        //     $ventas = DB::table('ventas as v')
        //         ->join('ventas_det as vdet', 'v.id', '=', 'vdet.venta_id')
        //         ->join('productos as p', 'p.id', '=', 'vdet.producto_id')
        //         ->select('p.ArtCode', 'p.descripcion', DB::raw('sum(vdet.cantidad) as cantidad'), 
        //         DB::raw('sum(vdet.cantidad * vdet.precio) as total'))
        //         ->where('v.estado', '=', "0")
        //         ->groupBy('p.ArtCode', 'p.descripcion')
        //         ->orderBy('total', 'desc')
        //         ->get();

        // } else {
        //     $ventas = DB::table('ventas as v')
        //         ->join('ventas_det as vdet', 'v.id', '=', 'vdet.venta_id')
        //         ->join('productos as p', 'p.id', '=', 'vdet.producto_id')
        //         ->select('p.ArtCode', 'p.descripcion', DB::raw('sum(vdet.cantidad) as cantidad'), 
        //         DB::raw('sum(vdet.cantidad * vdet.precio) as total'))                
        //         ->where('v.estado', '=', "0")
        //         ->whereBetween('v.fecha', [$date1, $date2])
        //         ->groupBy('p.ArtCode', 'p.descripcion')
        //         ->orderBy('total', 'desc')
        //         ->get();

        // }

        //dd($ventas);
        if ($ventas->count() < 0) {
            $ventas = "Vacio";
        }

        return $pdf = \PDF::loadView('informe.reporteProductoGSPDF', ["date1" => $date1, "date2" => $date2,
            "ventas" => $ventas , "mesNombre1" => $mesNombre1 , "mesNombre2" => $mesNombre2])
            ->setPaper('a4', 'portrait')
            ->stream('reporteProductoGSPDF.pdf');
    }

    public function reporteCreditoPDF(Request $request)
    {
        //dd($request);
        $date1 = $request->fecha1;
        $date2 = $request->fecha2;
        $tipo = $request->tipo_fac;

        $cuotas = DB::table('cuotas as c')
            ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'cli.id', '=', 'c.cliente_id')
            ->leftjoin('pagos as p','cdet.cuota_id','=','p.cuota_id')
            ->select('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda',
             DB::raw('sum(total_cuota) as total'),
             DB::raw('sum(p.capital) as total_pag'))
            ->where('cdet.estado_cuota', '=', "P")
            ->where('c.moneda', '=', "GS");

        if ($date1 == null && $date2 == null) {

            if($tipo==2){
                $cuotas = $cuotas->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda');
                $cuotas = $cuotas->orderBy('c.id', 'desc');
                $cuotas = $cuotas->get();
            }
            else{
                $cuotas = $cuotas->where('v.tipo_factura', '=', $tipo);
                $cuotas = $cuotas->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda');
                $cuotas = $cuotas->orderBy('c.id', 'desc');
                $cuotas = $cuotas->get();
            }

        } else {  
            if ($tipo==2){     
                $cuotas = $cuotas->whereBetween('cdet.fec_vto', [($date1), ($date2)]);
                $cuotas = $cuotas->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda');
                $cuotas = $cuotas->orderBy('c.id', 'desc');
                $cuotas = $cuotas->get();
            }
            else{
                $cuotas = $cuotas->where('v.tipo_factura', '=', $tipo);  
                $cuotas = $cuotas->whereBetween('cdet.fec_vto', [($date1), ($date2)]);
                $cuotas = $cuotas->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda');
                $cuotas = $cuotas->orderBy('c.id', 'desc');
                $cuotas = $cuotas->get();
            }
            
        }

        //dd($cuotas);
        if ($cuotas->isEmpty()) {
            $cuotas = "Vacio";
        }
        if($tipo==2){
            $titulo_fac="Todas las facturas";
        }if($tipo==1){
            $titulo_fac="Crédito";
        }if($tipo==0){
            $titulo_fac="Contado";
        }

          $cuotas_dolares = DB::table('cuotas as c')
            ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'cli.id', '=', 'c.cliente_id')
            ->leftjoin('pagos as p','cdet.cuota_id','=','p.cuota_id')
            ->select('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda',
             DB::raw('sum(total_cuota) as total'),
             DB::raw('sum(p.capital) as total_pag'))
            ->where('cdet.estado_cuota', '=', "P")
            ->where('c.moneda', '=', "USD");

        if ($date1 == null && $date2 == null) {

            if($tipo==2){
                $cuotas_dolares = $cuotas_dolares->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda');
                $cuotas_dolares = $cuotas_dolares->orderBy('c.id', 'desc');
                $cuotas_dolares = $cuotas_dolares->get();
            }
            else{
                $cuotas_dolares = $cuotas_dolares->where('v.tipo_factura', '=', $tipo);
                $cuotas_dolares = $cuotas_dolares->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda');
                $cuotas_dolares = $cuotas_dolares->orderBy('c.id', 'desc');
                $cuotas_dolares = $cuotas_dolares->get();
            }

        } else {  
            if ($tipo==2){     
                $cuotas_dolares = $cuotas_dolares->whereBetween('cdet.fec_vto', [($date1), ($date2)]);
                $cuotas_dolares = $cuotas_dolares->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda');
                $cuotas_dolares = $cuotas_dolares->orderBy('c.id', 'desc');
                $cuotas_dolares = $cuotas_dolares->get();
            }
            else{
                $cuotas_dolares = $cuotas_dolares->where('v.tipo_factura', '=', $tipo);  
                $cuotas_dolares = $cuotas_dolares->whereBetween('cdet.fec_vto', [($date1), ($date2)]);
                $cuotas_dolares = $cuotas_dolares->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda');
                $cuotas_dolares = $cuotas_dolares->orderBy('c.id', 'desc');
                $cuotas_dolares = $cuotas_dolares->get();
            }
            
        }

        //dd($cuotas_dolares);
        if ($cuotas_dolares->isEmpty()) {
            $cuotas_dolares = "Vacio";
        }
        if($tipo==2){
            $titulo_fac="Todas las facturas";
        }if($tipo==1){
            $titulo_fac="Crédito";
        }if($tipo==0){
            $titulo_fac="Contado";
        }

        //dd($pagos);
        //$moneda = "GS";
        return $pdf = \PDF::loadView('informe.reporteCreditoPDF', ["date1" => $date1, "date2" => $date2,
            "cuotas" => $cuotas,"titulo_fac"=>$titulo_fac,"cuotas_dolares"=>$cuotas_dolares])
            ->setPaper('a4', 'landscape')
            ->stream('reporteDetallePDF.pdf');
    }

    public function calculoMensual(Request $request)
    {
        return view('informe.calculos');
    }

    public function controlStock(Request $request)
    {
        $productos=DB::table('productos as p')
        ->select('*')
        ->get();

        for($i = 0; $i < sizeof($productos); $i++)
        {
            $compras = DB::table('compras as c')
            ->join('compras_det as cdet','c.id','=','cdet.compra_id')
            ->select(DB::raw('SUM(cdet.cantidad) as cantidad'))
            ->where('c.estado','=',0)
            ->where('c.fecha','>=',$productos[$i]->fecha_stock)
            ->where('cdet.producto_id','=',$productos[$i]->id)
            ->get();
            
            $compras = isset($compras[0]->cantidad) ? $compras[0]->cantidad : 0;

            $ventas = DB::table('ventas as c')
            ->join('ventas_det as cdet','c.id','=','cdet.venta_id')
            ->select(DB::raw('SUM(cdet.cantidad) as cantidad'))
            ->where('c.estado','=',0)
            ->where('c.fecha','>=',$productos[$i]->fecha_stock)
            ->where('cdet.producto_id','=',$productos[$i]->id)
            ->get();
            
            $ventas = isset($ventas[0]->cantidad) ? $ventas[0]->cantidad : 0;

            $producto=Producto::findOrfail($productos[$i]->id);

            $producto->compras = $compras;
            $producto->ventas = $ventas;                    
            $producto->saldo_pro = $producto->stock_inicial + $compras - $ventas;
            $producto->save();
        }

        $product=DB::table('productos as p')
        ->select('*')
        ->where((DB::raw('p.stock-p.saldo_pro')),'!=',0)
        ->get();
        //dd($product);
        return view('informe.stock',["product"=>$product]);
        
    }

    public function reporteIvaPDF(Request $request)
    {
        //dd($request);
        $date1 = $request->fecha1;
        $date2 = $request->fecha2;

        $compras = DB::table('compras as com')
            ->join('proveedores as p', 'p.id', '=', 'com.proveedor_id')
            ->select('com.id', 'com.fact_compra', 'com.iva', 'com.fecha',
                'com.total', 'com.estado', 'p.nombre')
            ->where('com.estado', '=', "0")
            ->where('com.contable', '=', "1");

        if ($date1 == null && $date2 == null) {

            $compras = $compras->orderBy('com.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $compras = $compras->get();
            //dd($pagos);->groupby('a.id')

        } else {
            $compras = $compras->whereBetween('com.fecha', [($date1), ($date2)]);
            //$pagos=$pagos->orderBy('c.cliente_id','asc');
            $compras = $compras->orderBy('com.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $compras = $compras->get();

        }

        if ($compras->isEmpty()) {
            $compras = "Vacio";
        }

        //////////////////////////////////////////////////////////////////////////

        $gastos = DB::table('gastos as com')
            ->join('proveedores as p', 'p.id', '=', 'com.proveedor_id')
            ->select('com.id', 'com.fact_compra', 'com.iva', 'com.fecha',
                'com.total', 'com.estado', 'p.nombre')
            ->where('com.estado', '=', "0")
            ->where('com.contable', '=', "1");

        if ($date1 == null && $date2 == null) {

            $gastos = $gastos->orderBy('com.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $gastos = $gastos->get();
            //dd($pagos);->groupby('a.id')

        } else {
            $gastos = $gastos->whereBetween('com.fecha', [($date1), ($date2)]);
            //$pagos=$pagos->orderBy('c.cliente_id','asc');
            $gastos = $gastos->orderBy('com.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $gastos = $gastos->get();

        }

        if ($gastos->isEmpty()) {
            $gastos = "Vacio";
        }

        $ventas = DB::table('ventas as v')
        ->join('clientes as c', 'c.id', '=', 'v.cliente_id')
        ->select('v.id', 'v.fact_nro', 'v.iva5', 'v.iva10', 'v.exenta', 'v.fecha',
                 'v.estado', 'c.nombre',DB::raw('sum(v.total * dolar) as total'),
                 DB::raw('sum(v.ivaTotal * dolar) as ivaTotal'))
        ->where('v.estado', '=', "0")
        ->where('v.contable', '=', "1");

        if ($date1 == null && $date2 == null) {

            $ventas = $ventas->orderBy('v.id', 'asc');
            $ventas = $ventas->groupby('v.id', 'v.fact_nro', 'v.iva5', 'v.iva10', 'v.exenta', 'v.fecha',
                 'v.estado', 'c.nombre');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $ventas = $ventas->get();
            //dd($pagos);->groupby('a.id')

        } else {
            $ventas = $ventas->whereBetween('v.fecha', [($date1), ($date2)]);
            $ventas = $ventas->groupby('v.id', 'v.fact_nro', 'v.iva5', 'v.iva10', 'v.exenta', 'v.fecha',
                 'v.estado', 'c.nombre');
            $ventas = $ventas->orderBy('v.id', 'asc');
            //$pagos=$pagos->orderBy('p.fec_pag','asc');
            $ventas = $ventas->get();

        }

        if ($ventas->isEmpty()) {
            $ventas = "Vacio";
        }

        // //PAGO DE SALARIOS
        // $salarios = DB::table('recibo_funcionarios as s')
        // ->join('funcionarios as f', 'f.id', '=', 's.funcionario_id')
        // ->select('s.id', 's.nro_recibo', 's.salario_cobrar', 's.fecha_recibo',
        // 'f.nombre');
        // //->where('com.estado', '=', "0");

        // if ($date1 == null && $date2 == null) {

        //     $salarios = $salarios->orderBy('s.id', 'asc');
        //     //$pagos=$pagos->orderBy('p.fec_pag','asc');
        //     $salarios = $salarios->get();
        //     //dd($pagos);->groupby('a.id')

        // } else {
        //     $salarios = $salarios->whereBetween('s.fecha_recibo', [($date1), ($date2)]);
        //     //$pagos=$pagos->orderBy('c.cliente_id','asc');
        //     $salarios = $salarios->orderBy('s.id', 'asc');
        //     //$pagos=$pagos->orderBy('p.fec_pag','asc');
        //     $salarios = $salarios->get();

        // }

        // if ($salarios->isEmpty()) {
        $salarios = "Vacio";
        // }
        //dd($salarios);
        $moneda = "GS";
        return $pdf = \PDF::loadView('informe.reporteIvaPDF', ["date1" => $date1, "date2" => $date2,
            "compras" => $compras,"gastos" => $gastos,"ventas" => $ventas,"salarios" => $salarios])
            ->setPaper('a4', 'landscape')
            ->stream('reporteIvaPDF.pdf');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

}