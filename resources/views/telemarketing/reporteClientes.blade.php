@extends('layouts.master')

@section('title') Reporte de Cliente @endsection

@section('css') 
        <!-- DataTables -->        
        <link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.css')}}">
        <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
        <style>
            .btn-toolbar {
                display: none !important;
            }
        </style>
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
                <h2>Seguimiento al Cliente</h2><br/>  
                @if ($date1 != "VACIO")
                    <h4>DESDE: {{ date('d/m/Y', strtotime($date1))}} HASTA: {{ date('d/m/Y', strtotime($date2))}}</h4>
                @else
                    <h4>FECHA: SIN SELECCIONAR</p>
                @endif
            </div>
            <div class="card-body">
                <h4 class="text-left">Datos del Cliente</h4><br/>
            
                <div class="form-group row">
                    <label class="col-md-2 form-control-label"><b>Nombre y Apellido:</b></label>
                    <div class="col-md-3">
                            <p>{{$client->cliente}}</p>     
                    </div>
                    <label class="col-md-2 form-control-label"><b>Documento N°:</b></label>
                    <div class="col-md-3">
                            <p>{{$client->documento}}</p>     
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-2 form-control-label"><b>Dirección:</b></label>
                    <div class="col-md-3">
                            <p>{{$client->direccion}}</p>     
                    </div>
                    <label class="col-md-2 form-control-label"><b>Teléfono:</b></label>
                    <div class="col-md-3">
                            <p>{{$client->telefono}}</p>     
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-2 form-control-label"><b>Estado Civil:</b></label>
                    <div class="col-md-2">
                            <p>{{$client->estado_civil}}</p>     
                    </div>
                    <label class="col-md-2 form-control-label"><b>Sexo:</b></label>
                    <div class="col-md-2">
                            <p>{{$client->sexo}}</p>     
                    </div>
                    <label class="col-md-1 form-control-label"><b>Edad:</b></label>
                    <div class="col-md-1">
                            <p>{{$edadcliente}}</p>     
                    </div>
                </div>
                <h4 class="text-left">Llamadas al Cliente</h4><br/>
                <div class="table-rep-plugin">
                    <div class="table-responsive mb-0" data-pattern="priority-columns">
                        <table id="datatable4" class="display table table-bordered dt-responsive nowrap w-100">
                            <thead>                            
                                <tr>  
                                    <th>Ver</th> 
                                    <th>Fecha</th>
                                    <th>Consulta</th>
                                    <th>Respuesta</th>
                                    {{-- <th>Estado</th> --}}
                                    <th>Seguidor</th> 
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($telemarketing as $s)
                                     
                                    @if($s->estado == "CERRADO")
                                    <tr class="table-danger">
                                    @endif 
                                    @if($s->estado == "ABIERTO")
                                        <tr class="table-success">
                                    @endif            
                                    <td>  
                                        <a href="{{URL::action('App\Http\Controllers\TelemarketingController@show',$s->id)}}">
                                            <button type="button" class="btn btn-warning btn-sm">
                                                <i class="fa fa-eye fa-1x"></i> Ver
                                            </button> &nbsp;
                                        </a>
                                    </td>      
                                    <td>{{ date('d/m/Y', strtotime($s->fecha))}}</td>
                                    <td>{{$s->consulta}}</td>
                                    <td>{{$s->respuesta}}</td>
                                    {{-- <td>    
                                        @if((auth()->user()->id == $s->user_id) || (auth()->user()->idrol == 1))  
                                            @if($s->estado == "ABIERTO")
                                                <button type="button" class="btn btn-success btn-sm" data-id_seguimiento2="{{$s->id}}"  data-bs-toggle="modal" data-bs-target="#cambiarEstado">
                                                    <i class="fa fa-check fa-1x"></i> ABIERTO
                                                </button>                                            

                                                @else
                                                <button type="button" class="btn btn-danger btn-sm" data-id_seguimiento2="{{$s->id}}"  data-bs-toggle="modal" data-bs-target="#cambiarEstado">
                                                    <i class="fa fa-times fa-1x"></i> CERRADO
                                                </button>                                       

                                            @endif
                                        @else
                                            @if($s->estado == "ABIERTO")
                                                <button disabled type="button" class="btn btn-success btn-sm">
                                                    <i class="fa fa-check fa-1x"></i> ABIERTO
                                                </button>                                            

                                                @else
                                                <button disabled type="button" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-times fa-1x"></i> CERRADO
                                                </button>
                                            @endif
                                        @endif
                                    </td> --}}
                                    <td>{{$s->user}}</td>
                                @endforeach
                            
                            </tbody>
                        </table>
                    </div> 
                </div>
                <h4 class="text-left">Compras del Cliente</h4><br/>
                <div class="table-rep-plugin">
                    <div class="table-responsive mb-0" data-pattern="priority-columns">
                        <table id="datatable1" class="display table table-bordered dt-responsive nowrap w-100">
                            <thead>                            
                                <tr>   
                                    <th  data-priority="1">Ver Detalle</th>
                                    <th  data-priority="1">Fact. / Orden N°</th>
                                    <th  data-priority="1">Fecha</th>                                    
                                    <th  data-priority="1">Total</th>
                                    <th  data-priority="1">Iva</th>
                                    <th  data-priority="1">Estado</th>
                                    
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($ventas as $ven)
                                    <!-- El if realiza el filtro de datos de acuerdo a la empresa del usuario logueado
                                    Asi cada usuario solo puede ver datos de su empresa -->
                                
                                    <tr>    
                                        <td>                                     
                                            <a href="{{URL::action('App\Http\Controllers\FacturaController@show', $ven->id)}}">
                                                <button type="button" class="btn btn-success btn-sm" >
                                                    <i class="fa fa-success fa-1x"></i> Detalles
                                                </button>
                                            </a>
                                        </td>                                        
                                        @if($ven->contable == 1)
                                            <td>{{$ven->fact_nro}}</td>
                                        @else
                                            <td>{{$ven->nro_recibo}}</td>
                                        @endif
                                        <td>{{ date('d/m/Y', strtotime($ven->fecha))}}</td>
                                        @if($ven->moneda == "GS")
                                            <td>Gs. {{number_format(($ven->total), 0, ",", ".")}}</td>
                                            <td>Gs. {{number_format(($ven->total/11), 0, ",", ".")}}</td>
                                        @else
                                            <td>USD. {{number_format(($ven->total), 2, ".", "")}}</td>
                                            <td>USD. {{number_format(($ven->total/11), 2, ".", "")}}</td>
                                        @endif
                                        <td>                                      
                                            @if($ven->estado==0)
                                                <button type="button" class="btn btn-primary btn-sm" >
                                                    <i class="fa fa-success fa-1x"></i> Registrado
                                                </button>

                                            @else
                                            <button type="button" class="btn btn-danger btn-sm" >
                                                    <i class="fa fa-success fa-1x"></i> Anulado
                                                </button>

                                            @endif                                            
                                        </td> 
                                    </tr> 
                                @endforeach
                            
                            </tbody>
                        </table>
                    </div> 
                </div> 
                <h4 class="text-left">Productos más comprados</h4><br/>
                <div class="table-rep-plugin">
                    <div class="table-responsive mb-0" data-pattern="priority-columns">
                        <table id="datatable2" class="display table table-bordered dt-responsive nowrap w-100">
                            <thead>                            
                                <tr>   
                                    <th  data-priority="1">Código</th>
                                    <th  data-priority="1">Producto</th>
                                    <th  data-priority="1">Fecha</th>                                    
                                    <th  data-priority="1">Precio</th>
                                    <th  data-priority="1">Cantidad</th>     
                                    <th  data-priority="1">Total</th>                                
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($productos as $pro)
                                    <!-- El if realiza el filtro de datos de acuerdo a la empresa del usuario logueado
                                    Asi cada usuario solo puede ver datos de su empresa -->
                                
                                    <tr>    
                                        <td>{{$pro->ArtCode}}</td>                                        
                                        <td>{{$pro->descripcion}}</td>
                                        <td>{{ date('d/m/Y', strtotime($pro->fecha))}}</td>
                                        <td>{{number_format(($pro->precio), 0, ",", ".")}}</td>
                                        <td>{{$pro->total}}</td>
                                        <td>{{number_format(($pro->precio * $pro->total), 0, ",", ".")}}</td>
                                    </tr> 
                                @endforeach
                            
                            </tbody>
                        </table>
                    </div> 
                </div> 
                <h4 class="text-left">Presupuestos</h4><br/>
                <div class="table-rep-plugin">
                    <div class="table-responsive mb-0" data-pattern="priority-columns">
                        <table id="datatable3" class="display table table-bordered dt-responsive nowrap w-100">                           
                            <thead>                            
                                <tr> 
                                    <th  data-priority="1">Ver Detalle</th>
                                    <th  data-priority="1">Fecha</th>
                                    <th  data-priority="1">Total</th>
                                    <th  data-priority="1">Iva</th>                                            
                                </tr>
                            </thead>
                            <tbody>

                                    @foreach($presus as $ven)
                                    <!-- El if realiza el filtro de datos de acuerdo a la empresa del usuario logueado
                                    Asi cada usuario solo puede ver datos de su empresa -->
                                
                                    <tr>            
                                        <td>                                     
                                            <a href="{{URL::action('App\Http\Controllers\PresupuestoController@show', $ven->id)}}">
                                                <button type="button" class="btn btn-success btn-sm" >
                                                    <i class="fa fa-success fa-1x"></i> Detalles
                                                </button>
                                            </a>
                                        </td>
                                        <td>{{ date('d/m/Y', strtotime($ven->fecha))}}</td>
                                        @if($ven->moneda == "GS")
                                            <td>Gs. {{number_format(($ven->total), 0, ",", ".")}}</td>
                                            <td>Gs. {{number_format(($ven->ivaTotal), 0, ",", ".")}}</td>
                                        @else
                                            <td>USD. {{number_format(($ven->total), 2, ".", "")}}</td>
                                            <td>USD. {{number_format(($ven->ivaTotal), 2, ".", "")}}</td>
                                        @endif                                            
                                    </tr>   
                               @endforeach
                           
                           </tbody>
                        </table>
                    </div> 
                </div>
            </div>  
        </div>  
    </div>
    <!-- Fin ejemplo de tabla Listado -->    
