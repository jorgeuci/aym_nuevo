@extends('layouts.master')
@php
    $sis_desde="";
    $tit_desde='INMOBILIARIA';
    $sis_desde=session()->get('sis_desde');
    if ($sis_desde == "electro")
    {
        $tit_desde='ELECTRODOMESTICOS';
    }
@endphp

@section('title') Cotizaciones @endsection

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
        @slot('li_1') INICIO @endslot
        @slot('title') {{config('global.nombre_empresa')}} @endslot
    @endcomponent
    <main class="main">
            <!-- Breadcrumb -->
        <div class="container-fluid">
                <!-- Ejemplo de tabla Listado -->
                <div class="card">
                    <div class="card-header">
                       <h2>Lista de Cotizaciones</h2><br/>
                        <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                            data-bs-target="#abrirmodal">Agregar Cotización</button><br>
                        @if(session()->has('msj'))
                        <div class="alert alert-danger" role="alert">{{session('msj')}}</div>
                        @endif
                        @if(session()->has('msj2'))
                        <div class="alert alert-success" role="alert">{{session('msj2')}}</div>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">                                                            
                                    <thead>                            
                                            <tr>        
                                            <th  data-priority="1">Editar</th>
                                            <th  data-priority="1">Borrar</th>
                                            <th  data-priority="1">Fecha</th> 
                                            <th  data-priority="1">Compra</th> 
                                            <th  data-priority="1">Venta</th>                                                                      
                                            <th  data-priority="1">Moneda</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                         @foreach($cotizaciones as $cot)
                                            <!-- El if realiza el filtro de datos de acuerdo a la empresa del usuario logueado
                                            Asi cada usuario solo puede ver datos de su empresa -->
                                        
                                            <tr>          
                                                <td>                                    
                                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#borrarRegistro"
                                                        data-delete-url="{{ route('cotizacion.destroy', $cot->id) }}" data-fecha-borrar="{{$cot->fecha}}">
                                                        <i class="fa fa-times fa-1x"></i> Borrar
                                                    </button>                                    
                                                </td>                                                                         
                                                <td>
                                                    <button type="button" class="btn btn-info btn-sm" data-id_cotizacion="{{$cot->id}}" 
                                                    data-valCompra="{{$cot->valCompra}}" data-valVenta="{{$cot->valVenta}}" data-fecha="{{$cot->fecha}}"
                                                    data-moneda="{{$cot->moneda}}" data-bs-toggle="modal" data-bs-target="#abrirmodalEditar">
                                                    <i class="fa fa-edit fa-1x"></i> Editar
                                                    </button> &nbsp;         
                                                <td>{{$cot->fecha}}</td>
                                                <td>{{$cot->valCompra}}</td>
                                                <td>{{$cot->valVenta}}</td>
                                                <td>{{$cot->moneda}}</td>                                                   
                                                                              
                                            </tr>  
                                        @endforeach
                                    
                                    </tbody>
                                </table>
                                
                            </div> 
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small>Mostrando {{ $cotizaciones->firstItem() ?? 0 }}–{{ $cotizaciones->lastItem() ?? 0 }} de {{ $cotizaciones->total() }} cotizaciones</small>
                                {{ $cotizaciones->links() }}
                            </div>
                            @include('cotizacion.delete')
                        </div> 
                        
                    </div>
                </div>
                <!-- Fin ejemplo de tabla Listado -->
                <!--Inicio del modal agregar-->
                <div class="modal fade" id="abrirmodal" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalScrollableTitle">Nueva Cotización</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{route('cotizacion.store')}}" method="post" class="form-horizontal">
                                
                                        {{csrf_field()}}
                                        
                                        @include('cotizacion.form')

                                    </form>                                    
                                </div>
                                
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->


                <!--Inicio del modal actualizar-->

                <div class="modal fade" id="abrirmodalEditar" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalScrollableTitle">Actualizar Cotización</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{route('cotizacion.update','test')}}" method="post" class="form-horizontal">
                                        
                                        {{method_field('patch')}}
                                        {{csrf_field()}}

                                        <input type="hidden" id="id_cotizacion" name="id_cotizacion" value="">
                                        
                                        @include('cotizacion.form')

                                    </form>                                  
                                </div>
                                
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->

        </div><br>   
                     
    </main>

@endsection
@section('script')
        
<script>
    /*EDITAR MARCA EN VENTANA MODAL*/
    $('#abrirmodalEditar').on('show.bs.modal', function (event) {
        
        /*el button.data es lo que está en el button de editar*/
        var button = $(event.relatedTarget)
        
        var valCompra_modal_editar = button.data('valCompra')
        var valVenta_modal_editar = button.data('valVenta')
        var moneda_modal_editar = button.data('moneda')
        var fecha_modal_editar = button.data('fecha')
        var id_cotizacion = button.data('id_cotizacion')
        var modal = $(this)
        console.log(button.data('valCompra'));
        // modal.find('.modal-title').text('New message to ' + recipient)
        /*los # son los id que se encuentran en el formulario*/
        modal.find('.modal-body #valCompra').val(valCompra_modal_editar);
        modal.find('.modal-body #valVenta').val(valVenta_modal_editar);
        modal.find('.modal-body #moneda').val(moneda_modal_editar);
        modal.find('.modal-body #fecha').val(fecha_modal_editar);
        modal.find('.modal-body #id_cotizacion').val(id_cotizacion);
    })

    $('#borrarRegistro').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var modal = $(this);
        modal.find('form').attr('action', button.data('delete-url'));
        modal.find('.cotizacion-fecha').text(button.data('fecha-borrar'));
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
    <script>
        $('#datatable').DataTable({
            paging: false,
            searching: false,
            ordering: false,
            info: false
        });
    </script>
@endsection