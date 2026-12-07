<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use DB;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Redirect;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $fecha_hoy = Carbon::now('America/Asuncion');
        $fecha_hoy = $fecha_hoy->format('Y-m-d');

        $dolar = DB::table('cotizaciones')
        ->select('valVenta')
        ->where('fecha','=',$fecha_hoy)
        ->first();
        //dd($cotizacion);
        if($dolar==null)
        {
             $dolar=DB::table('cotizaciones as c')
            //->join('empresas','clientes.idempresa','=','empresas.id')
            ->select('c.id','c.moneda','c.valCompra','c.valVenta','c.fecha','c.estado')
            ->orderBy('c.fecha','desc')
            ->get();
             //return view('cotizacion.index',["cotizaciones"=>$cotizaciones])->with('msj', 'FAVOR CARGAR LA COTIZACIÓN DEL DÍA');
            return Redirect::to("cotizacion")->with('msj', 'FAVOR CARGAR LA COTIZACIÓN DEL DÍA');
        }
        
        if (view()->exists($request->path())) {
            $cheques_emitidos=DB::table('cheques_emitido as ch')
            ->join('bancos as b','b.id','=','ch.banco_id')
            ->join('clientes as c','c.id','=','ch.librador_id')
            //->join('clientes as c2','c2.id','=','ch.endosante_id')
            ->join('tipo_cheques as tc','tc.id','=','ch.tipo_cheque')
            ->join('users as u','u.id','=','ch.user_id')
            ->select('ch.id','ch.nro_cheque','b.descripcion as banco','c.nombre as librador',
            'ch.importe_cheque','ch.fec_venc','ch.estado as estado',
            'tc.id as tipo_cheque_id','tc.tipo_cheque',
            'u.name as usuario','ch.cuenta_corriente')
            ->where('ch.estado','=',1)
            ->orderBy('ch.fec_venc','asc')
            ->get();

            $total_cheques_emitidos = DB::table('cheques_emitido as ch')
            ->select('ch.importe_cheque', 'ch.fec_venc', 'ch.estado as estado')
            ->where('ch.estado', '=', 1)
            ->orderBy('ch.fec_venc', 'asc')
            ->get();

            // Calcular la suma total
            $suma_total_cheques_emitidos = $total_cheques_emitidos->sum('importe_cheque');

            $mes_actual = Carbon::now()->month;


            $cheques_emitidos_mes_actual = DB::table('cheques_emitido as ch')
                ->select('ch.importe_cheque', 'ch.fec_venc', 'ch.estado as estado')
                ->where('ch.estado', '=', 1)
                ->whereYear('ch.fec_venc', now()->year)
                ->whereMonth('ch.fec_venc', now()->month)
                ->orderBy('ch.fec_venc', 'asc')
                ->get();

            // Calcular la suma total
            $suma_total_cheques_emitidos_mes_actual = $cheques_emitidos_mes_actual->sum('importe_cheque');

            $cheques_recibidos=DB::table('cheques as ch')
            ->join('bancos as b','b.id','=','ch.banco_id')
            ->join('clientes as c','c.id','=','ch.librador_id')
            ->join('clientes as c2','c2.id','=','ch.endosante_id')
            ->join('tipo_cheques as tc','tc.id','=','ch.tipo_cheque')
            ->join('users as u','u.id','=','ch.user_id')
            ->select('ch.id','ch.nro_cheque','b.descripcion as banco','c.nombre as librador',
            'ch.importe_cheque','ch.fec_venc','c2.nombre as endosante','ch.estado as estado',
            'tc.id as tipo_cheque_id','tc.tipo_cheque',
            'u.name as usuario','ch.cuenta_corriente')
            ->where('ch.estado','=',1)
            ->orderBy('ch.fec_venc','asc')
            ->get();
            
            $total_cheques_recibidos = DB::table('cheques as ch')
            ->select('ch.importe_cheque', 'ch.fec_venc')
            ->where('ch.estado', '=', 1)
            ->orderBy('ch.fec_venc', 'asc')
            ->get();

            // Calcular la suma total
            $suma_total = $total_cheques_recibidos->sum('importe_cheque');

            $mes_actual = Carbon::now()->month;

            $total_cheques_mes_actual = DB::table('cheques as ch')
                ->select('ch.importe_cheque', 'ch.fec_venc')
                ->where('ch.estado', '=', 1)
                ->whereYear('ch.fec_venc', now()->year)
                ->whereMonth('ch.fec_venc', now()->month)
                ->orderBy('ch.fec_venc', 'asc')
                ->get();

            // Calcular la suma total
            $suma_total_mes_actual = $total_cheques_mes_actual->sum('importe_cheque');
            //dd($suma_total_mes_actual);
            // $cheques_recibidos=DB::table('cheques as ch')
            // ->select('ch.importe_cheque','ch.fec_venc')
            // ->where('ch.estado','=',1)
            // ->orderBy('ch.fec_venc','asc')
            // ->get();

            $now = Carbon::now();

            // $date1 = Carbon::now();
            // $date2 = "2015-02-16";
            // $diff = $date1->diffInDays($date2);
            //DB::select("CALL sp_update_pagos()");
            //dd( $diff);
            //FACTURAS PENDIENTES DE COBRO POR CAJA
            $cuotas_pagar = DB::table('cuotas as c')
            ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
            ->join('clientes as cli','cli.id','=','c.cliente_id')
            //->join('ventas as v','v.id','=','c.factura_id')
            ->select('c.id','c.cliente_id','c.precio_inm as total','c.pagos_cuo as pagado','c.saldo_cuo as saldo',
            'cli.nombre as nombre','cdet.fec_vto as fecha','c.factura')
            ->where('cdet.estado_cuota','=',"P")
            ->orderby('c.factura','asc')
            ->get();

            //FACTURAS A CREDITO GS
            $credito_gs = DB::table('cuotas as c')
            ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'cli.id', '=', 'c.cliente_id')
            ->leftjoin('pagos as p','cdet.cuota_id','=','p.cuota_id')
            ->select('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda',
             DB::raw('sum(total_cuota) as total'),
             DB::raw('sum(p.capital) as total_pag'),
             DB::raw('0 as fecha_pago'))
            ->where('cdet.estado_cuota', '=', "P")
            ->where('c.moneda', '=', "GS")
            ->where('v.tipo_factura', '=', 1)
            ->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda')
            ->orderBy('c.id', 'desc')
            ->get();

            foreach($credito_gs as $cg)
            {
                $sumaFecha = Carbon::parse($cg->fec_vto)->addMonth();
                error_log("fecha vieja: ".$cg->fec_vto);
                error_log("fecha nueva: ".$sumaFecha);
                $cg->fecha_pago = $sumaFecha->format('Y-m-d');;
            }
            //dd($credito_gs);
             //FACTURAS A CREDITO US
            $credito_us = DB::table('cuotas as c')
            ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'cli.id', '=', 'c.cliente_id')
            ->leftjoin('pagos as p','cdet.cuota_id','=','p.cuota_id')
            ->select('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda',
             DB::raw('sum(total_cuota) as total'),
             DB::raw('sum(p.capital) as total_pag'),
             DB::raw('0 as fecha_pago'))
            ->where('cdet.estado_cuota', '=', "P")
            ->where('c.moneda', '!=', "GS")
            ->where('v.tipo_factura', '=', 1)
            ->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda')
            ->orderBy('c.id', 'desc')
            ->get();

            foreach($credito_us as $cu)
            {
                $sumaFecha = Carbon::parse($cu->fec_vto)->addMonth();
                error_log("fecha vieja: ".$cu->fec_vto);
                error_log("fecha nueva: ".$sumaFecha);
                $cu->fecha_pago = $sumaFecha->format('Y-m-d');;
            }

            //TOTALES DE COMPRA Y VENTA
             $fecha_iva = DB::table('iva_param as i')
            ->select('i.fecha_ini','i.fecha_fin')
            ->first();

            $ventas_iva = DB::table('ventas as v')
            ->select(DB::raw('sum(v.total * dolar) as total_venta'))
            ->where('v.estado', '=', "0")
            ->where('v.fact_nro', '>', "0")
            //->where('v.moneda', '=', "GS")
            ->whereBetween('v.fecha', [$fecha_iva->fecha_ini, $fecha_iva->fecha_fin])
            ->first();

            isset($ventas_iva->total_venta) ? $total_venta = $ventas_iva->total_venta : $total_venta = 0;
           
            $compras = DB::table('compras as c')
            ->select(DB::raw('sum(c.total) as total_compra'))
            ->where('c.estado', '=', "0")
            ->where('c.contable', '=', "1")
            ->whereBetween('c.fecha', [$fecha_iva->fecha_ini, $fecha_iva->fecha_fin])
            ->first();

            isset($compras->total_compra) ? $total_compra = $compras->total_compra : $total_compra = 0;

            $gastos = DB::table('gastos as g')
            ->select(DB::raw('sum(g.total) as total_gasto'))
            ->where('g.estado', '=', "0")
            ->where('g.contable', '=', "1")
            ->whereBetween('g.fecha', [$fecha_iva->fecha_ini, $fecha_iva->fecha_fin])
            ->first();

            isset($gastos->total_gasto) ? $total_gasto = $gastos->total_gasto : $total_gasto = 0;

            $total_compra_gasto = $total_compra + $total_gasto;
            $saldoFactura = $total_compra_gasto - $total_venta;
            
            $nombre_mes_actual = Carbon::now()->monthName;

            return view($request->path(),["cheques_recibidos"=>$cheques_recibidos,
            "cheques_emitidos"=>$cheques_emitidos,"cuotas_pagar"=>$cuotas_pagar,"now"=>$now,
            "credito_gs"=>$credito_gs,"credito_us"=>$credito_us,"total_venta"=>$total_venta,
            "total_compra_gasto"=>$total_compra_gasto,"saldoFactura"=>$saldoFactura,
            "suma_total"=>$suma_total,"suma_total_mes_actual"=>$suma_total_mes_actual,
            "suma_total_cheques_emitidos"=>$suma_total_cheques_emitidos,"suma_total_cheques_emitidos_mes_actual"=>$suma_total_cheques_emitidos_mes_actual,
            "nombre_mes_actual"=>$nombre_mes_actual]);
        }
        return abort(404);
    }

    public function root()
    {
        $fecha_hoy = Carbon::now('America/Asuncion');
        $fecha_hoy = $fecha_hoy->format('Y-m-d');

        $dolar = DB::table('cotizaciones')
        ->select('valVenta')
        ->where('fecha','=',$fecha_hoy)
        ->first();
        //dd($cotizacion);
        if($dolar==null)
        {
             $dolar=DB::table('cotizaciones as c')
            //->join('empresas','clientes.idempresa','=','empresas.id')
            ->select('c.id','c.moneda','c.valCompra','c.valVenta','c.fecha','c.estado')
            ->orderBy('c.fecha','desc')
            ->get();
             //return view('cotizacion.index',["cotizaciones"=>$cotizaciones])->with('msj', 'FAVOR CARGAR LA COTIZACIÓN DEL DÍA');
            return Redirect::to("cotizacion")->with('msj', 'FAVOR CARGAR LA COTIZACIÓN DEL DÍA');
        }

         $cheques_emitidos=DB::table('cheques_emitido as ch')
            ->join('bancos as b','b.id','=','ch.banco_id')
            ->join('clientes as c','c.id','=','ch.librador_id')
            //->join('clientes as c2','c2.id','=','ch.endosante_id')
            ->join('tipo_cheques as tc','tc.id','=','ch.tipo_cheque')
            ->join('users as u','u.id','=','ch.user_id')
            ->select('ch.id','ch.nro_cheque','b.descripcion as banco','c.nombre as librador',
            'ch.importe_cheque','ch.fec_venc','ch.estado as estado',
            'tc.id as tipo_cheque_id','tc.tipo_cheque',
            'u.name as usuario','ch.cuenta_corriente')
            ->where('ch.estado','=',1)
            ->orderBy('ch.fec_venc','asc')
            ->get();

            $total_cheques_emitidos = DB::table('cheques_emitido as ch')
            ->select('ch.importe_cheque', 'ch.fec_venc', 'ch.estado as estado')
            ->where('ch.estado', '=', 1)
            ->orderBy('ch.fec_venc', 'asc')
            ->get();

            // Calcular la suma total
            $suma_total_cheques_emitidos = $total_cheques_emitidos->sum('importe_cheque');

            $mes_actual = Carbon::now()->month;

            $cheques_emitidos_mes_actual = DB::table('cheques_emitido as ch')
                ->select('ch.importe_cheque', 'ch.fec_venc', 'ch.estado as estado')
                ->where('ch.estado', '=', 1)
                ->whereYear('ch.fec_venc', now()->year)
                ->whereMonth('ch.fec_venc', now()->month)
                ->orderBy('ch.fec_venc', 'asc')
                ->get();

            // Calcular la suma total
            $suma_total_cheques_emitidos_mes_actual = $cheques_emitidos_mes_actual->sum('importe_cheque');
            
            $cheques_recibidos=DB::table('cheques as ch')
            ->join('bancos as b','b.id','=','ch.banco_id')
            ->join('clientes as c','c.id','=','ch.librador_id')
            ->join('clientes as c2','c2.id','=','ch.endosante_id')
            ->join('tipo_cheques as tc','tc.id','=','ch.tipo_cheque')
            ->join('users as u','u.id','=','ch.user_id')
            ->select('ch.id','ch.nro_cheque','b.descripcion as banco','c.nombre as librador',
            'ch.importe_cheque','ch.fec_venc','c2.nombre as endosante','ch.estado as estado',
            'tc.id as tipo_cheque_id','tc.tipo_cheque',
            'u.name as usuario','ch.cuenta_corriente')
            ->where('ch.estado','=',1)
            ->orderBy('ch.fec_venc','asc')
            ->get();

            $total_cheques_recibidos = DB::table('cheques as ch')
            ->select('ch.importe_cheque', 'ch.fec_venc')
            ->where('ch.estado', '=', 1)
            ->orderBy('ch.fec_venc', 'asc')
            ->get();

            // Calcular la suma total
            $suma_total = $total_cheques_recibidos->sum('importe_cheque');

            $mes_actual = Carbon::now()->month;

            $total_cheques_mes_actual = DB::table('cheques as ch')
                ->select('ch.importe_cheque', 'ch.fec_venc')
                ->where('ch.estado', '=', 1)
                ->whereYear('ch.fec_venc', now()->year)
                ->whereMonth('ch.fec_venc', now()->month)
                ->orderBy('ch.fec_venc', 'asc')
                ->get();

            // Calcular la suma total
            $suma_total_mes_actual = $total_cheques_mes_actual->sum('importe_cheque');
            //DB::select("CALL sp_update_pagos()");
            $now = Carbon::now();

             //FACTURAS PENDIENTES DE COBRO POR CAJA
            $cuotas_pagar = DB::table('cuotas as c')
            ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
            ->join('clientes as cli','cli.id','=','c.cliente_id')
            //->join('ventas as v','v.id','=','c.factura_id')
            ->select('c.id','c.cliente_id','c.precio_inm as total','c.pagos_cuo as pagado','c.saldo_cuo as saldo',
            'cli.nombre as nombre','cdet.fec_vto as fecha','c.factura')
            ->where('cdet.estado_cuota','=',"P")
            ->orderby('c.factura','asc')
            ->get();

              //FACTURAS A CREDITO GS
            $credito_gs = DB::table('cuotas as c')
            ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'cli.id', '=', 'c.cliente_id')
            ->leftjoin('pagos as p','cdet.cuota_id','=','p.cuota_id')
            ->select('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda',
             DB::raw('sum(total_cuota) as total'),
             DB::raw('sum(p.capital) as total_pag'),
             DB::raw('0 as fecha_pago'))
            ->where('cdet.estado_cuota', '=', "P")
            ->where('c.moneda', '=', "GS")
            ->where('v.tipo_factura', '=', 1)
            ->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda')
            ->orderBy('c.id', 'desc')
            ->get();

            foreach($credito_gs as $cg)
            {
                $sumaFecha = Carbon::parse($cg->fec_vto)->addMonth();
                error_log("fecha vieja: ".$cg->fec_vto);
                error_log("fecha nueva: ".$sumaFecha);
                $cg->fecha_pago = $sumaFecha->format('Y-m-d');;
            }

             //FACTURAS A CREDITO GS
            $credito_us = DB::table('cuotas as c')
            ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
            ->join('ventas as v', 'c.factura_id', '=', 'v.id')
            ->join('clientes as cli', 'cli.id', '=', 'c.cliente_id')
            ->leftjoin('pagos as p','cdet.cuota_id','=','p.cuota_id')
            ->select('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda',
             DB::raw('sum(total_cuota) as total'),
             DB::raw('sum(p.capital) as total_pag'),
             DB::raw('0 as fecha_pago'))
            ->where('cdet.estado_cuota', '=', "P")
            ->where('c.moneda', '!=', "GS")
            ->where('v.tipo_factura', '=', 1)
            ->groupby('c.id', 'c.factura','cdet.fec_vto','cdet.total_cuota', 'cdet.estado_cuota', 'cli.nombre','c.moneda')
            ->orderBy('c.id', 'desc')
            ->get();

            foreach($credito_us as $cu)
            {
                $sumaFecha = Carbon::parse($cu->fec_vto)->addMonth();
                error_log("fecha vieja: ".$cu->fec_vto);
                error_log("fecha nueva: ".$sumaFecha);
                $cu->fecha_pago = $sumaFecha->format('Y-m-d');;
            }

            //TOTALES DE COMPRA Y VENTA
             $fecha_iva = DB::table('iva_param as i')
            ->select('i.fecha_ini','i.fecha_fin')
            ->first();

            $ventas_iva = DB::table('ventas as v')
            ->select(DB::raw('sum(v.total * dolar) as total_venta'))
            ->where('v.estado', '=', "0")
            ->where('v.fact_nro', '>', "0")
            //->where('v.moneda', '=', "GS")
            ->whereBetween('v.fecha', [$fecha_iva->fecha_ini, $fecha_iva->fecha_fin])
            ->first();

            isset($ventas_iva->total_venta) ? $total_venta = $ventas_iva->total_venta : $total_venta = 0;
           
            $compras = DB::table('compras as c')
            ->select(DB::raw('sum(c.total) as total_compra'))
            ->where('c.estado', '=', "0")
            ->where('c.contable', '=', "1")
            ->whereBetween('c.fecha', [$fecha_iva->fecha_ini, $fecha_iva->fecha_fin])
            ->first();

            isset($compras->total_compra) ? $total_compra = $compras->total_compra : $total_compra = 0;

            $gastos = DB::table('gastos as g')
            ->select(DB::raw('sum(g.total) as total_gasto'))
            ->where('g.estado', '=', "0")
            ->where('g.contable', '=', "1")
            ->whereBetween('g.fecha', [$fecha_iva->fecha_ini, $fecha_iva->fecha_fin])
            ->first();

            isset($gastos->total_gasto) ? $total_gasto = $gastos->total_gasto : $total_gasto = 0;

            $total_compra_gasto = $total_compra + $total_gasto;
            $saldoFactura = $total_compra_gasto - $total_venta;

            $nombre_mes_actual = Carbon::now()->monthName;

        return view('index',["cheques_recibidos"=>$cheques_recibidos,
            "cheques_emitidos"=>$cheques_emitidos,"now"=>$now,"cuotas_pagar"=>$cuotas_pagar,
            "credito_gs"=>$credito_gs,"credito_us"=>$credito_us,"total_venta"=>$total_venta,
            "total_compra_gasto"=>$total_compra_gasto,"saldoFactura"=>$saldoFactura,
            "suma_total"=>$suma_total,"suma_total_mes_actual"=>$suma_total_mes_actual,
            "suma_total_cheques_emitidos"=>$suma_total_cheques_emitidos,"suma_total_cheques_emitidos_mes_actual"=>$suma_total_cheques_emitidos_mes_actual,
            "nombre_mes_actual"=>$nombre_mes_actual]);
    }

    /*Language Translation*/
    public function lang($locale)
    {
        if ($locale) {
            App::setLocale($locale);
            Session::put('lang', $locale);
            Session::save();
            return redirect()->back()->with('locale', $locale);
        } else {
            return redirect()->back();
        }
    }

    public function updateProfile(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'dob' => ['required', 'date', 'before:today'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
        ]);

        $user = User::find($id);
        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->dob = date('Y-m-d', strtotime($request->get('dob')));

        if ($request->file('avatar')) {
            $avatar = $request->file('avatar');
            $avatarName = time() . '.' . $avatar->getClientOriginalExtension();
            $avatarPath = public_path('/images/');
            $avatar->move($avatarPath, $avatarName);
            if (file_exists(public_path($user->avatar))) {
                unlink(public_path($user->avatar));
            }
            $user->avatar = '/images/' . $avatarName;
        }
        $user->update();
        if ($user) {
            Session::flash('message', 'User Details Updated successfully!');
            Session::flash('alert-class', 'alert-success');
            return response()->json([
                'isSuccess' => true,
                'Message' => "User Details Updated successfully!"
            ], 200); // Status code here
        } else {
            Session::flash('message', 'Something went wrong!');
            Session::flash('alert-class', 'alert-danger');
            return response()->json([
                'isSuccess' => true,
                'Message' => "Something went wrong!"
            ], 200); // Status code here
        }
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (!(Hash::check($request->get('current_password'), Auth::user()->password))) {
            return response()->json([
                'isSuccess' => false,
                'Message' => "Your Current password does not matches with the password you provided. Please try again."
            ], 200); // Status code 
        } else {
            $user = User::find($id);
            $user->password = Hash::make($request->get('password'));
            $user->update();
            if ($user) {
                Session::flash('message', 'Password updated successfully!');
                Session::flash('alert-class', 'alert-success');
                return response()->json([
                    'isSuccess' => true,
                    'Message' => "Password updated successfully!"
                ], 200); // Status code here
            } else {
                Session::flash('message', 'Something went wrong!');
                Session::flash('alert-class', 'alert-danger');
                return response()->json([
                    'isSuccess' => true,
                    'Message' => "Something went wrong!"
                ], 200); // Status code here
            }
        }
    }
}