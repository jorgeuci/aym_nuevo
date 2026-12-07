@extends('layouts.master')

@section('title') Informe @endsection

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
        @slot('li_1') INICIO @endslot
        @slot('title') {{config('global.nombre_empresa')}} @endslot
    @endcomponent
    <main class="main">
            <!-- Breadcrumb -->
        <div class="container-fluid">
                <!-- Ejemplo de tabla Listado -->
                <div class="card">
                    <div class="card-header">
                       <h2>Reporte de Comision</h2><br/>
                        @if(session()->has('msj'))
                        <div class="alert alert-danger" role="alert">{{session('msj')}}</div>    
                        @endif
                        @if(session()->has('msj2'))
                            <div class="alert alert-success" role="alert">{{session('msj2')}}</div>    
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-md-12">
                                <form id="detalle_pdf" action="{{route('reporteComisionPDF')}}" method="POST">
                                    {{csrf_field()}}
                                    <!-- FECHAS DE INICIO Y FIN  -->
                                    <div class="row mb-2">
                                        <label for="horizontal-firstname-input" class="col-sm-1 col-form-label">Inicio</label>
                                        <div class="col-sm-4">
                                            <input type="date" id="fecha1" name="fecha1" class="form-control">
                                        </div>
                                        <label for="horizontal-firstname-input" class="col-sm-1 col-form-label">Fin</label>
                                        <div class="col-sm-3">
                                            <input type="date" id="fecha2" name="fecha2" class="form-control">
                                        </div>
                                        <div class="mb-5">
                                            <label class="col-md-4 form-control-label" for="cantidad">Vendedor/a</label>
                                            <div class="col-md-5">
                                                <select style= "width:280px" class="form-control" name="vendedor_id" id="vendedor_id">  
                                                    <option disabled value="0">Seleccione</option>                     
                                                    @foreach($empleados as $v)                                    
                                                        <option value="{{$v->id}}">{{$v->nombre}}</option>                                        
                                                    @endforeach
                                                </select>                                
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-danger float-left"><i class="fa fa-file fa-1x"></i> Generar PDF</button>
                                    </div>
                                </form>                             
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                                <h3>Lista de Comisiones</h3>
                                <div class="table-rep-plugin">
                                    <div class="table-responsive mb-0" data-pattern="priority-columns">
                                        <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">                                                            
                                            <thead>
                                                <tr>
                                                    <th data-priority="1">Borrar</th>
                                                    <th data-priority="1">Fecha</th>
                                                    <th data-priority="1">Vendedor</th>
                                                    <th data-priority="1">Comisión</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($comisiones as $ven)
                                                <tr>
                                                    <td>                                    
                                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#borrarRegistro-{{$ven->id}}">
                                                            <i class="fa fa-times fa-1x"></i> Borrar
                                                        </button>                                        
                                                    </td>
                                                    <td>{{ date('d-m-Y', strtotime($ven->fecha))}}</td>
                                                    <td>{{$ven->nombre}}</td>
                                                    <td>Gs. {{number_format(($ven->comision), 0, ",", ".")}}</td>
                                                </tr>
                                                @include('comision.delete')                                                
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- Fin ejemplo de tabla Listado -->
        </div><br>
    </main>

@endsection
@section('script')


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
