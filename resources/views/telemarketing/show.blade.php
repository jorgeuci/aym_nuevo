@extends('layouts.master')

@section('title') Seguimiento @endsection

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
            <div class="card-header">
                <h2>Detalle de Informe</h2><br/>                     
            </div>

            <div class="card-body">
                <h4 class="text-left">Datos del Cliente</h4><br/>
                <div class="form-group row">
                    <label class="col-md-2 form-control-label"><b>Nombre y Apellido:</b></label>
                    <div class="col-md-3">
                            <p>{{$telemarketing->cliente}}</p>     
                    </div>
                    <label class="col-md-2 form-control-label"><b>Documento N°:</b></label>
                    <div class="col-md-3">
                            <p>{{$telemarketing->documento}}</p>     
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-2 form-control-label"><b>Dirección:</b></label>
                    <div class="col-md-3">
                            <p>{{$telemarketing->direccion}}</p>     
                    </div>
                    <label class="col-md-2 form-control-label"><b>Teléfono:</b></label>
                    <div class="col-md-3">
                            <p>{{$telemarketing->telefono}}</p>     
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-2 form-control-label"><b>Estado Civil:</b></label>
                    <div class="col-md-2">
                            <p>{{$telemarketing->estado_civil}}</p>     
                    </div>
                    <label class="col-md-2 form-control-label"><b>Sexo:</b></label>
                    <div class="col-md-2">
                            <p>{{$telemarketing->sexo}}</p>     
                    </div>
                    <label class="col-md-1 form-control-label"><b>Edad:</b></label>
                    <div class="col-md-1">
                            <p>{{$edadcliente}}</p>     
                    </div>
                </div>

                <h4 class="text-left">Detalles</h4><br/>
                  <div class="form-group row">
                        <label class="col-md-2 form-control-label"><b>Fecha de carga:</b></label>
                        <div class="col-md-4">
                              <p>{{ date('d/m/Y', strtotime($telemarketing->fecha))}}</p>     
                        </div>
                        <label class="col-md-2 form-control-label"><b>Estado:</b></label>
                        <div class="col-md-4">
                              <p>{{$telemarketing->estado}}</p>     
                        </div>
                  </div>
                  <div class="form-group row">
                        <label class="col-md-3 form-control-label"><b>Consulta:</b></label>
                        <div class="col-md-7">
                              <p>{{$telemarketing->consulta}}</p>     
                        </div>
                  </div>
                  <div class="form-group row">
                        <label class="col-md-3 form-control-label"><b>Observación:</b></label>
                        <div class="col-md-7">
                              <p>{{$telemarketing->observacion}}</p>     
                        </div>
                  </div>
                  <div class="form-group row">
                        <label class="col-md-3 form-control-label"><b>Llamar de vuelta:</b></label>
                        <div class="col-md-7">
                              @if($telemarketing->recordatorio != NULL)
                                    <p>{{ date('d/m/Y', strtotime($telemarketing->recordatorio))}}</p>  
                                    @else   
                                    <p>Sin fecha de recordatorio</p> 
                              @endif     
                        </div>
                  </div>


            </div> 
        </div>  
    </div>
    <!-- Fin ejemplo de tabla Listado -->    
</main>

@endsection