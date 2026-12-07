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
                <h2>Reporte de Comision</h2><br />
            </div>
            <div class="card-body">
                <div class="form-group row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="form-group row">
                                    <div>
                                        <h3>Ventas de {{$nombreVen}}</h3>
                                        <div class="table-rep-plugin">
                                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                                <table
                                                    class="table table-bordered dt-responsive  nowrap w-100">
                                                    <thead>
                                                        <tr>
                                                            <th data-priority="1">Fecha</th>
                                                            <th data-priority="1">Fact. / Orden N°</th>
                                                            <th data-priority="1">Cliente</th>
                                                            <th data-priority="1">Total</th>
                                                            <th data-priority="1">Comision</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <form action="{{route('calcularComision')}}" method="post" class="form-horizontal">       
                                                            {{csrf_field()}}
                                                            <input type="hidden" id="vendedor_id" name="vendedor_id" class="form-control" value = {{$vendedor_id}}>

                                                                @foreach($ventas as $ven)
                                                                <tr>
                                                                    <td>{{$ven->fecha}}</td>
                                                                    @if($ven->contable == 1)
                                                                    <td>{{$ven->fact_nro}}</td>
                                                                    @else
                                                                    <td>{{$ven->nro_recibo}}</td>
                                                                    @endif
                                                                    <td>{{$ven->nombre}}</td>
                                                                    @if($ven->moneda == "GS")
                                                                    <td>Gs. {{number_format(($ven->total), 0, ",", ".")}}</td>
                                                                    @else
                                                                    <td>USD. {{number_format(($ven->total), 2, ".", "")}}</td>
                                                                    @endif
                                                                    <td>
                                                                        <input type="text" id="comision" name="comision[]" class="form-control" value="{{$ven->comision}}">
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                                <div class="modal-footer">
                                                                    <button type="submitt" class="btn btn-primary">Calcular Comision</button>
                                                                </div>
                                                            </form>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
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

<script type="text/javascript">
var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
$(document).ready(function() {
    $('#cliente_id').select2({
        ajax: {
            url: "{{route('getClienteInforme') }}",
            type: 'post',
            dataType: 'json',
            delay: 200,
            data: function(params) {
                return {
                    _token: CSRF_TOKEN,
                    search: params.term
                }
            },
            processResults: function(response) {
                return {
                    results: response
                }
            },
            cache: true
        }
    });
});
</script>

<script type="text/javascript">
var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
$(document).ready(function() {
    $('#producto_id').select2({
        ajax: {
            url: "{{route('getProInforme') }}",
            type: 'post',
            dataType: 'json',
            delay: 200,
            data: function(params) {
                return {
                    _token: CSRF_TOKEN,
                    search: params.term
                }
            },
            processResults: function(response) {
                return {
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