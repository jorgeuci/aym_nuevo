<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Caja;
use App\Models\Cliente;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Precio_historico;
use App\Models\Factura;
use App\Models\Venta_det;
use App\Models\Cuota;
use App\Models\Cuota_det;
use App\Models\User;
use App\Models\Pago;
use App\Models\Recibo_Paramorden;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\NumerosEnLetras;
use DateTime;
use DB;
use PDF;

class FacturaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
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

        if($request){
        
            $sql=trim($request->get('buscarTexto'));
            $ventas=DB::table('ventas as v')
            ->join('ventas_det as vdet','v.id','=','vdet.venta_id')
            ->join('clientes as c','c.id','=','v.cliente_id')
            ->join('users as u','u.id','=','v.user_id')
             ->select('v.id','v.fact_nro','v.iva5','v.iva10','v.ivaTotal','v.exenta','v.fecha',
             'v.total','v.estado','c.nombre','v.contable','v.nro_recibo','v.moneda')
            ->where('v.fact_nro','LIKE','%'.$sql.'%')
            ->orwhere('c.nombre','LIKE','%'.$sql.'%')
            ->orwhere('v.nro_recibo','LIKE','%'.$sql.'%')
            ->orderBy('v.id','desc')
            ->groupBy('v.id','v.fact_nro','v.iva5','v.iva10','v.ivaTotal','v.exenta','v.fecha',
            'v.total','v.estado','c.nombre','v.contable','v.nro_recibo','v.moneda')
            ->paginate(10);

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

            $funcionario_id = DB::table('funcionarios as f')
            ->select('id')
            ->where('f.user_id', '=', auth()->user()->id)
            ->first(); 
            //dd($funcionario_id);
            if(!$funcionario_id)
                $funcionario_id = 0;
            else
                $funcionario_id = $funcionario_id->id;
            
            // Si $fecha_hoy ya es una cadena de texto en el formato 'Y-m-d', no necesitas formatearla
            $fecha_actual = $fecha_hoy;

            $mes_actual = date('m', strtotime($fecha_actual));
            $año_actual = date('Y', strtotime($fecha_actual));

            // dd($funcionario_id);

            $ventas_personales = DB::table('ventas as v')
            ->select(DB::raw('sum(v.total * dolar) as total_venta'))
            ->where('v.estado', '=', "0")
            ->where('v.vendedor_id', '=', $funcionario_id)
            ->whereMonth('v.fecha', '=', $mes_actual)
            ->whereYear('v.fecha', '=', $año_actual)
            ->first();

            $ventas_por_vendedor = DB::table('ventas as v')
            ->join('funcionarios as f','f.id','=','v.vendedor_id')
            ->join('users as u','f.user_id','=','u.id')            
            ->select('u.id','v.vendedor_id','u.name as nombre', DB::raw('sum(v.total * dolar) as total_venta'))
            ->where('v.estado', '=', "0")
            ->whereMonth('v.fecha', '=', $mes_actual)
            ->whereYear('v.fecha', '=', $año_actual)
            ->groupBy('v.vendedor_id','u.name','u.id')
            ->orderBy('u.id','asc')
            ->get();

            //dd($ventas_por_vendedor);
            if(!$ventas_personales->total_venta)
            {
                $ventas_personales->total_venta = 0;
            }
            //dd($ventas_personales);
            //isset($ventas_personales->total_venta) ? $total_venta = $ventas_personales->total_venta : $total_venta = 0;
            $nombreUser = auth()->user()->name;
            return view('factura.index',["ventas_personales"=>$ventas_personales,"ventas"=>$ventas,
            "total_venta"=>$total_venta,"total_venta"=>$total_venta,"nombreUser"=>$nombreUser,
            "total_compra_gasto"=>$total_compra_gasto,"saldoFactura"=>$saldoFactura,"ventas_por_vendedor"=>$ventas_por_vendedor,
            "buscarTexto"=>$sql]);
            
           //return $compras;
        }
    }

    public function create(){
 
        /*listar las clientes en ventana modal*/
        $clientes=DB::table('clientes')->get();

        $empleados=DB::table('funcionarios')->orderby('id','desc')->get();
       
        /*listar los productos en ventana modal*/
        $productos=DB::table('productos as p')
        ->select(DB::raw('CONCAT(p.ArtCode," ",p.descripcion) AS producto'),'p.id')
        ->get(); 

        $nro_factura = DB::table('ventas as v')
        ->select('v.fact_nro as fact_nro')
        ->where('v.estado','=',0)
        ->where('v.contable','=',1)
        ->orderby('v.id','desc')
        ->limit(1)
        ->get();
        //dd($nro_factura);

        return view('factura.create',["clientes"=>$clientes,"productos"=>$productos,
        "nro_factura"=>$nro_factura,"empleados"=>$empleados]);

   }

   public function createDolar()
   {
 
    //dd("viene");
        /*listar las clientes en ventana modal*/
        $clientes=DB::table('clientes')->get();

        $empleados=DB::table('funcionarios')->orderby('id','desc')->get();
       
        /*listar los productos en ventana modal*/
        $productos=DB::table('productos as p')
        ->select(DB::raw('CONCAT(p.ArtCode," ",p.descripcion) AS producto'),'p.id')
        ->get(); 

        $nro_factura = DB::table('ventas as v')
        ->select('v.fact_nro as fact_nro')
        ->where('v.estado','=',0)
        ->where('v.contable','=',1)
        ->orderby('v.id','desc')
        ->limit(1)
        ->get();
        //dd($nro_factura);

        $cotizaciones=DB::table('cotizaciones as c')
        ->select('c.id','c.moneda','c.valCompra','c.valVenta','c.fecha','c.estado')
        ->orderBy('c.fecha','desc')
        ->first();

        return view('factura.createDolar',["clientes"=>$clientes,"productos"=>$productos,
        "nro_factura"=>$nro_factura,"cotizaciones" => $cotizaciones,"empleados" => $empleados]);

   }

   public function getClientesVentas(Request $request)
    {
 
    	$search = $request->search;

        if($search == ''){
            $clientes = Cliente::orderby('nombre','asc')
                    ->select('id','nombre','num_documento')
                    ->limit(5)
                    ->get();
        }else{
            $search = str_replace(" ", "%", $search);
            $clientes = Cliente::orderby('nombre','asc')
                    ->select('id','nombre','num_documento')
                    ->where('nombre','like','%'.$search.'%')
                    //->orWhere('apellido','like','%'.$search.'%')
                    ->orWhere('num_documento','like','%'.$search.'%')
                    ->limit(5)
                    ->get();
        }

        $response = array();

        foreach($clientes as $cli){
            $response[] = array(
                'id' => $cli->id,
                'text' => $cli->nombre." - ".$cli->num_documento
            );
        }
        return response()->json($response);
    }

    public function getProductos(Request $request)
    {
 
    	$search = $request->search;

        if($search == ''){
            $productos = Producto::orderby('descripcion','asc')
                    ->select('id','ArtCode','descripcion')
                    ->limit(10)
                    ->get();
        }else{
            $search = str_replace(" ", "%", $search);
            $productos = Producto::orderby('descripcion','asc')
                    ->select('id','ArtCode','descripcion')
                    ->where('ArtCode','like','%'.$search.'%')
                    //->orWhere('apellido','like','%'.$search.'%')
                    ->orWhere('descripcion','like','%'.$search.'%')
                    ->limit(10)
                    ->get();
        }

        $response = array();

        foreach($productos as $prod){
            $response[] = array(
                'id' => $prod->id,
                'text' => $prod->ArtCode." - ".$prod->descripcion
            );
        }
        return response()->json($response);
    }

   public function store(Request $request)
   {
        //dd($request);
        $fechaEmision= Carbon::now('America/Asuncion');

        $sucursal= auth()->user()->idsucursal;
        //dd($sucursal);
        $timbrados = DB::table('timbrados as t')
        ->select('id','ini_timbrado','fin_timbrado','suc_timbrado','nrof_suc','nrof_expendio')
        ->where('estado','=',0)
        ->where('suc_timbrado','=',$sucursal)
        ->get();
        //dd( $timbrados);
        $nro_f = DB::table('ventas as v')
        ->select('v.fact_nro')
        ->where('v.fact_nro','=',$request->fact_nro)
        ->where('v.fact_nro','>',0)
        ->where('v.estado','=',0)
        ->first();

       if($fechaEmision <= $timbrados[0]->fin_timbrado)
       {
            if( $nro_f == null)
            {
                try{

                        DB::beginTransaction();

                        $fecha_hoy= Carbon::now('America/Asuncion');

                        $venta = new Venta();
                        $venta->cliente_id = $request->cliente_id;
                        if(($request->fact_nro == null) || ($request->fact_nro== 0))
                            $venta->fact_nro = 0;
                        else
                            $venta->fact_nro = $request->fact_nro;

                        if($request->contable == 1)
                        {
                            $venta->fact_nro = $request->fact_nro;
                        }
                        else
                        {
                            $ids = DB::select('select id from recibos_paramorden where suc_recibo= ?',[1]);
                            $tran_rec= Recibo_Paramorden::findOrFail($ids[0]->id);
                            $tran_rec->nro_recibo=$tran_rec->nro_recibo+1;
                            $nrorec=$tran_rec->nro_recibo;
                            $tran_rec->update();
                            $venta->nro_recibo = $nrorec;
                        }
                        $venta->fecha = $fecha_hoy;
                        $venta->iva5 = $request->iva5;
                        $venta->iva10 = $request->iva10;
                        $venta->ivaTotal = $request->total_iva;
                        $venta->exenta = $request->exenta;
                        $venta->total = $request->total_pagar;
                        $venta->tipo_factura = $request->tipo_factura;
                        $venta->estado = 0;
                        $venta->user_id = auth()->user()->id;
                        $venta->vendedor_id = $request->vendedor_id;
                        $venta->suc_nro = $timbrados[0]->nrof_suc;
                        $venta->expendio_nro = $timbrados[0]->nrof_expendio;
                        $venta->contable = $request->contable;
                        //dd($venta);
                        $venta->save();
                        //dd($request->total_pagar);
                        $producto_id=$request->producto_id;
                        $cantidad = str_replace(",", ".", $request->cantidad);

                        $precio=str_replace(".","",$request->precio);
                    
                        $cont=0;

                        while($cont < count($producto_id)){

                           $detalle = new Venta_det();
                           //dd($venta);
                            /*enviamos valores a las propiedades del objeto detalle*/
                            /*al idcompra del objeto detalle le envio el id del objeto compra, que es el objeto que se ingresó en la tabla compras de la bd*/
                            $detalle->venta_id = $venta->id;
                            $detalle->producto_id = $producto_id[$cont];
                            $detalle->cantidad = $cantidad[$cont];
                            $detalle->precio = str_replace(".","",$precio[$cont]);    
                            //dd($detalle);
                            
                            $detalle->save();
                            $cont=$cont+1;                
                        }
                        //dd($detalle->id);
                        //genera una o mas cuotas para utilizar la caja ya creada y cobrar
                        $cuota= new Cuota();
                        $cuota->factura_id=$venta->id;
                        $cuota->cliente_id=$request->cliente_id;
                        $cuota->tiempo=0;
                        $cuota->entrega=$request->entrega;
                        $cuota->precio_inm=$request->total_pagar;
                        if(($request->fact_nro == null) || ($request->fact_nro== 0))
                        $cuota->factura=0;
                        else
                        $cuota->factura=$request->fact_nro;
                        $cuota->moneda="GS";
                        $cuota->suc_nro = $timbrados[0]->nrof_suc;
                        $cuota->expendio_nro = $timbrados[0]->nrof_expendio;
                        $cuota->usuario=auth()->user()->id;
                        $cuota->vendedor_id=$request->vendedor_id;
                        //dd($cuota);
                        $cuota->save();
                            
                        $detalle = new Cuota_det();
                        $detalle->cuota_id=$cuota->id;
                        $detalle->cuota_nro=1;
                        $detalle->fec_vto=$fecha_hoy;
                        $detalle->fec_pag=$fecha_hoy;
                        $detalle->capital=round($request->total_pagar,0);
                        $detalle->interes=0;
                        $detalle->iva=round($request->total_iva,0);
                        $detalle->estado_cuota='P';
                        $detalle->total_cuota=$request->total_pagar;
                        
                        $detalle->save();                             
                            
                        DB::commit();

                    } catch(Exception $e){
                        
                        DB::rollBack();
                }
                return Redirect::to('factura')->with('msj2', 'FACTURA REGISTRADA');
            }                
            else
            {
                return Redirect::to('factura')->with('msj', 'N° FACTURA REPETIDO');
            }
       }
       else
       {
           return Redirect::to('factura')->with('msj', 'TIMBRADO VENCIDO');
       }

    }

    public function storeDolar(Request $request)
   {
        //dd($request);
        $fechaEmision= Carbon::now('America/Asuncion');

        $sucursal= auth()->user()->idsucursal;
        //dd($sucursal);
        $timbrados = DB::table('timbrados as t')
        ->select('id','ini_timbrado','fin_timbrado','suc_timbrado','nrof_suc','nrof_expendio')
        ->where('estado','=',0)
        ->where('suc_timbrado','=',$sucursal)
        ->get();
        //dd( $timbrados);
        $nro_f = DB::table('ventas as v')
        ->select('v.fact_nro')
        ->where('v.fact_nro','=',$request->fact_nro)
        ->where('v.fact_nro','>',0)
        ->where('v.estado','=',0)
        ->first();

       if($fechaEmision <= $timbrados[0]->fin_timbrado)
       {
            if( $nro_f == null)
            {
                try{

                        DB::beginTransaction();

                        $fecha_hoy= Carbon::now('America/Asuncion');

                        $venta = new Venta();
                        $venta->cliente_id = $request->cliente_id;                        
                        if(($request->fact_nro == null) || ($request->fact_nro== 0))
                            $venta->fact_nro = 0;
                        else
                            $venta->fact_nro = $request->fact_nro;

                        if($request->contable == 1)
                        {
                            $venta->fact_nro = $request->fact_nro;
                        }
                        else
                        {
                            $ids = DB::select('select id from recibos_paramorden where suc_recibo= ?',[1]);
                            $tran_rec= Recibo_Paramorden::findOrFail($ids[0]->id);
                            $tran_rec->nro_recibo=$tran_rec->nro_recibo+1;
                            $nrorec=$tran_rec->nro_recibo;
                            $tran_rec->update();
                            $venta->nro_recibo = $nrorec;
                        }
                        $venta->fecha = $fecha_hoy;
                        $venta->iva5 = $request->iva5;
                        $venta->iva10 = $request->iva10;
                        $venta->ivaTotal = str_replace(",", "",  $request->total_iva);
                        $venta->exenta = 0;
                        $venta->total = str_replace(",", "",  $request->total_pagar);
                        $venta->tipo_factura = $request->tipo_factura;
                        $venta->moneda = "USD";
                        $venta->dolar = str_replace(".", "", $request->cotizacion);
                        $venta->estado = 0;
                        $venta->user_id = auth()->user()->id;
                        $venta->vendedor_id = $request->vendedor_id;
                        $venta->suc_nro = $timbrados[0]->nrof_suc;
                        $venta->expendio_nro = $timbrados[0]->nrof_expendio;
                        $venta->contable = $request->contable;
                        //dd($venta);
                        $venta->save();
                        //dd($request->total_pagar);
                        $producto_id=$request->producto_id;
                        $cantidad = str_replace(",", ".", $request->cantidad);

                        $precio = str_replace(",", "", $request->precio_usd);
                    
                        $cont=0;

                        while($cont < count($producto_id)){

                           $detalle = new Venta_det();
                            /*enviamos valores a las propiedades del objeto detalle*/
                            /*al idcompra del objeto detalle le envio el id del objeto compra, que es el objeto que se ingresó en la tabla compras de la bd*/
                            $detalle->venta_id = $venta->id;
                            $detalle->producto_id = $producto_id[$cont];
                            $detalle->cantidad = $cantidad[$cont];
                            $detalle->precio = $precio[$cont];    
                            //dd($detalle);
                            $detalle->save();
                            $cont=$cont+1;                
                        }
                        //genera una o mas cuotas para utilizar la caja ya creada y cobrar
                        $cuota= new Cuota();
                        $cuota->factura_id=$venta->id;
                        $cuota->cliente_id=$request->cliente_id;
                        $cuota->tiempo=0;
                        $cuota->entrega=0;
                        $cuota->precio_inm=str_replace(",", "",  $request->total_pagar);
                        if(($request->fact_nro == null) || ($request->fact_nro== 0))
                        $cuota->factura=0;
                        else
                        $cuota->factura=$request->fact_nro;
                        $cuota->suc_nro = $timbrados[0]->nrof_suc;
                        $cuota->expendio_nro = $timbrados[0]->nrof_expendio;
                        $cuota->usuario=auth()->user()->id;
                        $cuota->vendedor_id = $request->vendedor_id;
                        $cuota->moneda="USD";
                        $cuota->save();
                            
                        $detalle = new Cuota_det();
                        $detalle->cuota_id=$cuota->id;
                        $detalle->cuota_nro=1;
                        $detalle->fec_vto=$fecha_hoy;
                        $detalle->fec_pag=$fecha_hoy;
                        $detalle->capital=str_replace(",", "",  $request->total_pagar);
                        $detalle->interes=0;
                        $detalle->iva=str_replace(",", "",  $request->total_iva);
                        $detalle->estado_cuota='P';
                        $detalle->total_cuota=str_replace(",", "",  $request->total_pagar);
                        
                        $detalle->save();                             
                            
                        DB::commit();

                    } catch(Exception $e){
                        
                        DB::rollBack();
                }
                return Redirect::to('factura')->with('msj2', 'FACTURA DOLAR REGISTRADA');
            }                
            else
            {
                return Redirect::to('factura')->with('msj', 'N° FACTURA REPETIDO');
            }
       }
       else
       {
           return Redirect::to('factura')->with('msj', 'TIMBRADO VENCIDO');
       }

    }

    public function show($id){

        //dd($id);    
        /*mostrar compra*/
        //$id = $request->id;
        $ventas=DB::table('ventas as v')
        ->join('ventas_det as vdet','v.id','=','vdet.venta_id')
        ->join('clientes as c','c.id','=','v.cliente_id')
        ->select('v.id','v.fact_nro','v.fecha','v.total','c.nombre','v.iva5','v.vendedor_id',
        'v.iva10','v.ivaTotal','v.exenta','v.tipo_factura','c.num_documento','v.moneda'
        ,DB::raw('sum(vdet.cantidad*precio) as total'))
        ->where('v.id','=',$id)
        ->orderBy('v.id', 'desc')
        ->groupBy('v.id','v.fact_nro','v.fecha','v.total','c.nombre','v.iva5','v.vendedor_id',
        'v.iva10','v.ivaTotal','v.exenta','v.tipo_factura','c.num_documento','v.moneda')
        ->first();
//dd($ventas);
        /*mostrar detalles*/
        $detalles=DB::table('ventas_det as vdet')
        ->join('productos as p','vdet.producto_id','=','p.id')
        ->select('vdet.cantidad','vdet.precio','p.descripcion as producto')
        ->where('vdet.venta_id','=',$id)
        ->orderBy('vdet.id', 'desc')->get();

        $vendedor_id = $ventas->vendedor_id;

        $empleados=DB::table('funcionarios')->orderby('id','desc')->get();
        
        return view('factura.show',['ventas' => $ventas,'detalles' =>$detalles ,
        'empleados' =>$empleados,'vendedor_id' =>$vendedor_id]);
    }

     public function factura_pdf($id){

        //dd($id);    
        /*mostrar compra*/
        //$id = $request->id;
        $ventas=DB::table('ventas as v')
        ->join('ventas_det as vdet','v.id','=','vdet.venta_id')
        ->join('clientes as c','c.id','=','v.cliente_id')
        ->select('v.id','v.fact_nro','v.fecha','v.total','c.nombre','c.num_documento as ruc',
        'c.direccion','c.telefono','v.iva5','v.moneda',
        'v.iva10','v.ivaTotal','v.exenta','v.tipo_factura','c.num_documento')
        ->where('v.id','=',$id)
        ->orderBy('v.id', 'desc')
        ->get();

        /*mostrar detalles*/
        $detalles=DB::table('ventas_det as vdet')
        ->join('productos as p','vdet.producto_id','=','p.id')
        ->select('vdet.id','vdet.precio','p.descripcion as producto',
        DB::raw('sum(vdet.cantidad*precio) as subtotal'),
        DB::raw('sum(vdet.cantidad) as cantidad'))
        ->where('vdet.venta_id','=',$id)
        ->groupby('vdet.precio','p.descripcion','vdet.id')
        ->orderBy('vdet.id', 'desc')->get();
        //dd($detalles);
        $fechaahora2 = Carbon::parse($ventas[0]->fecha);
        //dd($fechaahora2);
        //EL DIA DE LA FECHA FORMATEADO CON CARGBON
        $diafecha = Carbon::parse($ventas[0]->fecha)->format('d');
        //dd($diafecha);
        $mesLetra = ($fechaahora2->monthName); //y con esta obtengo el mes al fin en espaﾃｱol!
        //OBTENER EL Aﾃ前
        $agefecha = Carbon::parse($fechaahora2)->year;
        //dd($agefecha);

        $tp = $ventas[0]->total;
        //dd($tp);
        if($ventas[0]->moneda == "GS")
            $tot_pag_let=NumerosEnLetras::convertir($tp,'Guaranies',false,'Centavos');
        else
            $tot_pag_let=NumerosEnLetras::convertir($tp,'Dolares',false,'Centavos');
        
        //dd($detalles);
        //return view('factura.facturaPDF',['ventas' => $ventas,'detalles' =>$detalles]);
        return $pdf= PDF::loadView('factura.facturaPDF',['ventas' => $ventas,'detalles' =>$detalles,
        'diafecha' =>$diafecha,'mesLetra' =>$mesLetra,'agefecha' =>$agefecha,'tot_pag_let' =>$tot_pag_let])
         ->setPaper([0, 0, 702.2835, 1150.087], 'portrait')
         ->stream('Factura'.$id.'.pdf');
    }
    
    public function edit(Request $request){


            $venta = Venta::findOrFail($request->id_venta);
            $venta->estado = 1;
            $venta->save();
            return Redirect::to('factura');

    }

    public function obtenerPrecio(Request $request)
        {
            $precio = DB::select('select * from productos where id = ?', [$request->producto_id]);
            return response()->json(['var'=>$precio]);
        }

    public function destroy($id)
    {
        
         try{

            DB::beginTransaction();


            $venta = Venta::findOrFail($id);
            //dd($venta);

            if($venta->estado == 1){

                $pagos = DB::table('pagos as p')
                ->select('id')
                ->where('p.factura_id', '=', $id)
                ->get();

                //dd($pagos);

                for($i = 0 ; $i < sizeof($pagos); $i++)
                {
                    Pago::destroy($pagos[$i]->id);
                }

                $cuotas = DB::table('cuotas as c')
                ->select('id')
                ->where('c.factura_id', '=', $id)
                ->first();
                //dd(isset($cuotas));
                if(isset($cuotas)){
                    $cuotas_det = DB::table('cuotas_det as cdet')
                    ->select('id')
                    ->where('cdet.cuota_id', '=', $cuotas->id)
                    ->get();

                    for ($i = 0; $i < sizeof($cuotas_det); $i++) {
                        Cuota_det::destroy($cuotas_det[$i]->id);
                    }
                    Cuota::destroy($cuotas->id);

                }
                
                $ventas = DB::table('ventas as v')
                ->select('id')
                ->where('v.id', '=', $id)
                ->first();

                if(isset($ventas)){
                    $ventas_det = DB::table('ventas_det as vdet')
                    ->select('id')
                    ->where('vdet.venta_id', '=', $id)
                    ->get();
                //dd($ventas_det);

                    for ($i = 0; $i < sizeof($ventas_det); $i++) {
                        Venta_det::destroy($ventas_det[$i]->id);
                    }
                    Venta::destroy($id);

                }
                //dd($ventas_det);

            }
            else{
                return Redirect::to('factura')->with('msj', 'FACTURA DEBE SER ANULADA ANTES DE BORRAR');

            }

            DB::commit();

        } catch(Exception $e){
            
            DB::rollBack();
        }

        return Redirect::to('factura')->with('msj2', 'FACTURA ELIMINADA');
    }

    public function update_facNro( Request $request){     
        //dd($request);
        // $nro_f = DB::table('ventas as v')
        // ->select('v.fact_nro')
        // ->where('v.fact_nro','=',$request->fact_nro)
        // ->where('v.fact_nro','>',0)
        // ->where('v.estado','=',0)
        // ->first();

        // if($nro_f != null){
        //     return Redirect::to('factura')->with('msj', 'N° FACTURA REPETIDO');
        // }
        // else{
            $venta = Venta::findOrFail($request->id_venta);
            $venta->fact_nro = $request->fact_nro;
            $venta->vendedor_id = $request->vendedor_id;
            //dd($venta);
            $venta->update();

            $cuota_id = DB::table('cuotas as c')
            ->join('ventas as v','v.id','=','c.factura_id')
            ->select('c.id')
            ->where('v.id','=',$request->id_venta)
            ->where('v.estado','=',0)
            ->first();

            $cuota_id = $cuota_id->id;

            $cuota = Cuota::findOrFail($cuota_id);
            $cuota->vendedor_id = $request->vendedor_id;
            $cuota->update();

            return Redirect::to('factura')->with('msj2', 'FACTURA ACTUALIZADA');
        //}       

    }
     public function factura_pdf_orden($id)
     {
        //$id = $request->id;
        $ventas=DB::table('ventas as v')
        ->join('ventas_det as vdet','v.id','=','vdet.venta_id')
        ->join('clientes as c','c.id','=','v.cliente_id')
        ->select('v.id','v.fact_nro','v.fecha','v.total','c.nombre','c.num_documento as ruc',
        'c.direccion','c.telefono','v.iva5','v.iva10','v.ivaTotal','v.exenta','v.tipo_factura',
        'c.num_documento','v.nro_recibo','v.moneda')
        ->where('v.id','=',$id)
        ->orderBy('v.id', 'desc')
        ->get();

        /*mostrar detalles*/
        $detalles=DB::table('ventas_det as vdet')
        ->join('productos as p','vdet.producto_id','=','p.id')
        ->select('vdet.id','vdet.precio','p.descripcion as producto',
        DB::raw('sum(vdet.cantidad*precio) as subtotal'),
        DB::raw('sum(vdet.cantidad) as cantidad'))
        ->where('vdet.venta_id','=',$id)
        ->groupby('vdet.precio','p.descripcion','vdet.id')
        ->orderBy('vdet.id', 'desc')->get();
        //dd($detalles);
        $fechaahora2 = Carbon::parse($ventas[0]->fecha);
        //dd($fechaahora2);
        //EL DIA DE LA FECHA FORMATEADO CON CARGBON
        $diafecha = Carbon::parse($ventas[0]->fecha)->format('d');
        //dd($diafecha);
        $mesLetra = ($fechaahora2->monthName); //y con esta obtengo el mes al fin en espaﾃｱol!
        //OBTENER EL Aﾃ前
        $agefecha = Carbon::parse($fechaahora2)->year;
        //dd($agefecha);

        $tp = $ventas[0]->total;
        //dd($tp);
        if($ventas[0]->moneda == "GS")
            $tot_pag_let=NumerosEnLetras::convertir($tp,'Guaranies',false,'Centavos');
        else
            $tot_pag_let=NumerosEnLetras::convertir($tp,'Dólares',false,'Centavos');
        //dd($detalles);
        //return view('factura.facturaPDF',['ventas' => $ventas,'detalles' =>$detalles]);
        return $pdf= PDF::loadView('factura.facturaOrdenPDF',['ventas' => $ventas,'detalles' =>$detalles,
        'diafecha' =>$diafecha,'mesLetra' =>$mesLetra,'agefecha' =>$agefecha,'tot_pag_let' =>$tot_pag_let])
         ->setPaper([0, 0, 702.2835, 1150.087], 'portrait')
         ->stream('Factura'.$id.'.pdf');
    }

}