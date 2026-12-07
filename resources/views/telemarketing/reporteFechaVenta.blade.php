@extends('layouts.master')

@section('title') Reportes Telemarketing @endsection

@section('css')
        <!-- DataTables -->        
        <link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.css')}}">
        <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
        <meta name='csrf-token' content="{{ csrf_token() }}">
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
                    <h2>Reporte De Clientes y sus compras por Fecha</h2><br/>              
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col-md-12">
                            <form id="detalle_pdf" action="{{route('reportefechapdf')}}" method="POST"target="_blank"> 
                                {{csrf_field()}}    
                                <div class="row mb-2">
                                    <label for="horizontal-firstname-input" class="col-sm-1 col-form-label">Inicio</label>
                                    <div class="col-sm-3">
                                        <input type="date" id="fechapdfinicio" name="fechapdfinicio" class="form-control">
                                    </div>
                                    <label for="horizontal-firstname-input" class="col-sm-1 col-form-label">Fin</label>
                                    <div class="col-sm-3">
                                        <input type="date" id="fechapdffin" name="fechapdffin" class="form-control">
                                    </div>
                                </div>
                            
                                <div class="form-group row">
                                    <div class="col-md-4">
                                        <label class="col-md-8 form-control-label" for="rol">Cliente (DEBE SELECCIONAR UNO SI O SI)</label>
                                        <div class="mb-3">
                                            <select class="form-control" name="cliente_id" id="cliente_id" style= "width:330px">
                                                <option value="0" readonly>Seleccionar Cliente</option>
                                            </select>
                                        </div>
                                    </div> 
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-4">
                                        <button type="submit" class="btn btn-info float-left"><i class="fa fa-file fa-1x"></i> Generar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> 
        </div><br>                    
    </main>

@endsection
@section('script')

<script type="text/javascript">
    var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
    $(document).ready(function(){
        $('#cliente_id').select2({
            ajax:{
                url:"{{route('getClientesVentas') }}",
                type: 'post',
                dataType: 'json',
                delay: 100,
                data: function(params){
                    return{
                        _token: CSRF_TOKEN,
                        search:params.term
                    }
                },
                processResults: function(response){
                    return{
                        results: response
                    }
                },
                cache: true
            }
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
    <script src="{{ URL::asset('/assets/js/informe/reporte_detalle.js') }}"></script>
    <!-- Datatable init js -->
    <script src="{{ URL::asset('/assets/js/pages/datatables.init.js') }}"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection