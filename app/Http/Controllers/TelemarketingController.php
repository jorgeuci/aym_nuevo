<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Telemarketing;
use App\Models\ClienteSeguimiento;
use App\Models\User;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\NumerosEnLetras;
use DateTime;
use DB;
use PDF;

class TelemarketingController extends Controller
{
    public function index(Request $request)
    {
        if($request){
            
            //Traemos los recordatorios de fecha
            $fechas = DB::table('telemarketing')
            ->select('recordatorio','fecha','id')->get();
            //inicializamos en 0 un contador
            $i=0;
            //contamos la cantidad de fechas para nuestro for
            $c=count($fechas);
            //Este for es para ver si Recordatorio esta en null entonces toma como referencia fecha de carga
            for($i=0; $i<$c; $i++){
                //recorremos recordatorio
                $fecha_null = ($fechas[$i]->recordatorio);
                //si recordatorio es nul entra acá
                if($fecha_null == null){
                    //fecha de hoy
                    $fecha_hoy= Carbon::now('America/Asuncion');
                    //guardamos la fecha de carga
                    $fecha_cierre = new Carbon($fechas[$i]->fecha);                    
                    //dd($fecha_cierre);
                    //guardamos el id de esta fecha
                    $idfechacarga = ($fechas[$i]->id);                    
                    // restamos fecha actual y de fecha de carga
                    $diasDiferenciacarga = date_diff($fecha_cierre, $fecha_hoy)->format('%R%a');
                    //dd($diasDiferencia);
                    //si la diferencia es igual o mas de 10 se cambia de estado
                    if($diasDiferenciacarga >= 10){
                        //dd("Entro aca null");
                        $telemarketing= Telemarketing::findOrFail($idfechacarga);
                        $telemarketing->estado="CERRADO";
                        $telemarketing->update();
                    }
                }
                //dd($fecha_null);
            }
            //dd($fechas);
            //inicializamos un for con la cantidad de fechas
            for($i=0; $i<$c; $i++){
                //Fecha actual:
                $fecha_actual= Carbon::now('America/Asuncion');
                //guardamos cada fecha de recordatorio en esta variable
                $fecha_bd = new Carbon($fechas[$i]->recordatorio);
                //dd($fecha_bd);
                //guardamos el id de esta fecha
                $idfecharecord = ($fechas[$i]->id);
                //dd($idfecha." - ".$fecha_bd);
                // restamos fecha actual y el recordatorio
                $diasDiferenciarecord = date_diff($fecha_bd, $fecha_actual)->format('%R%a');
                //dd($diasDiferencia);
                if($diasDiferenciarecord >= 10){
                    //dd("Entro aca");
                    $telemarketing= Telemarketing::findOrFail($idfecharecord);
                    //$telemarketing = new Telemarketing();
                    $telemarketing->estado="CERRADO";
                    $telemarketing->update();
                }
            }

            $sql=trim($request->get('buscarTexto'));
            $telemarketing=DB::table('telemarketing as s')
            ->join('clientes as c','s.cliente_id','=','c.id')
            ->select('s.id as id','s.cliente_id as cliente_id','c.nombre as nombre',
            'c.num_documento as documento','c.telefono as telefono',
            's.fecha as fecha','s.consulta as consulta','s.respuesta as respuesta',
            's.respuesta as respuesta','s.observacion as observacion','s.estado as estado',
            's.user as user','s.recordatorio as recordatorio','c.telefono as telefono',
            's.myCheck as myCheck','s.user_id')
            ->where('c.nombre','LIKE','%'.$sql.'%')
            ->orwhere('c.num_documento','LIKE','%'.$sql.'%')
            ->orwhere('s.fecha','LIKE','%'.$sql.'%')
            ->orwhere('c.telefono','LIKE','%'.$sql.'%')
            ->orderBy('s.id','desc')
            ->paginate(10);
            //dd($telemarketing);
            /*listar los clientes en ventana modal*/
            $clientes=DB::table('clientes')
            ->select('id','nombre','telefono','num_documento','custcode')
            ->where('nombre','!=','0')
            //->where('idempresa','=',[$userlog])
            ->orderBy('id','asc')->get();
            
            $mytime= Carbon::now('America/Asuncion');   
            $fechaActual = $mytime->toDateString();

            $recordatorios=DB::table('telemarketing as s')
            ->join('clientes as c','s.cliente_id','=','c.id')
            ->select('s.id as id','s.cliente_id as cliente_id','c.nombre as nombre','c.num_documento as documento',
            's.fecha as fecha','s.user_id',
            's.consulta as consulta','s.respuesta as respuesta','s.respuesta as respuesta','s.observacion as observacion',
            's.estado as estado','s.user as user','s.recordatorio as recordatorio','c.telefono as telefono','s.myCheck as myCheck')
            ->whereBetween('s.recordatorio',[($fechaActual),($fechaActual)])
            ->orderBy('s.id','desc')
            ->paginate(10);
            //dd($telemarketing);
            return view('telemarketing.index',["recordatorios"=>$recordatorios,"telemarketing"=>$telemarketing,"clientes"=>$clientes,"fechaActual"=>$fechaActual,"buscarTexto"=>$sql]);
            
        }
       
    }

