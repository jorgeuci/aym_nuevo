<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;
use App\Models\Consulta;
use App\Models\Consulta_det;
use App\Models\Producto;
use App\Models\Precio_historico;
use App\Models\User;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\NumerosEnLetras;
use DateTime;
use DB;
use PDF;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $consultas=DB::table('consultas as c')
        ->join('consultas_det as cdet','c.id','=','cdet.consulta_id')
        ->join('users as u','u.id','=','c.user_id')
        ->join('proveedores as p','p.id','=','c.proveedor_id')
        ->select('c.id','p.nombre as proveedor','c.fecha','c.comentario','u.name as user')
        ->orderBy('c.id','desc')
        ->groupBy('c.id','p.nombre','c.fecha','c.comentario','u.name')
        ->get();            

        return view('consulta.index',["consultas"=>$consultas]);
    }


    public function create()
    {
        return view('consulta.create');
    }

    public function getProductosConsulta(Request $request)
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
        try{

            DB::beginTransaction();

            $fecha_hoy= Carbon::now('America/Asuncion');

            $Consulta = new Consulta();
            $Consulta->fecha = isset($request->fecha) ? $request->fecha :$fecha_hoy->toDateString();
            $Consulta->proveedor_id = $request->proveedor_id;
            $Consulta->comentario = isset($request->comentario) ? $request->comentario : "NINGUNO";
            $Consulta->user_id = auth()->user()->id;

            $Consulta->save();
            //DETALLES DE LA CONSULTA
            $producto_id=$request->producto_id;
            $precio = isset($request->precio) ? str_replace(".", "", $request->precio) : 0;
            $precio = str_replace(",", "", $precio);
            if($request->precio_mayor != null)
            {
                $precio_mayor = str_replace(".", "", $request->precio_mayor);
                $precio_mayor = str_replace(".", "", $precio_mayor);
            }
                
            else
                $precio_mayor = 0;
           //dd($precio_mayor);
            $cont=0;

             while($cont < count($producto_id)){

                $detalle = new Consulta_det();
                /*enviamos valores a las propiedades del objeto detalle*/
                /*al idConsulta del objeto detalle le envio el id del objeto Consulta, que es el objeto que se ingresó en la tabla consultas de la bd*/
                $detalle->consulta_id = $Consulta->id;
                $detalle->producto_id = $producto_id[$cont];
                $detalle->precio = str_replace(".", "", $precio[$cont]);   
                $detalle->precio_mayor = str_replace(".", "", $precio_mayor[$cont]); 
                $detalle->save();               
               
                $cont=$cont+1;                
            }
                
            DB::commit();

        } catch(Exception $e){
            
            DB::rollBack();
        }

        return Redirect::to('consulta');
    }

    public function show($id)
    {
        $consultas=DB::table('consultas as c')
        ->join('consultas_det as cdet','c.id','=','cdet.consulta_id')
        ->join('proveedores as p','p.id','=','c.proveedor_id')
        ->select('c.id','p.nombre as proveedor','c.fecha','c.comentario')
        ->where('c.id','=',$id)
        ->orderBy('c.id', 'desc')
        ->first();

        /*mostrar detalles*/
        $detalles=DB::table('consultas_det as cdet')
        ->join('productos as p','cdet.producto_id','=','p.id')
        ->select('cdet.id','cdet.producto_id','p.descripcion as producto',
        'cdet.precio','cdet.precio_mayor')
        ->where('cdet.consulta_id','=',$id)
        ->orderBy('cdet.id', 'desc')->get();

        
        return view('consulta.show',['consultas' => $consultas,'detalles' =>$detalles]);
    }


    public function destroy($id)
    {
         try{

            DB::beginTransaction();

            $consultas = DB::table('consultas as c')
            ->select('id')
            ->where('c.id', '=', $id)
            ->first();

            if(isset($consultas)){
                $consultas_det = DB::table('consultas_det as cdet')
                ->select('id')
                ->where('cdet.consulta_id', '=', $id)
                ->get();

                for ($i = 0; $i < sizeof($consultas_det); $i++) 
                {
                    Consulta_det::destroy($consultas_det[$i]->id);
                }
                Consulta::destroy($id);
            }

            DB::commit();

        } catch(Exception $e){
            
            DB::rollBack();
        }

        return Redirect::to('consulta')->with('msj2', 'REGISTRO ELIMINADO');
    }


}
