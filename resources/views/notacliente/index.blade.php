@extends('layouts.master')

@section('title') Notas de Crédito @endsection

@section('css') 
        <!-- DataTables -->        
        <link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.css')}}">
        <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
        <meta name='csrf-token' content="{{ csrf_token() }}">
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

                <h2>Nota de crédito</h2><br />
                @if(session()->has('msj'))
                <div class="alert alert-danger" role="alert">{{session('msj')}}</div>
                @endif
                @if(session()->has('msj2'))
                <div class="alert alert-success" role="alert">{{session('msj2')}}</div>
                @endif
                <a href="notacliente/create">
                    <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                        data-bs-target="#abrirmodal">Agregar Nota de Crédito</button></a>
            </div>

            <div class="card-body">
                <div class="form-group row">
                    <div class="col-md-6">
                        {!!Form::open(array('url'=>'notacliente','method'=>'GET','autocomplete'=>'off','role'=>'search'))!!}
                        <div class="input-group">

                            <input type="text" name="buscarTexto" class="form-control" placeholder="Buscar texto"
                                value="{{$buscarTexto}}">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                        </div>
                        {{Form::close()}}
                    </div>
                </div><br>
                <div class="table-rep-plugin">
                    <div class="table-responsive mb-0" data-pattern="priority-columns">
                        <table id="tech-companies-1" class="table table-striped">
                            <thead>
                                <tr>
                                    <th data-priority="1">Editar</th>
                                    <th data-priority="1">Imprimir</th>
                                    <th data-priority="1">Ver</th>
                                    <th data-priority="1">Fecha</th>
                                    <th data-priority="1">N° nota</th>
                                    <th data-priority="1">N° Factura</th>
                                    <th data-priority="1">Cliente</th>
                                    <th data-priority="1">Total</th>
                                    <th data-priority="1">Estado</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($notacliente as $ven)
                                <!-- El if realiza el filtro de datos de acuerdo a la empresa del usuario logueado
                                            Asi cada usuario solo puede ver datos de su empresa -->

                                <tr>                                  
                                    <td>
                                        <a
                                            href="{{URL::action('App\Http\Controllers\NotaClienteController@editarNota', $ven->id)}}">
                                            <button type="button" class="btn btn-warning btn-sm">
                                                <i class="fa fa-edit fa-1x"></i> Editar
                                            </button>
                                        </a>
                                    </td>
                                    <td>
                                        <a
                                            href="{{URL::action('App\Http\Controllers\NotaClienteController@imprimirNota', $ven->id)}}" target="_blank">
                                            <button type="button" class="btn btn-success btn-sm">
                                                <i class="fa fa-success fa-1x"></i> Imprimir
                                            </button>
                                        </a>
                                    </td>                                 
                                   
                                    <td>
                                        <a
                                            href="{{URL::action('App\Http\Controllers\NotaClienteController@detalleNota', $ven->id)}}">
                                            <button type="button" class="btn btn-info btn-sm">
                                                <i class="fa fa-info fa-1x"></i> Detalles
                                            </button>
                                        </a>
                                    </td>
                                    <td>{{ date('d-m-Y', strtotime($ven->fecha)) }}</td>
                                    <td>{{$ven->nro_orden}}</td>
                                    <td>{{$ven->nro_factura}}</td>
                                    <td>{{$ven->nombre}}</td>
                                    <td>Gs. {{number_format(($ven->total), 0, ",", ".")}}</td>     
                                    <td>                                      
                                        @if($ven->estado==0)
                                            <button type="button" class="btn btn-primary btn-sm" >
                                                <i class="fa fa-success fa-1x"></i> Registrado
                                            </button>

                                        @elseif($ven->estado==1)
                                        <button type="button" class="btn btn-danger btn-sm" >
                                                <i class="fa fa-success fa-1x"></i> Anulado
                                            </button>
                                            @else
                                            <button type="button" class="btn btn-success btn-sm" >
                                                <i class="fa fa-success fa-1x"></i> Aplicado
                                            </button>
                                        @endif                                        
                                    </td>                                     
                                 </tr>  
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                {{$notacliente->render()}}
            </div>
        </div>
        <!-- Fin ejemplo de tabla Listado -->
    </div>

   <!-- CAMBIAR DE ESTADO -->
             <div class="modal fade" id="cambiarEstadoVenta" data-bs-backdrop="static" data-bs-keyboard="false"
                tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="staticBackdropLabel">Cambiar Estado de la O.Venta</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{route('notacliente.edit','test')}}" method="GET">
                                
                                {{csrf_field()}} 

                                <input type="text" id="id_nota" name="id_nota" value="">

                                <p>¿Estas seguro de cambiar el estado?</p>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                                    <button type="submit" class="btn btn-primary">Aceptar</button>
                                </div>

                            </form>
                        </div>                                    
                    </div>
                </div>
            </div>   
    </div>
</main>

@endsection
@section('script')

    <script>
         /*INICIO ventana modal para cambiar estado de orden venta*/
        
        $('#cambiarEstadoVenta').on('show.bs.modal', function (event) {
       
       //console.log('modal abierto');
       
       var button = $(event.relatedTarget) 
       var id_nota = button.data('id_nota')
       var modal = $(this)
       // modal.find('.modal-title').text('New message to ' + recipient)
       
       modal.find('.modal-body #id_nota').val(id_nota);
       })
        
       /*FIN ventana modal para cambiar estado de la compra*/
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