</main>

@endsection
@section('script')  


<script>
    $(document).ready(function() {
        $('#datatable1').DataTable({
            "order": [[1, 'desc']]  // Ordenar por la tercera columna (índice 2) de forma ascendente
            // Otras opciones específicas para datatable1
        });
        $('#datatable2').DataTable({
            "order": [[4, 'desc']]  // Ordenar por la tercera columna (índice 2) de forma ascendente
            // Otras opciones específicas para datatable2
        });
        $('#datatable3').DataTable({
            "order": [[2, 'desc']]  // Ordenar por la tercera columna (índice 2) de forma ascendente
            // Otras opciones específicas para datatable3
        });
        $('#datatable4').DataTable({
            "order": [[1, 'desc']]  // Ordenar por la tercera columna (índice 2) de forma ascendente
            // Otras opciones específicas para datatable4
        });
    });
</script>

    <!-- Plugins js -->
    <script src="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/table-responsive.init.js')}}"></script> 
        <!-- Required datatable js -->
    <script src="{{ URL::asset('/assets/libs/datatables/datatables.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/jszip/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/pdfmake/pdfmake.min.js') }}"></script>
    <!-- Datatable init js -->
    <script src="{{ URL::asset('/assets/js/pages/datatables.init.js') }}"></script>
@endsection