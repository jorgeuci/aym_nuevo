@extends('layouts.master')

@section('title') Clientes @endsection

@section('css') 
        <!-- DataTables -->        
        <link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.css')}}">
        <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@component('components.breadcrumb')
        @slot('li_1') Tables @endslot
        @slot('title') {{config('global.nombre_empresa')}} @endslot
    @endcomponent
<main class="main">
 <!-- Breadcrumb -->
    <div class="container-fluid">
        <!-- Ejemplo de tabla Listado -->
        <div class="card">

            <div class="card-body">
                <h4 class="text-left">Detalle de Consulta de Precio</h4><br/>
            
                <div class="form-group row">
                    <label class="col-md-2 form-control-label"><b>Proveedor:</b></label>
                    <div class="col-md-3">
                            <p>{{$consultas->proveedor}}</p>     
                    </div>
                    <label class="col-md-2 form-control-label"><b>Fecha:</b></label>
                    <div class="col-md-3">
                            <p>{{ date('d-m-Y', strtotime($consultas->fecha)) }}</p>     
                    </div>
                </div>

        <div class="form-group row border">

              <h3>Detalles</h3>

              <div class="table-responsive col-md-12">
                <table id="detalles" class="table table-bordered table-striped table-sm">
                <thead>
                    <tr class="bg-info">
                        <th>Producto</th>
                        <th>Precio Unidad(Gs.)</th>                        
                        <th>Precio por Mayor (Gs.)</th>
                    </tr>
                </thead>

                <tbody>
                   
                   @foreach($detalles as $det)

                    <tr>
                      <td>{{$det->producto}}</td>
                      <td>Gs. {{number_format(($det->precio), 0, ",", ".")}}</td>
                      <td>Gs. {{number_format(($det->precio_mayor), 0, ",", ".")}}</td>
                    </tr> 


                   @endforeach
                   
                </tbody>
                
                
                </table>
              </div>
            
            </div>
        </div>  
    </div>
    <!-- Fin ejemplo de tabla Listado -->    
</main>

@endsection