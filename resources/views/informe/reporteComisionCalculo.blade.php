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
                <form id="form_mora" action="{{route('guardar_comision')}}" method="POST">
                    {{csrf_field()}}
                    <div class="form-group row">
                        <label class="col-md-1 form-control-label" for="cantidad"><b>Vendedor/a</b></label>
                            <div class="col-md-3">
                                <select style= "width:280px" class="form-control" name="vendedor_id" id="vendedor_id">                         
                                    @foreach($empleados as $v)                                    
                                        <option value="{{$v->id}}" @php
                                            echo ($v->id==$vendedor_id)?"selected":"";
                                        @endphp>{{$v->nombre}}</option>                                       
                                    @endforeach
                                </select>                                
                            </div> 
                    </div><br>
                    <div class="col-md-4">
                        <label class="col-md-3 form-control-label" for="cantidad">Comisión</label>
                        <div class="mb-3">
                            <input type="text" id="comision" name="comision" class="form-control" value = "{{number_format(($total_comi), 0, ",", ".")}}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="col-md-5 form-control-label" for="precio">Fecha de Comision</label>
                        <div class="mb-3">
                            <input type="date" id="fecha" name="fecha" class="form-control number" required>
                        </div>
                    </div><br>
                    <div class="modal-footer-left">
                        <a href="javascript:history.back()"><button style="margin: 10px" type="button" class="btn btn-light">Atrás</button></a>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div> 
                </form>
            </div>
        </div>
    </div>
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
<script src="{{ URL::asset('/assets/js/informe/reporte_detalle.js') }}"></script>
<!-- Datatable init js -->
<script src="{{ URL::asset('/assets/js/pages/datatables.init.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection