<?php

namespace App\Http\Controllers;

use App\Models\NotaCliente;
use App\Models\NotaCliente_det;
use App\Models\Timbrado_nota;
use App\Models\Precio_historico;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Promocion;
use App\Models\Sucursal;
use App\Models\NotaCliente_param;
use App\Models\User;
use App\Models\Proforma_ele;
use App\Models\Proforma_eledet;
use App\Models\CuotaEle;
use App\Models\Codeudor;
use App\Models\Cuota_eledet;
use App\Models\Anticipo;
use App\Models\Recibo_Param;
use App\Models\Recibo;
use App\Models\ReciboDet;
use App\Models\Pago_Ele;
use App\Models\Pago_Trn;
use App\Models\Almacen_det;
use App\Models\Venta;
use Carbon\Carbon;
use DB;
use DateTime;
use App\NumerosEnLetras;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class NotaClienteController extends Controller
{
    public function index(Request $request)
    {
        $admin = auth()->user()->idrol;
        $sucursal = auth()->user()->idsucursal;
        if ($request) {
            if((auth()->user()->idrol == 3 || auth()->user()->idrol == 10 || auth()->user()->idrol == 4)){
                $sql = trim($request->get('buscarTexto'));
                $notacliente = DB::table('nota_cliente as c')
                ->join('notacliente_det as odet', 'c.id', '=', 'odet.notacliente_id')
                ->join('clientes as cli', 'cli.id', '=', 'c.cliente_id')
                ->join('users as u', 'u.id', '=', 'c.user_id')
                ->select('c.id','c.nro_factura','c.cuota_id', 'c.nro_orden', 'c.fecha', 'c.total','cli.nombre',
                'c.estado')
                ->where('c.nro_orden', 'LIKE', '%' . $sql . '%')
                ->orwhere('cli.nombre', 'LIKE', '%' . $sql . '%')
                ->orderBy('c.id', 'desc')
                ->groupBy('c.id','c.nro_factura','c.cuota_id', 'c.nro_orden', 'c.fecha', 'c.total','cli.nombre',
                'c.estado')
                ->paginate(10);
                //dd($notacliente);
                return view('notacliente.index', ["notacliente" => $notacliente, "buscarTexto" => $sql]);
            }else{
                $sql = trim($request->get('buscarTexto'));
                $notacliente = DB::table('nota_cliente as c')
                ->join('notacliente_det as odet', 'c.id', '=', 'odet.notacliente_id')
                ->join('clientes as cli', 'cli.id', '=', 'c.cliente_id')
                ->join('users as u', 'u.id', '=', 'c.user_id')
                ->select('c.id','c.nro_factura','c.cuota_id', 'c.nro_orden', 'c.fecha', 'c.total','cli.nombre',
                'c.estado')
                ->where('c.sucursal_id', '=',$sucursal)
                ->where('cli.nombre', 'LIKE', '%' . $sql . '%')
                ->orderBy('c.id', 'desc')
                ->groupBy('c.id','c.nro_factura','c.cuota_id', 'c.nro_orden', 'c.fecha', 'c.total','cli.nombre',
                'c.estado')

                ->paginate(10);

                return view('notacliente.index', ["notacliente" => $notacliente, "buscarTexto" => $sql]);
            }
            

            //return $notacliente;
        }
    }

    public function getVendedores(Request $request)
    {

        $search = $request->search;

        if ($search == '') {
            $vendedores = User::orderby('name', 'asc')
                ->select('id', 'name', 'num_documento')
                ->where('condicion','=',1)
                ->limit(8)
                ->get();
        } else {
            $search = str_replace(" ", "%", $search);
            $vendedores = User::orderby('name', 'asc')
                ->select('id', 'name', 'num_documento')
                ->where('condicion','=',1)
                ->where('name', 'like', '%' . $search . '%')
                ->orWhere('num_documento', 'like', '%' . $search . '%')
                ->limit(8)
                ->get();
        }

        $response = array();

        foreach ($vendedores as $prov) {
            $response[] = array(
                'id' => $prov->id,
                'text' => $prov->name . " - " . $prov->num_documento,
            );
        }
        return response()->json($response);
    }

    public function create()
    {
        $vendedores = DB::table('users as u')
            ->select('id','name','email','num_documento','idsucursal')
            ->orderBy('name', 'asc')
            ->get();

        $fecha_hoy = Carbon::now('America/Asuncion');
        $fecha_hoy= $fecha_hoy->format('d/m/y');

        return view('notacliente.create');
    }

    public function getFacturasCliente(Request $request)
    {
        $search = $request->search;
        $cliente_id = $request->cliente_factura;
        //dd($cliente_id);
        if ($search == '') {
            $cuotas_ele = Venta::orderby('id', 'desc')
                ->select('id as venta_id', 'total as total_venta','fact_nro as nro_factura')
                ->where('cliente_id', '=', $cliente_id)
                //->limit(8)
                //->orderby('id','desc')
                ->get();
        } else {
            $search = str_replace(" ", "%", $search);
            $cuotas_ele = Venta::orderby('id', 'desc')
                ->select('id as venta_id', 'total as total_venta','fact_nro as nro_factura')
                ->where('cliente_id', '=', $cliente_id)
                ->where('nro_factura', 'like', '%' . $search . '%')
                //->limit(8)
                //->orderby('id','desc')
                ->get();
        }

        $response = array();

        foreach ($cuotas_ele as $cu) {
            $response[] = array(
                'id' => $cu->venta_id,
                'text' => $cu->nro_factura . " - Gs. " . number_format($cu->total_venta, 0, ',', '.'), // Formatear el total con separador de miles
            );
        }
         
        return response()->json($response);

    }

     public function getFacturasOrange(Request $request)
    {
       
        $search = $request->search;
        $cliente_id = $request->cliente_factura;
        //console.log($request);
        if ($search == '') {
            $cuotas_ele = CuotaEle::orderby('id', 'asc')
                ->select('id', 'total_venta','nro_factura','venta_id')
                ->where('cliente_id', '=', $cliente_id)
                //->limit(8)
                ->get();
        } else {
            $search = str_replace(" ", "%", $search);
            $cuotas_ele = CuotaEle::orderby('id', 'asc')
                ->select('id', 'total_venta','nro_factura','venta_id')
                ->where('cliente_id', '=', $cliente_id)
                ->where('nro_factura', 'like', '%' . $search . '%')
                //->limit(8)
                ->get();
        }

        $response = array();

        foreach ($cuotas_ele as $cu) {
            $response[] = array(
                'id' => $cu->id,
                'text' => $cu->nro_factura . " - Gs. " . $cu->total_venta,

                //'text' => ($prod->stock_tot > 0) ? $prod->ArtCode . " - " . $prod->descripcion." Cant= ".$prod->stock_tot : $prod->ArtCode . " - " . $prod->descripcion." - SIN STOCK",

            );
        }
         
        return response()->json($response);

    }

    public function getClientesElec(Request $request)
    {

        $search = $request->search;

        if ($search == '') {
            $clientes = Cliente::orderby('nombre', 'asc')
                ->select('id', 'nombre', 'num_documento')
                ->limit(8)
                ->get();
        } else {
            $search = str_replace(" ", "%", $search);
            $clientes = Cliente::orderby('nombre', 'asc')
                ->select('id', 'nombre', 'num_documento')
                ->where('nombre', 'like', '%' . $search . '%')
            //->orWhere('apellido','like','%'.$search.'%')
                ->orWhere('num_documento', 'like', '%' . $search . '%')
                ->limit(8)
                ->get();
        }

        $response = array();

        foreach ($clientes as $prov) {
            $response[] = array(
                'id' => $prov->id,
                'text' => $prov->nombre . " - " . $prov->num_documento,
            );
        }
        return response()->json($response);
    }

    public function getProductosElec(Request $request)
    {

        $search = $request->search;

        if ($search == '') {
            $productos = Producto::orderby('descripcion', 'asc')
                ->select('id', 'ArtCode', 'descripcion')
                ->limit(8)
                ->get();
        } else {
            $search = str_replace(" ", "%", $search);
            $productos = Producto::orderby('descripcion', 'asc')
                ->select('id', 'ArtCode', 'descripcion')
                ->where('ArtCode', 'like', '%' . $search . '%')
            //->orWhere('apellido','like','%'.$search.'%')
                ->orWhere('descripcion', 'like', '%' . $search . '%')
                ->limit(8)
                ->get();
        }

        $response = array();

        foreach ($productos as $prod) {
            $response[] = array(
                'id' => $prod->id,
                'text' => $prod->ArtCode . " - " . $prod->descripcion,
            );
        }
        return response()->json($response);
    }

    public function obtenerNroFact(Request $request)
    {
        $factura_id = $request->factura_id;

        $nro_factura = DB::table('cuotas_ele as c')
        ->select('c.id','c.nro_factura')
        ->where('c.id','=',$factura_id)
        ->get();

        $nro_factura [0] = $nro_factura[0]->nro_factura;
        
        //$precio_final = DB::select('select * from productos where id = ?', [$request->producto_id]);
        return response()->json(['var'=>$nro_factura]);
    }

    public function obtenerPrecio(Request $request)
    {
        $producto_id = $request->producto_id;
        $lista_id = $request->lista_precio;

        $producto = DB::table('productos as p')
        ->select('categoria_id','precio_com')
        ->where('p.id','=',$producto_id)
        ->first();

        $productoTotal = DB::table('productos as p')
        ->select('categoria_id','precio_com','stock_tot')
        ->where('p.id','=',$producto_id)
        ->get();
        //CANTIDAD TOTAL DEL PRODUCTO
        $stock_tot[0]=$productoTotal[0]->stock_tot;

        //TRAER LOS ALMACENES
        $sucursal = auth()->user()->idsucursal;
        $total_suc = DB::table('almacenes as a')
        ->join('almacenes_det as ad','a.id','=','ad.id_almacen')
        ->join('productos as p', 'ad.id_articulo', '=', 'p.id')
        ->select('a.descripcion','a.id','ad.cantidad',DB::raw('sum(ad.cantidad) as cant_tot'))
        ->where('p.id','=',$producto_id)
        ->where('a.sucursal_id','=',$sucursal)
        ->groupby('a.descripcion','a.id','ad.cantidad')
        ->get();
        if($total_suc->isEmpty())
            $total_suc[0]=0;

        $prod_reserva = DB::table('notacliente_det as od')
        ->join('notacliente as o','o.id','=','od.notacliente_id')
        ->join('productos as p', 'od.producto_id', '=', 'p.id')
        ->select('o.id',DB::raw('sum(od.cantidad) as tot_reserva'))
        ->where('od.producto_id','=',$producto_id)
        ->where('o.estado','=',0)
        ->groupby('o.id')
        ->get();

        if($prod_reserva->isEmpty())
            $prod_reserva[0]=0;

        // $cant_cuota = DB::table('listas_precio as lp')
        // ->select('id','cuota')
        // ->where('lp.id','=',$lista_id)
        // ->first();

        //$nro_cuota = $cant_cuota->cuota;

        $categoria = $producto->categoria_id;
        $precio_compra = $producto->precio_com;

        $termino_pago = DB::table('termino_pagos as tp')
        ->select('tp.id','tp.cod_pago','tp.descripcion','tp.cuotas','tp.precio_id','tp.precio_code')
        ->where('tp.id','=',$lista_id)
        //->where('li.idListaPrecio','=',$lista_id)
        ->first();
        //SACAMOS EL ID DE LA LISTA DE PRECIO
        $idListaPrecio = $termino_pago->precio_id;
        //SACAMOS EL NRO DE CUOTAS
        $cuota_nro = $termino_pago->cuotas;

        $porcentaje = DB::table('listas_porcentaje as li')
        ->select('porcentaje','idCategoria','idListaPrecio')
        ->where('li.idCategoria','=',$categoria)
        ->where('li.idListaPrecio','=',$idListaPrecio)
        ->first();

        $porc_precio = $porcentaje->porcentaje;
        $pre = $precio_compra * $porc_precio/100;
        $precio_final [0] = $precio_compra + $pre;
        $cuota_precio [0] = $precio_final [0] / $cuota_nro;
        
        //$precio_final = DB::select('select * from productos where id = ?', [$request->producto_id]);
        return response()->json(['var'=>$precio_final,'var1'=>$cuota_precio,'var2'=>$stock_tot,
        'var3'=>$total_suc,'var4'=>$prod_reserva]);
    }

     public function obtenerVentaCliente($id_orden)
    {
        //dd($id_orden);
        $cuotas=DB::table('ventas as o')
        ->join('ventas_det as odet','odet.venta_id','=','o.id')
        ->join('productos as p','p.id','=','odet.producto_id')
        ->select('o.id','o.entrega','o.nro_orden','odet.producto_id','p.descripcion as producto','p.ArtCode','odet.cantidad','odet.precio',
        'odet.porc_desc','odet.descuento','promocion_id','odet.almacen_id')
        ->where('o.id','=',$id_orden)
        ->get();
        
        return $cuotas;
    }

    public function store(Request $request)
    {
       //dd($request);
       isset($request->factura_id) ? $request->factura_id : $request->factura_id = 1;
       if($request->cliente_id == null) 
            return back()->with('msj', 'FAVOR INGRESAR EL CLIENTE');
       $request->validate([
            'cliente_id' => 'required'            
        ]);
       
        try {

            DB::beginTransaction();

            $fecha_hoy = Carbon::now('America/Asuncion');

            $notacliente = new NotaCliente();
            $notacliente->cliente_id = $request->cliente_id;
            //ASIGNAMOS EL ID DE CUOTA QUE CORRESPONDE
            $cuota_id = DB::select('select id from cuotas where factura_id = ?',[$request->factura_id]);
            $cuota_id = $cuota_id[0]->id;          
            //dd($cuota_id);
            $notacliente->cuota_id = $cuota_id;
            $notacliente->estado = 0;
            //dd($notacliente->cuota_id);
            $nro_fact = DB::select('select fact_nro from ventas where id= ?',[$request->factura_id]);
            $notacliente->nro_factura = $nro_fact[0]->fact_nro;

            $notacliente->termino_id = 1;
            $notacliente->moneda = "GS";

            $ids = DB::select('select id from notacliente_param where suc_recibo= 1');
            $tran_rec = NotaCliente_param::findOrFail($ids[0]->id);
            $tran_rec->nro_recibo = $tran_rec->nro_recibo + 1;
            $nrorec = $tran_rec->nro_recibo;
            //dd($tran_rec->nro_recibo,$nrorec);
            $tran_rec->update();

            $notacliente->nro_orden = $nrorec;

            $factura_num=$nrorec;
            $length = 7;
            $notacliente->nrof_suc = 1;
            $notacliente->nrof_expendio =2;
            $notacliente->nrof_factura = substr(str_repeat(0, $length).$factura_num, - $length);
            $notacliente->fact_impresion = "00".$notacliente->nrof_suc."-"."00".$notacliente->nrof_expendio."-".$notacliente->nrof_factura;

            isset($request->fecha) ? $notacliente->fecha = $request->fecha : $notacliente->fecha = $fecha_hoy->toDateString();
            //$notacliente->iva = $request->total_iva;
            //TOTAL DE LA VENTA
            $notacliente->total = $request->total;
            //TOTAL A PAGAR
            $notacliente->total_pagar = $request->total_pagar;
            //TOTAL DE ENTREGA
            isset($request->total_iva_5) ? $notacliente->total_iva_5 = $request->total_iva_5 :  $notacliente->total_iva_5 = 0;
            isset($request->total_iva_10) ? $notacliente->total_iva_10 = $request->total_iva_10 : $notacliente->total_iva_10 = 0;
            $notacliente->total_iva=$notacliente->total_iva_5+$notacliente->total_iva_10;
            //dd($notacliente->total_iva);
            $notacliente->estado = 0;
            $notacliente->user_id = auth()->user()->id;
            $notacliente->vendedor_id = auth()->user()->id;
            $notacliente->sucursal_id = auth()->user()->idsucursal;

            

            $notacliente->save();

            $producto = $request->producto;
            $cantidad = str_replace(",", ".", $request->cantidad);
            $precio = str_replace(".", "", $request->precio);

            $cont = 0;

            while ($cont < count($producto)) {

                $detalle = new NotaCliente_det();
                /*enviamos valores a las propiedades del objeto detalle*/
                /*al idcompra del objeto detalle le envio el id del objeto notacliente, que es el objeto que se ingresó en la tabla notacliente de la bd*/
                $detalle->notacliente_id = $notacliente->id;
                $detalle->producto = $producto[$cont];
                $detalle->cantidad = $cantidad[$cont];
                $detalle->precio = $precio[$cont];
                $detalle->save();
                //dd($detalle);
                $cont = $cont + 1;
            }
           
            DB::commit();
        } catch (Exception $e) {

            DB::rollBack();
        }

        return Redirect::to('notacliente');
    }

    public function update(Request $request)
    {
        //dd($request);
        $notacliente_id = $request->notahidden_id;
        try {

            DB::beginTransaction();

            $fecha_hoy = Carbon::now('America/Asuncion');

            $notacliente= NotaCliente::findOrFail($notacliente_id);
            $notacliente->cliente_id = $request->cliente_id;
            $notacliente->termino_id = 1;
            $notacliente->moneda = "GS";

            $notacliente->nro_orden = $request->nro_orden;
            $notacliente->fecha = $fecha_hoy->toDateString();
            //TOTAL DE LA VENTA
            $notacliente->total = $request->total;
            //TOTAL A PAGAR
            $notacliente->total_pagar = $request->total_pagar;

            isset($request->total_iva_5) ? $notacliente->total_iva_5 = $request->total_iva_5 :  $notacliente->total_iva_5 = 0;
            isset($request->total_iva_10) ? $notacliente->total_iva_10 = $request->total_iva_10 : $notacliente->total_iva_10 = 0;
            $notacliente->total_iva=$notacliente->total_iva_5+$notacliente->total_iva_10;
            
            $notacliente->estado = 0;
            $notacliente->estado_cuota = 0;
            $notacliente->user_id = auth()->user()->id;
            //$notacliente->vendedor_id = auth()->user()->id;
            //$notacliente->sucursal_id = auth()->user()->idsucursal;
            $notacliente->save();

            $producto = $request->producto;
            $cantidad = str_replace(",", ".", $request->cantidad);
            $precio = str_replace(".", "", $request->precio);

            $cont = 0;
            //TRAEMOS LOS DETALLES ANTERIORES
            $detalleVenta=DB::table('notacliente_det as odet')
            ->select('*')
            ->where('odet.notacliente_id','=',$notacliente_id)
            ->get();
            //BORRARMOS LOS DETALLES ANTERIORES
            for ($i = 0; $i < sizeof($detalleVenta); $i++) 
            {
                NotaCliente_Det::destroy($detalleVenta[$i]->id);
            }
            
            //CREAMOS LOS NUEVOS DETALLES
            while ($cont < count($producto)) {

                $detalle = new NotaCliente_Det();
                /*enviamos valores a las propiedades del objeto detalle*/
                /*al idcompra del objeto detalle le envio el id del objeto notacliente, que es el objeto que se ingresó en la tabla notacliente de la bd*/
                $detalle->notacliente_id = $notacliente_id;
                $detalle->producto = $producto[$cont];
                $detalle->cantidad = $cantidad[$cont];
                $detalle->precio = $precio[$cont];
                $detalle->save();
                //dd($detalle);
                $cont = $cont + 1;
            }
           
            DB::commit();
        } catch (Exception $e) {

            DB::rollBack();
        }

        return Redirect::to('notacliente')->with('msj2', 'NOTA CREDITO ACTUALIZADA');
    }

    public function show($id)
    {

        //dd($id);
        $notacliente = DB::table('notacliente as o')
            ->join('notacliente_det as odet', 'o.id', '=', 'odet.notacliente_id')
            ->join('clientes as c', 'c.id', '=', 'o.cliente_id')
            ->join('listas_precio as lp', 'lp.id', '=', 'o.termino_id')
            ->select('o.id','o.nro_orden','o.fecha','o.total','c.nombre','o.moneda','c.num_documento'
            ,'o.total_iva_5','o.total_iva_10','o.total_iva','c.id as cliente_id','o.nro_orden','o.estado',
            'o.termino_id','lp.codigo')
            ->where('o.id', '=', $id)
            ->orderBy('o.id', 'desc')
            ->groupBy('o.id','o.nro_orden','o.fecha','o.total','c.nombre','o.moneda','c.num_documento'
            ,'o.total_iva_5','o.total_iva_10','o.total_iva','c.id','o.nro_orden','o.estado',
            'o.termino_id','lp.codigo')
            ->first();

        /*mostrar detalles*/
        $detalles = DB::table('notacliente_det as cdet')
            ->join('notacliente as c', 'c.id', '=', 'cdet.notacliente_id')
            ->join('productos as p', 'cdet.producto_id', '=', 'p.id')
            ->select('cdet.cantidad', 'cdet.precio', 'p.descripcion as producto','c.moneda')
            ->where('cdet.notacliente_id', '=', $id)
            ->orderBy('cdet.id', 'desc')->get();
            //dd($detalles);
           
        ///dd($codeudores);
        return view('notacliente.show', ['notacliente' => $notacliente, 'detalles' => $detalles]);
    }

    public function generarCuotaVen($id)
    {
        //dd($id);
         $ventas = DB::table('notacliente as o')
        ->join('notacliente_det as odet', 'o.id', '=', 'odet.ordenventa_id')
        ->join('clientes as c', 'c.id', '=', 'o.cliente_id')
        ->join('termino_pagos as lp', 'lp.id', '=', 'o.termino_id')
        ->select('o.id','o.nro_orden','o.fecha','o.total','o.total_pagar','o.entrega','c.nombre','o.moneda','c.num_documento'
        ,'o.total_iva_5','o.total_iva_10','o.total_iva','c.id as cliente_id','o.nro_orden','o.estado',
        'o.termino_id','lp.descripcion as codigo','lp.cuotas as can_cuo')
        ->where('o.id', '=', $id)
        ->orderBy('o.id', 'desc')
        ->groupBy('o.id','o.nro_orden','o.fecha','o.total','o.total_pagar','o.entrega','c.nombre','o.moneda','c.num_documento'
        ,'o.total_iva_5','o.total_iva_10','o.total_iva','c.id','o.nro_orden','o.estado',
        'o.termino_id','lp.descripcion','lp.cuotas')
        ->first();
        
        /*mostrar detalles*/
        $detalles = DB::table('notacliente_det as cdet')
        ->join('notacliente as c', 'c.id', '=', 'cdet.ordenventa_id')
        ->join('productos as p', 'cdet.producto_id', '=', 'p.id')
        ->select('cdet.cantidad', 'cdet.precio', 'p.descripcion as producto','c.moneda')
        ->where('cdet.ordenventa_id', '=', $id)
        ->orderBy('cdet.id', 'desc')->get();
            //dd($detalles);
        $fecha_hoy = Carbon::now('America/Asuncion');
        $fecha_hoy = $fecha_hoy->format('d-m-Y');
        //dd($fecha_hoy);
        return view('notacliente.confirmar', ['ventas' => $ventas, 'detalles' => $detalles, 'fecha_hoy' => $fecha_hoy]);
    }

      //CALCULA LAS CUOTAS
    public function calcularCuotaCliente(Request $request)
    {
        //dd($request);

        $venta_id=$request->orden_venta_hidden;
        $cliente=Cliente::findOrFail($request->cliente_id_hidden);
        $cliente_id=$cliente->id;
        $moneda = "GS";
        //dd($moneda);
        if($moneda=="GS"){
            $total_venta=$request->total ?: 0;
            $total_venta=str_replace(".", "", $total_venta);

            $total_pagar=$request->total_pagar ?: 0;
            $total_pagar=str_replace(".", "", $total_pagar);

            $entrega=$request->entrega ?: 0;
            $entrega=str_replace(".", "", $entrega);

            $monto=$request->total ?: 0;
            $monto=str_replace(".", "", $monto);
            //dd($request->total_venta);
        }
        else{
            $precio_inm=$request->precio_inm ?: 0;
            $precio_inm=str_replace(",", "", $precio_inm);

            $entrega=$request->entrega ?: 0;
            $entrega=str_replace(",", "", $entrega);
            //dd($entrega);
            $monto=$request->precio_inm ?: 0;
            $monto=str_replace(",", "", $monto);
        }
        
        $monto=$monto-$entrega;
        $valor_inicial=$monto;
        //dd($valor_inicial);
        $tiempo=$request->tiempo ?: 1;
        $interes=$request->interes ?: 0;
        $tasa=$request->interes ?: 0;
        $can_ref=$request->can_ref ?: 0;
        $per_ref=$request->per_ref ?: 0;
        $refuerzo=$request->refuerzo ?: 0;
        $refuerzo=str_replace(".", "", $refuerzo);

        $tot_refuerzo=$can_ref*$refuerzo;
        //dd(new DateTime($request->primer_vto));
        $fec_vto_1= new Carbon($request->primer_vto) ? :  Carbon::now('America/Asuncion');
        $primer_vto=$fec_vto_1->toDateString();

        if($request->segundo_vto != null){
            $fec_vto_2= new Carbon($request->segundo_vto);
            $segundo_vto=$fec_vto_2->toDateString();
        }else{
            $fec_vto_2=null;
            $segundo_vto=null;
        }
        

        $ent_vto= new Carbon($request->entrega_vto) ? :  Carbon::now('America/Asuncion');
        $entrega_vto=$ent_vto->toDateString();
        $ref_vto= new Carbon($request->refuerzo_vto) ? :  Carbon::now('America/Asuncion');

        $refuerzo_vto=$ref_vto->toDateString();

        
        $con_iva=$request->con_iva ?: "off";
            //dd($monto);
        // interes es igual a interes mensual se verifica que no sea 0 
        if ($interes>0){
            $interes=$interes/12;
        }

        // Aca calcularemos el iva del total de los intereses
        // Por ahora esta funcion no va a calcular el IVA el cuotas
        if ($con_iva=="on")
        {
            
            if ($interes>0){
                $montoi=$monto;    // Guardamos en montoi  el monto 
                $montoia=$monto;   // Guardamos en montoia el monto        
                $pagoInteresi=0;  $pagoIvai=0; $pagoCapitali = 0;  $cuotai;  $contador = 0;
                $totalInteresi=0; $totalIvai=0;  $totalPagoi=0; $entregadoi=0; $entro1=0;
                /// Vamos a calcular cuotas hasta que el monto del prestamo sea mayor al 
                /// desembolso
                while ($monto>=$entregadoi)
                {
                    $totalInteresi=0;  $totalIvai=0;  $totalPagoi=0;
                    $entregadoi=0;
                    $number=1+$interes/100;
                    $cuotai = round(($montoi * (pow($number, $tiempo)*$interes/100)/(pow($number, $tiempo)-1)),0 );
    
                    for($i = 1; $i <= $tiempo; $i++) 
                    {
                        $pagoInteresi = $montoi*($interes/100);    /// Calculamos el interes de 1 mes
                        $pagoCapitali = $cuotai - $pagoInteresi;   /// De acuerdo a la cuota calculada menos el interes se obtiene el capital
                        $pagoIvai = $pagoInteresi*0.1;             /// El Iva es el 10% del interes calculado.
                        $montoi = $montoi-$pagoCapitali;
                            /// Para la ultima cuota se ve para ajustar a lo que sobra
                            if ($i==$tiempo){
                                if ($montoi!=0){
                                    $pagoCapitali=$pagoCapitali+$montoi;
                                    $cuotai=$cuotai+$montoi;
                                }
                            }
                        $totalInteresi= $totalInteresi+($pagoInteresi);  // Vamos acumulando los intereses pagagos
                        $totalPagoi=$totalPagoi+$pagoCapitali;           // Vamos acumulando el pago de Capital
                        $totalIvai=$totalIvai+$pagoIvai;                 // Vamos acumulando el pago de Capital
                    }
    
    
                    $entregadoi=$totalPagoi-$totalIvai;
                    
                    $contador++;
                    if ($entro1==0)                        // Solo para la primera vez que entra sumamos el total de los intereses
                    {
                            $montoia=$montoia+$totalIvai;
                            $entro1=1;
                        }
                            else                           // Luego vamos incrementando de a poco para no pasarnos por mas de 1.000 Gs
                        {
                            if($moneda=="GS")
                                $montoia=$montoia+1000;
                            else
                                $montoia=$montoia+1;

                    }
                    $montoi=$montoia;
                }
                $monto=$montoi;
    
            }
            $monto=0; // Ponemos el monto en 0 para anular el calculo de IVA


        }
        //dd($monto);
        // /////////////////////   SIN IVA ////////////////////////////////////////////////

        $pagoInteres=0; $pagoCapital = 0; $cuota = 0;$totalIva=0; $totalInteres=0; 
        $totalCapital=0; $entregado=0;$cuo_imp=0;
        $cuotas_arr = [];
        $valor_total_interes=0;

        if ($interes>0){
            $number=1+$interes/100;
            $cuota = round(($monto * (pow($number, $tiempo)*$interes/100)/(pow($number, $tiempo)-1)),0 );
            $cuo_imp=$cuota;

            /////////////// Quiero saber cuanto es el total a pagar Capital + Interes eso divido por el tiempo
            /// Para hacer como si fuera tasa de interes 0 luego de capitalizar los int
                $monto=$cuo_imp*$tiempo;
                if ($tot_refuerzo>0 and $can_ref>0 and $per_ref>0)
                {
                    $monto=$monto-$tot_refuerzo;
                }
                $cuota=round(($monto/$tiempo),0);
                $cuo_imp=$cuota;
                $interes=0;


        }else{
            if($moneda=="GS")
            {
                if ($tot_refuerzo>0 and $can_ref>0 and $per_ref>0)
                {
                    $monto=$monto-$tot_refuerzo;
                }
                $cuota=round(($monto/$tiempo),0);
            }
                else
            {
                $cuota=round(($monto/$tiempo),2);
            }
               
            $cuo_imp=$cuota;
        }

        // Aca redondeamos la cuota.
        function round_up($v, $p){
            $m = pow(10, abs($p)); 
            return $p<0 ? ceil($v/$m)*$m : ceil($v*$m)/$m;
          }
        $cuota=number_format( round_up($cuota/pow(10,4),2)*pow(10,4), 2,'.','');

        // Aca sacamos el interes para cada cuota.
        for($i = 1; $i <= $tiempo; $i++) 
        {
            if ($interes>0){
                $pagoInteres = $monto*($interes/100);
            }
            else
            {
                $pagoInteres = 0;
            }
            $pagoCapital = $cuota - $pagoInteres;
            if ($con_iva=="on"){
                $pagoIva = $pagoInteres*0.1;
            }else{
                $pagoIva = 0;
            }
            
            $monto = $monto-$pagoCapital;
 
            if ($i==$tiempo){
                if ($monto!=0){
                    $pagoCapital=$pagoCapital+$monto;
                    $cuota=$cuota+$monto;
                }
            }
            $totalInteres= $totalInteres+$pagoInteres;
            $totalIva= $totalIva+$pagoIva;
            $totalCapital= $totalCapital+$pagoCapital;
        
    
            if ($con_iva=="on"){
                $entregado=$totalCapital-$totalIva;
            }else
            {
                $entregado=$totalCapital;
            }
            
        
            $cap=$pagoCapital+$pagoInteres;
            $int=$pagoInteres;
            $iva=$pagoIva;
            $cuo=$cuota;
            $mon=$monto;
            //dd($fec_vto_2);
            if($fec_vto_2 == null){
                $cuotas_arr[$i]=[
                'fec_vto'=>$fec_vto_1->toDateString(),
                'cap'=>$cap,
                'int'=>$int,
                'iva'=>$iva];

                $fec_vto_1=$fec_vto_1->addMonth();
            }else{
                if($i==1){
                    $cuotas_arr[$i]=[
                    'fec_vto'=>$fec_vto_1->toDateString(),
                    'cap'=>$cap,
                    'int'=>$int,
                    'iva'=>$iva];
                }else{
                    $cuotas_arr[$i]=[
                    'fec_vto'=>$fec_vto_2->toDateString(),
                    'cap'=>$cap,
                    'int'=>$int,
                    'iva'=>$iva];

                    $fec_vto_2=$fec_vto_2->addMonth();
                }
                
            }
            
          
        }

        // Aca metemos los refuerzos si la tasa es 0
        if ($tot_refuerzo>0 and $can_ref>0 and $per_ref>0)
        {
            for($k = 1; $k <= $can_ref; $k++) 
            {

                $cuotas_arr[$i]=[
                    'fec_vto'=>$ref_vto->toDateString(),
                    'cap'=>$refuerzo,
                    'int'=>0,
                    'iva'=>0];
                $i++;

                $ref_vto =$ref_vto->addMonth($per_ref);

            }


        }

        usort($cuotas_arr,function ($a,$b) 
            { 
                
                if (strtotime (trim($a['fec_vto'])) === strtotime (trim ($b['fec_vto']))) {
                    return 0;
                }
                return (strtotime (trim($a['fec_vto'])) > strtotime (trim ($b['fec_vto'])))? 1 : -1;
             }
        );
        //ACTUALIZAMOS EL ESTADO DE LA COMPRA AL GENERAR CUOTAS
        // $estado_venta = Venta::findOrFail($request->orden_venta_hidden);
        // $estado_venta->estado = 0;
        // $estado_venta->update();
        //dd($cuotas_arr);
                
    
        $desde=0;$cliente=$cliente;$inmueble_ven=0;$idcliente=0;
        return view('notacliente.impresion',["cuotas_arr"=>$cuotas_arr,"desde"=>$desde,"cliente"=>$cliente,
        "primer_vto"=>$primer_vto,"segundo_vto"=>$segundo_vto,"interes"=>$tasa,"inmueble_ven"=>$inmueble_ven,"idcliente"=>$idcliente,
        "entrega"=>$entrega,"entrega_vto"=>$entrega_vto,"tiempo"=>$tiempo,"refuerzo"=>$refuerzo,
        "can_ref"=>$can_ref,"per_ref"=>$per_ref,"refuerzo_vto"=>$refuerzo_vto,"cuo_imp"=>$cuo_imp,
        "total_venta"=>$total_venta,"cliente_id"=>$cliente_id,"venta_id"=>$venta_id,
        "total_pagar"=>$total_pagar,"valor_inicial"=>$valor_inicial]);

    }

     public function detalleNota($id)
    {
        //dd($id);
        $datFinan = DB::table('nota_cliente as c')
        ->join('notacliente_det as odet', 'c.id', '=', 'odet.notacliente_id')
        ->join('clientes as cli', 'cli.id', '=', 'c.cliente_id')
        ->join('users as u', 'u.id', '=', 'c.user_id')
        //->join('termino_pagos as lp', 'lp.id', '=', 'c.termino_id')
        ->select('c.id','c.nro_factura','c.cuota_id', 'c.nro_orden', 'c.fecha as fechaOpe', 'c.total as total_ope',
        'c.total_iva_10','cli.nombre','c.estado','cli.nombre as cliente','cli.num_documento')
        ->where('c.id','=',$id)
        ->get();

         $datVen=DB::table('nota_cliente as o')
        ->join('notacliente_det as odet','odet.notacliente_id','=','o.id')
        ->select('o.id','odet.producto','odet.cantidad','odet.precio')
        ->where('o.id','=',$id)
        ->get();
       
        $sucursal=auth()->user()->idsucursal;
        $sucNombre = Sucursal::findOrFail($sucursal);        
        $sucNombre = $sucNombre->sucursal;
        return view('notacliente.show',["datFinan"=>$datFinan,"datVen"=>$datVen,
        "sucursal"=>$sucursal,"sucNombre"=>$sucNombre]); 
        
    }

     public function obtenerOrdenVenta($id_orden)
    {
        $cuotas=DB::table('notacliente as o')
            ->join('notacliente_det as odet','odet.ordenventa_id','=','o.id')
            ->join('productos as p','p.id','=','odet.producto_id')
            ->select('o.id','o.entrega','o.nro_orden','odet.producto_id','p.descripcion as producto','p.ArtCode','odet.cantidad','odet.precio',
            'odet.porc_desc','odet.descuento','promocion_id')
            ->where('o.id','=',$id_orden)
            ->get();
        
        return $cuotas;
    }

    public function editarNota($id)
    {

        $fecha_hoy = Carbon::now('America/Asuncion');
        $fecha_hoy= $fecha_hoy->format('d/m/y');

        $notacliente = DB::table('nota_cliente as o')
        ->join('notacliente_det as odet', 'o.id', '=', 'odet.notacliente_id')
        ->join('clientes as c', 'c.id', '=', 'o.cliente_id')
        ->join('users as u', 'u.id', '=', 'o.vendedor_id')
        ->select('o.id','o.nro_orden','o.fecha','o.total','o.entrega','o.total_pagar','c.nombre as cliente','o.moneda','c.num_documento'
        ,'o.total_iva_5','o.total_iva_10','o.total_iva','c.id as cliente_id','o.nro_orden',
        'u.name','u.id as vendedor_id','o.estado','o.sucursal_id','o.nro_factura')
        ->where('o.id', '=', $id)
        ->orderBy('o.id', 'desc')
        ->groupBy('o.id','o.nro_orden','o.fecha','o.total','o.entrega','o.total_pagar','c.nombre','o.moneda','c.num_documento'
        ,'o.total_iva_5','o.total_iva_10','o.total_iva','c.id','o.nro_orden',
        'u.name','u.id','o.estado','o.sucursal_id','o.nro_factura')
        ->first();
      
        $detalleVenta=DB::table('nota_cliente as o')
        ->join('notacliente_det as odet','odet.notacliente_id','=','o.id')
        ->select('o.id','odet.producto','odet.cantidad','odet.precio')
        ->where('o.id','=',$id)
        ->get();
        
        //BUSCAMOS LA FACTURA
        $facturas = DB::table('ventas as fac')
        ->select('fac.id','fac.total as total_gral','fac.fact_nro as fact_impresion')
        ->where('fac.fact_nro','=',$notacliente->nro_factura)
        ->first();
       
        $sucursal=auth()->user()->idsucursal;
        $sucNombre = Sucursal::findOrFail($sucursal);        
        $sucNombre = $sucNombre->sucursal;
        return view('notacliente.editar',["notacliente"=>$notacliente,"detalleVenta"=>$detalleVenta,
        "sucursal"=>$sucursal,"sucNombre"=>$sucNombre,"facturas"=>$facturas]); 
        
    }

    public function obtenerNotacliente($id_nota)
    {
        $cuotas=DB::table('nota_cliente as o')
        ->join('notacliente_det as odet','odet.notacliente_id','=','o.id')
        ->select('o.id','o.entrega','o.nro_orden','odet.producto','odet.cantidad','odet.precio')
        ->where('o.id','=',$id_nota)
        ->get();
        
        return $cuotas;
    }
    //FUNCION PARA CAMBIAR ESTADO DE UNA ORDEN DE VENTA A ANULADO
    public function edit(Request $request)
    {
        $notacliente = NotaCliente::findOrFail($request->id_nota);
        $notacliente->estado = 1;
        $notacliente->save();
        return Redirect::to('notacliente');

    }

     public function imprimirNota($id)
    {
        //$sucursal=auth()->user()->idsucursal;

        
        $fac=DB::table('nota_cliente as fac')
        ->join('notacliente_det as fdet','fdet.notacliente_id','=','fac.id')
        ->join('clientes as cli','cli.id','=','fac.cliente_id')
        ->select('fac.id','fac.fecha as fecha','fac.nrof_factura','fac.nro_factura as fact_origen',
        'fac.nrof_suc as nrof_suc','fac.nrof_expendio as nrof_expendio',
        'fac.total_exe as total_exe','fac.total_iva_5 as iv5','fac.total_iva_10 as iv10',
        'fac.total_iva as total_iva','cli.nombre as doc_cli','cli.num_documento as num_documento','cli.direccion as direccion',
        'cli.telefono as telefono','fac.total as total_gral','fac.total_pagar','fdet.cantidad as cantidad','fdet.producto as descripcion',
        'fdet.precio as precio_uni','fdet.cod_mercaderia as merca','fac.sucursal_id',
        'fac.moneda as moneda','fac.tipo_impresion','fac.fact_impresion as nro_com',
        DB::raw('"FACTURA" as tipo_com'))
        ->where('fac.id','=', $id)
        ->get();  
        //dd($fac);
        $sucursal = $fac[0]->sucursal_id;
        // $datos_timbrado=DB::table('timbrados_nota as t')
        // ->select('*')
        // ->where('t.estado','=', 0)
        // ->where('t.suc_timbrado','=',$sucursal)
        // ->first();

        //FECHA DE CREACION DE LA FACTURA FORMATEADA CON CARBON
        $fechaahora2 = Carbon::parse($fac[0]->fecha);
        //EL DIA DE LA FECHA FORMATEADO CON CARGBON
        $diafecha = Carbon::parse($fac[0]->fecha)->format('d');

        $mesLetra = ($fechaahora2->monthName); //y con esta obtengo el mes al fin en español!
        //OBTENER EL AÑO
        $agefecha = Carbon::parse($fac[0]->fecha)->format('y');
        //dd($agefecha);
        //dd($fac);

        $tp = $fac[0]->total_gral;

        if($fac[0]->moneda == "GS"){
            $tot_pag_let=NumerosEnLetras::convertir($tp,'Guaranies',false,'Centavos');
        }
        else{
            $tot_pag_let=NumerosEnLetras::convertir($tp,'Dolares',false,'Centavos');
        }
       
        return $pdf= \PDF::loadView('notacliente.facturaAutoPDF',["fac"=>$fac,"tot_pag_let"=>$tot_pag_let,
        "mesLetra"=>$mesLetra,"diafecha"=>$diafecha,"agefecha"=>$agefecha ,"sucursal"=>$sucursal])
         ->setPaper([0, 0, 612.2835, 907.087], 'portrait')
         ->stream('Nota_credito_cliente'.$id.'.pdf');

        
    }

}