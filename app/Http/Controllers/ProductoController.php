<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Support\Facades\Redirect;
use DB;
class ProductoController extends Controller
{
    //
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //
        //$prod = DB::connection('mysqlOrange')->table('Item')->limit(10)->orderBy('ArtCode')->get();
        //dd($prod);

        if($request){
            //Buscador de texto en el view y tambien la consula para mostrar datos en el index
            $sql=trim($request->get('buscarTexto'));
            $sql = str_replace(" ", "%", $sql);
            $productos=DB::table('productos as pr')
            //$productos=Producto::join('categorias','productos.categoria_id','=','categorias.id')
            ->select('pr.id','pr.descripcion','pr.ArtCode','pr.stock'
            ,'pr.precio_compra','pr.precio_venta','pr.precio_min',
            'pr.precio_max','pr.stock_min','pr.stock_max')
            ->where('pr.descripcion','LIKE','%'.$sql.'%')
            ->orWhere('pr.ArtCode','LIKE','%'.$sql.'%')
            ->orderBy('pr.descripcion','asc')
            ->paginate(10)
            ->withQueryString();

            $categorias=DB::table('categorias')
            ->select('id','codigo','descripcion')->get();

            $marcas=DB::table('marcas')
            ->select('id','descripcion')->get();

            $ruta=rand(1, 20000);

            //dd($ruta);
            $productos_bajo_stock=DB::table('productos as pr')
            //$productos=Producto::join('categorias','productos.categoria_id','=','categorias.id')
            ->select('pr.id','pr.descripcion','pr.ArtCode','pr.stock','pr.stock_min','pr.stock_max')
            ->where('pr.stock','<', 'pr.stock_min')
            ->orderBy('pr.descripcion','asc')
            ->get();
            //dd($productos_bajo_stock);
            return view('producto.index',["productos"=>$productos,"categorias"=>$categorias,
            "marcas"=>$marcas,"ruta"=>$ruta,"buscarTexto"=>$sql]);
            //return $clientes;
        }
        
    }

    public function producto_bajo_stock(Request $request)
    {
  
        $productos_bajo_stock=DB::table('productos as pr')
        //$productos=Producto::join('categorias','productos.categoria_id','=','categorias.id')
        ->select('pr.id','pr.descripcion','pr.ArtCode','pr.stock','pr.stock_min','pr.stock_max')
        ->whereColumn('pr.stock','<', 'pr.stock_min')
        ->orderBy('pr.descripcion','asc')
        ->get();

        $productos_sobre_stock=DB::table('productos as pr')
        //$productos=Producto::join('categorias','productos.categoria_id','=','categorias.id')
        ->select('pr.id','pr.descripcion','pr.ArtCode','pr.stock','pr.stock_min','pr.stock_max')
        ->whereColumn('pr.stock','>', 'pr.stock_max')
        ->orderBy('pr.descripcion','asc')
        ->get();
        //dd($productos_sobre_stock);
        return view('producto.producto_bajo_stock',["productos_bajo_stock"=>$productos_bajo_stock,
        "productos_sobre_stock"=>$productos_sobre_stock]);

    }

    public function indexImpresion(Request $request)
    {
            $productos=DB::table('productos')
            //$productos=Producto::join('categorias','productos.categoria_id','=','categorias.id')
            ->select('productos.id','productos.descripcion','productos.ArtCode','productos.stock'
            ,'productos.precio_compra','productos.precio_venta','productos.precio_min','productos.precio_max')
            ->orderBy('productos.descripcion','asc')
            ->get();

            //dd($ruta);
            return view('producto.indexImpresion',["productos"=>$productos]);
            //return $clientes;
        
    }

    public function valorProducto(Request $request)
    {
            $productos=DB::table('productos as p')
            //$productos=Producto::join('categorias','productos.categoria_id','=','categorias.id')
            ->select('p.id','p.descripcion','p.ArtCode','p.stock'
            ,'p.precio_compra','p.precio_venta', 
            DB::raw('(p.stock * p.precio_compra) as valorTotal'))
            ->orderBy('p.descripcion','asc')
            ->get();
            
            $total_valor = 0;
            foreach($productos as $pr)
            {
                $total_valor = $total_valor + $pr->valorTotal;
            }
            return view('producto.valorProducto',["productos"=>$productos,"total_valor"=>$total_valor]);
            //return $clientes;
        
    }
    

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $producto= new Producto();
        $producto->descripcion = strtoupper($request->descripcion);
        if ($producto->stock==null)
            $producto->stock = 0;
        else
            $producto->stock = $request->stock;

        // $prodcod=DB::table('productos')
        // ->select('ArtCode')->where()

        $prodcod = Producto::whereRaw('ArtCode = (select max(`ArtCode`) from productos)')->first();

        //dd($prodcod->ArtCode);
        //dd($prodcod->ArtCode);
        if ($prodcod->ArtCode < 9) {
            $ArtCo = '000000' . strval($prodcod->ArtCode + 1);
        } elseif ($prodcod->ArtCode < 99) {
            $ArtCo = '00000' . strval($prodcod->ArtCode + 1);
        } elseif ($prodcod->ArtCode < 999) {
            $ArtCo = '0000' . strval($prodcod->ArtCode + 1);
        } elseif ($prodcod->ArtCode < 9999) {
            $ArtCo = '000' . strval($prodcod->ArtCode + 1);
        } elseif ($prodcod->ArtCode < 99999) {
            $ArtCo = '00' . strval($prodcod->ArtCode + 1);
        }
        //dd($ArtCo);
        $producto->ArtCode = $ArtCo;

        if ($request->precio_venta==null)
            $producto->precio_venta = 0;
        else
            $producto->precio_venta = str_replace(".","",$request->precio_venta);
            
        if ($request->precio_compra==null)
            $producto->precio_compra = 0;
        else
            $producto->precio_compra = str_replace(".","",$request->precio_compra);
        
        if ($request->precio_min==null)
            $producto->precio_min = 0;
        else
        $producto->precio_min = str_replace(".","",$request->precio_min);

        if ($request->precio_max==null)
            $producto->precio_max = 0;
        else
            $producto->precio_max = str_replace(".","",$request->precio_max);

        if ($request->comentarios==null)
            $producto->comentarios = "";
        else   
        $producto->comentarios = strtoupper($request->comentarios);
        $producto->user_mod = auth()->user()->id;

        $producto->save();
        return Redirect::to("producto")->with('msj2', 'PRODUCTO REGISTRADO');
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $producto=Producto::findOrFail($request->id_producto);
        $producto->descripcion = strtoupper($request->descripcion);
        if ($producto->stock == null) {
            $producto->stock = 0;
        } else {
            $producto->stock = $request->stock;
        }
        if ($request->stock_min == null) {
            $producto->stock_min = 10;
        } else {
            $producto->stock_min = $request->stock_min;
        }
        if ($request->stock_max == null) {
            $producto->stock_max = 30;
        } else {
            $producto->stock_max = $request->stock_max;
        }
        if ($request->ArtCode == null) {
            $producto->ArtCode = 0;
        } else {
            $producto->ArtCode = str_replace(".", "", $request->ArtCode);
        }

        //dd($request->precio_venta);
        if ($request->precio_venta==null)
            $producto->precio_venta = 0;
        else
        {
            $producto->precio_venta = str_replace(".","",$request->precio_venta);
            $producto->precio_venta = str_replace(",","",$producto->precio_venta);
            
        }
        //dd($producto->precio_venta);
            
            
        if ($request->precio_compra==null)
            $producto->frente = 0;
        else
        {
            $producto->precio_compra = str_replace(".","",$request->precio_compra);
            $producto->precio_compra = str_replace(",","",$producto->precio_compra);
        }
            
        
        if ($request->precio_min==null)
            $producto->contrafrente = 0;
        else
        {
            $producto->precio_min = str_replace(".","",$request->precio_min);
            $producto->precio_min = str_replace(",","",$producto->precio_min);
        }
        

        if ($request->precio_max==null)
            $producto->precio_max = 0;
        else
        {
            $producto->precio_max = str_replace(".","",$request->precio_max);
            $producto->precio_max = str_replace(",","",$producto->precio_max);
        }
            

        if ($request->comentarios==null)
            $producto->comentarios = "";
        else   
        $producto->comentarios = strtoupper($request->comentarios);
        $producto->user_mod = auth()->user()->id;
        //dd($producto);
        $producto->save();
        return Redirect::to("producto")->with('msj2', 'PRODUCTO ACTUALIZADO');
    }
    

    public function show($id)
    {
        $producto=DB::table('productos as pr')
        //$producto=Producto::join('categorias','productos.categoria_id','=','categorias.id')
        ->select('pr.id','pr.descripcion','pr.ArtCode','pr.stock'
        ,'pr.precio_compra','pr.precio_venta','pr.precio_min',
        'pr.precio_max','pr.comentarios','pr.stock_min','pr.stock_max')
        ->where('pr.id','=',$id)
        ->orderBy('pr.descripcion','desc')->first();

        $categorias=DB::table('categorias')
        ->select('id','codigo','descripcion')->get();

        $marcas=DB::table('marcas')
        ->select('id','descripcion')->get();     

        return view('producto.show',["producto"=>$producto,"marcas"=>$marcas,
        "categorias"=>$categorias]);

    }

    public function detalleCuotasInm($id){
        
        //dd($id);
        //DETALLES DEL O LOS INMUEBLES
        $id_cuota=DB::table('cuotas')
        ->select('id')
        ->where('inmueble_id','=',$id)
        ->first();
        $id_cuota_pdf= $id_cuota->id;
        //dd($id_cuota_pdf);
        $cantCuotas=DB::table('cuotas_det')
        ->select('cuota_nro')
        ->where('cuota_id','=',$id_cuota->id)
        ->count('cuota_nro');

        $cuotaCero=DB::table('cuotas_det')
        ->select('cuota_nro')
        ->where('cuota_id','=',$id_cuota->id)
        ->get();
        
        if($cuotaCero[0]->cuota_nro == 0)
            $cantCuotas=$cantCuotas-1;
            else
            $cantCuotas=$cantCuotas;

        $cuotas=DB::table('cuotas as c')
        ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
        ->join('inmuebles as i','c.inmueble_id','=','i.id')
        ->join('loteamientos as l','i.loteamiento_id','=','l.id')
        ->join('clientes as cli','c.cliente_id','=','cli.id')
        ->select('cdet.cuota_nro as cuota_nro','cdet.capital as capital','cdet.fec_vto as fec_vto',
        'i.descripcion as descripcion','cli.nombre as cliente','l.descripcion as urba','i.moneda as moneda')
        ->where('inmueble_id','=',$id)
        ->orderBy('cdet.cuota_nro')
        ->get();


        $pagos=DB::table('pagos as p')
        ->join('inmuebles as i','i.id','=','p.inmueble_id')
        ->select('p.fec_pag as fechapago','p.cuota as cuota_nro','p.cuota_id as cuota_id',
        'p.total_pag as totalpagado','p.cuota as capitalcuota',
        DB::raw('0 as saldo'))
        ->where('p.inmueble_id','=',$id)
        ->orderBy('p.cuota')
        ->get();

        
        return view('inmueble.detalleCuotas',["cuotas"=>$cuotas, "pagos"=>$pagos,
        "cantCuotas"=>$cantCuotas,"id_cuota_pdf"=>$id_cuota_pdf]);
    }

    public function detalleCuotasInmPDF($id){
        
        //dd($id);
        //DETALLES DEL O LOS INMUEBLES

        $id_inmueble=DB::table('cuotas')
        ->select('inmueble_id')
        ->where('id','=',$id)
        ->first();
        $id_inmueble = $id_inmueble ->inmueble_id;

        $cantCuotas=DB::table('cuotas_det')
        ->select('cuota_nro')
        ->where('cuota_id','=',$id)
        ->count('cuota_nro');

        $cuotaCero=DB::table('cuotas_det')
        ->select('cuota_nro')
        ->where('cuota_id','=',$id)
        ->get();
        //dd($cuotaCero);
        if($cuotaCero[0]->cuota_nro == 0)
            $cantCuotas=$cantCuotas-1;
            else
            $cantCuotas=$cantCuotas;

        $cuotas=DB::table('cuotas as c')
        ->join('cuotas_det as cdet','cdet.cuota_id','=','c.id')
        ->join('inmuebles as i','c.inmueble_id','=','i.id')
        ->join('loteamientos as l','i.loteamiento_id','=','l.id')
        ->join('clientes as cli','c.cliente_id','=','cli.id')
        ->select('cdet.cuota_nro as cuota_nro','cdet.capital as capital','cdet.fec_vto as fec_vto',
        'i.descripcion as descripcion','cli.nombre as cliente','l.descripcion as urba','i.moneda as moneda')
        ->where('inmueble_id','=',$id_inmueble)
        ->orderBy('cdet.cuota_nro')
        ->get();
        //dd($cuotas);

        $pagos=DB::table('pagos as p')
        ->join('inmuebles as i','i.id','=','p.inmueble_id')
        ->select('p.fec_pag as fechapago','p.cuota as cuota_nro','p.cuota_id as cuota_id',
        'p.total_pag as totalpagado','p.cuota as capitalcuota',
        DB::raw('0 as saldo'))
        ->where('p.inmueble_id','=',$id_inmueble)
        ->orderBy('p.cuota')
        ->get();

        //dd($pagos);
        //return view('inmueble.detalleCuotas',["cuotas"=>$cuotas, "pagos"=>$pagos,"cantCuotas"=>$cantCuotas]);
        return $pdf= \PDF::loadView('inmueble.detalleCuotasPDF',["cuotas"=>$cuotas, "pagos"=>$pagos,"cantCuotas"=>$cantCuotas])
        ->setPaper('a4', 'portrait')
        ->stream('detalleCuotasInmPDF.pdf');
    }

    public function proformaPDF(Request $request)
    {
        //dd($request);
        $cuotas_arr=json_decode($request->cuotas_arr);
        $precio_inm=$request->precio_inm;
        $cliente=$request->cliente;
        //dd($cuotas_arr);
        return view('inmueble.impresion',["cuotas_arr"=>$cuotas_arr,
        "cliente"=>$cliente,"precio_inm"=>$precio_inm]);
    }

    public function destroy($id)
    {
        //dd($id);
        Producto::destroy($id);
        return Redirect::to("producto");
    }

    public function buscar_precios(Request $request)
    {
        /*listar los productos en ventana modal*/
        $producto_id = isset($request->producto_id)?$request->producto_id : null;

        $productos=DB::table('productos as p')
        ->join('precios_historico as ph','ph.producto_id','=','p.id')
        ->select('p.descripcion as producto','p.stock','p.precio_compra','p.precio_venta','ph.preciocompra_ant')
        ->where('p.id','=',$producto_id)
        ->get();

        if($productos->isEmpty())
        {
            $productos = "VACIO";
        }
        
        $precios=DB::table('compras as c')
        ->join('compras_det as cdet','c.id','=','cdet.compra_id')
        ->join('proveedores as p','p.id','=','c.proveedor_id')
        ->join('productos as pr','pr.id','=','cdet.producto_id')
        ->select('c.id','c.proveedor_id','cdet.precio','p.nombre as proveedor','c.fecha','pr.descripcion as producto')
        ->where('cdet.producto_id','=',$producto_id)
        ->orderBy('c.fecha','desc')
        ->get();

        if($precios->isEmpty())
        {
            $precios = "VACIO";
        }

        $consultas=DB::table('consultas as c')
        ->join('consultas_det as cdet','c.id','=','cdet.consulta_id')
        ->join('productos as p','cdet.producto_id','=','p.id')
        ->join('proveedores as pr','pr.id','=','c.proveedor_id')
        ->select('c.id','pr.nombre as proveedor','c.fecha','c.comentario','cdet.precio','cdet.precio_mayor')
        ->where('cdet.producto_id','=',$producto_id)
        ->orderBy('c.fecha','desc')
        ->get();

        if($consultas->isEmpty())
        {
            $consultas = "VACIO";
        }
//dd($precios);
        return view('producto.create',["productos"=>$productos,"precios"=>$precios,"consultas"=>$consultas]);

   }
}