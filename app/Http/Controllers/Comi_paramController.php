<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comision_param;
use Illuminate\Support\Facades\Redirect;
use DB;
class Comi_paramController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request){
            //Buscador de texto en el view y tambien la consula para mostrar datos en el index
            $sql=trim($request->get('buscarTexto'));
            $sql = str_replace(" ", "%", $sql);
            $comi_param=DB::table('comi_param as s')
            //->join('empresas','clientes.idempresa','=','empresas.id')
            ->select('s.id as id','s.desde','s.hasta','s.porcentaje')
            ->where('s.porcentaje','LIKE','%'.$sql.'%')
            ->orderBy('s.id','asc')
            ->simplePaginate(10);

            //dd($clientes);
            return view('comi_param.index',["comi_param"=>$comi_param,"buscarTexto"=>$sql]);
            //return $clientes;
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $comi_param= new Comision_param();        
        $desde = str_replace(".", "", $request->desde);
        $comi_param->desde = str_replace(",", "", $desde);
        $hasta =  str_replace(".", "", $request->hasta);
        $comi_param->hasta =  str_replace(",", "", $hasta);
        $comi_param->porcentaje = str_replace(",", ".", $request->porcentaje);

        $comi_param->save();
        return Redirect::to("comi_param");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        $comi_param= Comision_param::findOrFail($request->id_comi_param);
        $desde = str_replace(".", "", $request->desde);
        $comi_param->desde = str_replace(",", "", $desde);
        $hasta =  str_replace(".", "", $request->hasta);
        $comi_param->hasta =  str_replace(",", "", $hasta);
        $comi_param->porcentaje = str_replace(",", ".", $request->porcentaje);

        $comi_param->save();
        return Redirect::to("comi_param");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //dd($id);
        Comision_param::destroy($id);
        return Redirect::to("comi_param");
    }
}