    public function create()
    {
        return view('telemarketing.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $telemarketing= new Telemarketing();
        $telemarketing->cliente_id = $request->cliente_id;

        $mytime= Carbon::now('America/Asuncion');

        $telemarketing->fecha = $mytime->toDateString();
        $telemarketing->consulta = $request->consulta;
        $telemarketing->respuesta = $request->respuesta;
        $telemarketing->observacion = $request->observacion;
        //dd($request->myCheck);
        if($request->myCheck == "Si"){
            $telemarketing->myCheck = $request->myCheck;
            $telemarketing->recordatorio = $request->recordatorio;
        }else {
            $telemarketing->myCheck = $request->myCheck;
            $telemarketing->recordatorio = NULL;
        }        
        //dd($telemarketing->recordatorio);
        $telemarketing->estado = "ABIERTO";
        $telemarketing->user = auth()->user()->name;
        $telemarketing->user_id = auth()->user()->id;
        //dd($telemarketing);
        $telemarketing->save();
        return Redirect::to("telemarketing")->with('msj2','REGISTRO GUARDADO');
    }

    public function update(Request $request)
    {
        $seguimiento= Telemarketing::findOrFail($request->id_seguimiento);
        $seguimiento->consulta = $request->consulta;
        $seguimiento->respuesta = $request->respuesta;
        $seguimiento->observacion = $request->observacion;
        if($request->myCheck == "Si"){
            $seguimiento->myCheck = $request->myCheck;
            $seguimiento->recordatorio = $request->recordatorio;
        }else {
            $seguimiento->myCheck = $request->myCheck;
            $seguimiento->recordatorio = NULL;
        } 
        $seguimiento->estado = "ABIERTO";
        $seguimiento->user = auth()->user()->name;
        $seguimiento->user_id = auth()->user()->id;
        
        $seguimiento->save();
        return Redirect::to("telemarketing")->with('msj2','REGISTRO ACTUALIZADO');
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    
    public function reportefechapdf(Request $request)
    {
        //RANGO DE FECHA
        $date1 = $request->fechapdfinicio;
        $date2 = $request->fechapdffin;        
        $cliente_id = $request->cliente_id;

        //DATOS DEL CLIENTE
        $client=DB::table('clientes as cli')
        ->select('cli.estado_civil','cli.sexo','cli.direccion','cli.telefono',
        'cli.nombre as cliente','cli.num_documento as documento')
        ->where('cli.id','=',$cliente_id)
        ->first();

        //Calculamos la edad del cliente
        $fechanacimiento = DB::select('select fecha_nacimiento from clientes where id = ?',[$cliente_id]);
        $fechanacimiento = $fechanacimiento[0]->fecha_nacimiento;
        $edadcliente = \Carbon\Carbon::parse($fechanacimiento)->age;

        //VENTAS EN RANGO DE FECHA POR MONEDA

        $ventas=DB::table('ventas as v')
        ->join('ventas_det as vdet','v.id','=','vdet.venta_id')
        ->join('clientes as c','c.id','=','v.cliente_id')
        ->join('users as u','u.id','=','v.user_id')
         ->select('v.id','v.fact_nro','v.iva5','v.iva10','v.ivaTotal','v.exenta','v.fecha',
         'v.total','v.estado','c.nombre','v.contable','v.nro_recibo','v.moneda');
        //$ventas=$ventas->where('v.moneda','=',"GS");
        $ventas=$ventas->where('v.cliente_id','=',$cliente_id);
        if(($date1 != null) && ($date2 != null))
        {
            $ventas=$ventas->whereBetween('v.fecha',[($date1),($date2)]);
        }
        $ventas=$ventas->groupBy('v.id','v.fact_nro','v.iva5','v.iva10','v.ivaTotal','v.exenta','v.fecha',
        'v.total','v.estado','c.nombre','v.contable','v.nro_recibo','v.moneda')
        ->get();

        //PRODUCTOS MAS VENDIDOS
        $productos = DB::table('ventas as v')
        ->join('ventas_det as vdet', 'v.id', '=', 'vdet.venta_id')
        ->join('productos as p', 'p.id', '=', 'vdet.producto_id')
        ->select('p.ArtCode', 'p.descripcion','p.precio_venta as precio','v.fecha', DB::raw('sum(vdet.cantidad) as total'));
        $productos=$productos->where('v.estado', '=', "0");
        $productos=$productos->where('v.cliente_id','=',$cliente_id);
        if(($date1 != null) && ($date2 != null))
        {
            $productos=$productos->whereBetween('v.fecha',[($date1),($date2)]);
        }
        $productos=$productos->groupBy('p.ArtCode', 'p.descripcion','p.precio_venta','v.fecha');
        $productos=$productos->orderBy('total', 'desc');
        $productos=$productos->get();

        //PRESUPUESTOS
        $presus = DB::table('presupuestos as v')
        ->join('presupuestos_det as vdet','v.id','=','vdet.venta_id')
        ->join('clientes as c','c.id','=','v.cliente_id')
        ->join('users as u','u.id','=','v.user_id')
        ->select('v.id','v.iva5','v.iva10','v.ivaTotal',
        'v.exenta','v.fecha','v.total','c.nombre','v.moneda');
        $presus=$presus->where('v.cliente_id','=',$cliente_id);
        if(($date1 != null) && ($date2 != null))
        {
            $presus=$presus->whereBetween('v.fecha',[($date1),($date2)]);
        }
        $presus=$presus->orderBy('v.id','desc');
        $presus=$presus->groupBy('v.id','v.iva5','v.iva10','v.ivaTotal',
        'v.exenta','v.fecha','v.total','c.nombre','v.moneda');
        $presus=$presus->get();

        $telemarketing=DB::table('telemarketing as s')
        ->join('clientes as c','s.cliente_id','=','c.id')
        ->select('s.id as id','s.cliente_id as cliente_id','c.nombre as nombre',
        'c.num_documento as documento','c.telefono as telefono',
        's.fecha as fecha','s.consulta as consulta','s.respuesta as respuesta',
        's.respuesta as respuesta','s.observacion as observacion','s.estado as estado',
        's.user as user','s.recordatorio as recordatorio','c.telefono as telefono',
        's.myCheck as myCheck','s.user_id');
        $telemarketing=$telemarketing->where('s.cliente_id','=',$cliente_id);
        if(($date1 != null) && ($date2 != null))
        {
            $telemarketing=$telemarketing->whereBetween('s.fecha',[($date1),($date2)]);
        }
        $telemarketing=$telemarketing->orderBy('s.id','desc');
        $telemarketing=$telemarketing->get();

        if(($date1 == null) || ($date2 == null))
        {
            $date1 = "VACIO";
        }
        
       //dd($telemarketing);
        
        return view('telemarketing.reporteClientes',['ventas' => $ventas,
        'client' =>$client,"edadcliente"=>$edadcliente,"productos"=>$productos,
        "presus"=>$presus,"telemarketing"=>$telemarketing,"date1"=>$date1,"date2"=>$date2]);
      
    }

    public function reportefechauserpdf(Request $request)
    {
        //dd($request);
        //Se obtienen las fechas de los inputs 
        $date1 = $request->fecha1;
        $date2 = $request->fecha2;
        //Se obtiene el usuario selecto
        $user_id = $request->user_id;
    
        $telemarketing=DB::table('telemarketing as s')
        ->join('clientes as c','s.cliente_id','=','c.id')
        ->join('users as u','s.user_id','=','u.id')
        ->select('s.id as id','s.cliente_id as cliente_id','c.nombre as nombre',
        'c.num_documento as documento','c.telefono as telefono',
        's.fecha as fecha','s.consulta as consulta','s.respuesta as respuesta',
        's.respuesta as respuesta','s.observacion as observacion','s.estado as estado',
        's.user as user','s.recordatorio as recordatorio','c.telefono as telefono',
        's.myCheck as myCheck','s.user_id','u.name as usuario');
        if($user_id != "0")
        {
            $telemarketing=$telemarketing->where('s.user_id','=',$user_id);
        }
        if(($date1 != null) && ($date2 != null))
        {
            $telemarketing=$telemarketing->whereBetween('s.fecha',[($date1),($date2)]);
        }
        $telemarketing=$telemarketing->orderBy('s.id','desc');
        $telemarketing=$telemarketing->get();

        if(($date1 == null) || ($date2 == null))
        {
            $date1 = "VACIO";
        }
        if($user_id != "0")
        {
            $nombreUser = User::findOrFail($user_id);
            $nombreUser = $nombreUser ->name;
        }
        else
        {
            $nombreUser  = "TODOS";
        }
        
       //dd($telemarketing);
        
        return view('telemarketing.reporteLlamadaUser',["telemarketing"=>$telemarketing,
        "date1"=>$date1,"date2"=>$date2,"nombreUser"=>$nombreUser]);     
    }
    
    //vista del reporte por fecha
    public function reporteFecha()
    {
        $users=DB::table('users')
        ->select('id','name')
        ->where('condicion','=','1')
        ->orderBy('name','asc')->get();

        $sucursales=DB::table('sucursales')
        ->select('id','sucursal')
        ->orderBy('id','asc')->get();

        return view('telemarketing.reporteFecha',["users"=>$users,"sucursales"=>$sucursales,"users"=>$users]);
    } 

    public function reporteFechaVenta()
    {
        $users=DB::table('users')
        ->select('id','name')
        ->where('condicion','=','1')
        ->orderBy('name','asc')->get();

        $sucursales=DB::table('sucursales')
        ->select('id','sucursal')
        ->orderBy('id','asc')->get();

        return view('telemarketing.reporteFechaVenta',["users"=>$users,"sucursales"=>$sucursales,"users"=>$users]);
    }

    public function edit(Request $request, $id)
    {      
        //Funcion para realizar el cambio de estado en la lectura 
        $seguimiento= Telemarketing::findOrFail($request->id_seguimiento2);

        if($seguimiento->estado=="CERRADO"){
            
            $seguimiento->estado= 'ABIERTO';
            $seguimiento->save();
            return Redirect::to("telemarketing")->with('msj2','REGISTRO ACTUALIZADO');
    
        } else{

            $seguimiento->estado= 'CERRADO';
            $seguimiento->save();
            return Redirect::to("telemarketing")->with('msj2','REGISTRO ACTUALIZADO');

        }   
               
    }

    public function destroy($id)
    {
        //dd($id);
        Telemarketing::destroy($id);
        return Redirect::to("telemarketing")->with('msj','REGISTRO ELIMINADO');
    }
    
    public function show($id)
    { 
        $cliente_idEdad = DB::select('select cliente_id from telemarketing where id = ?',[$id]);
        $cliente_idEdad = $cliente_idEdad[0]->cliente_id;

        $fechanacimiento = DB::select('select fecha_nacimiento from clientes where id = ?',[$cliente_idEdad]);
            $fechanacimiento = $fechanacimiento[0]->fecha_nacimiento;
            if($fechanacimiento !== NULL){
                //dd("entro aca");               
                $edadcliente = \Carbon\Carbon::parse($fechanacimiento)->age;
            }else  $edadcliente = "X";

        $telemarketing=DB::table('telemarketing as s')
        ->join('clientes as c','s.cliente_id','=','c.id')
        ->select('c.nombre as cliente','c.num_documento as documento','c.telefono as telefono',
        'c.direccion as direccion','c.estado_civil as estado_civil','c.sexo as sexo',
        's.fecha as fecha','s.consulta as consulta','s.respuesta as respuesta',
        's.observacion as observacion','s.recordatorio as recordatorio','s.estado as estado')
        ->where('s.id','=',$id)        
        ->orderBy('s.id','desc')
        ->first();
         
        return view('telemarketing.show',["telemarketing"=>$telemarketing, 'edadcliente'=>$edadcliente]);

    }
}