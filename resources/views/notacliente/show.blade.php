@extends('layouts.master')

@section('title') Notas de Crédito @endsection

@section('css')
<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.css')}}">
<link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
<meta name='csrf-token' content="{{ csrf_token() }}">
<style>
    #totales{	
            font-size: 12px;
            font-weight: bold;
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
                <h2>Nota de Crédito</h2><br />
            </div>

            <div class="card-body">
                <h4 class="text-left"></h4><br />

                <div class="form-group row">
                    <label class="col-md-2 form-control-label"><b>Cliente:</b></label>
                    <div class="col-md-3">
                        <p>{{$datFinan[0]->cliente}}</p>
                    </div>
                    <label class="col-md-2 form-control-label"><b>RUC:</b></label>
                    <div class="col-md-2">
                        <p>{{$datFinan[0]->num_documento}}</p>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-2 form-control-label"><b>Orden N°:</b></label>
                    <div class="col-md-2">
                        <p>{{$datFinan[0]->nro_orden}}</p>
                    </div>
                    <label class="col-md-2 form-control-label"><b>Fecha:</b></label>
                    <div class="col-md-2">
                        <p>{{ date('d-m-Y', strtotime($datFinan[0]->fechaOpe)) }}</p>
                    </div>
                    <label class="col-md-2 form-control-label"><b>Factura N°:</b></label>
                    <div class="col-md-2">
                        <p>{{$datFinan[0]->nro_factura}}</p>
                    </div>
                </div>

                <div class="table-rep-plugin border">

                    <h3>Detalle de Venta</h3>

                    <div class="table-responsive col-md-12">
                        <table id="detalles" class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr class="bg-info">
                                    <th>Producto</th>
                                    <th>Precio(Gs)</th>
                                    <th>Cantidad</th>
                                    <th>SubTotal (Gs)</th>
                                </tr>
                            </thead>
                            <tfoot>

                                <tr>
                                    <th colspan="3">
                                        <p align="right">TOTAL:</p>
                                    </th>
                                    <th>
                                        <p align="right">{{number_format(($datFinan[0]->total_ope), 0, ",", ".")}}</p>
                                    </th>
                                </tr>

                                <tr>
                                    <th colspan="3">
                                        <p align="right">TOTAL IMPUESTO (10%):</p>
                                    </th>
                                    <th>
                                        <p align="right">Gs.
                                            {{number_format(($datFinan[0]->total_iva_10), 0, ",", ".")}}</p>
                                    </th>
                                </tr>

                                    <th colspan="3">
                                        <p align="right">TOTAL PAGAR:</p>
                                    </th>
                                    <th>
                                        <p align="right">{{number_format($datFinan[0]->total_ope, 0, ",", ".")}}</p>
                                    </th>
                                </tr>

                            </tfoot>

                            <tbody>
                                @foreach($datVen as $det)
                                <tr>
                                    <td>{{$det->producto}}</td>
                                    <td>{{number_format(($det->precio), 0, ",", ".")}}</td>
                                    <td>{{$det->cantidad}}</td>
                                    <td>{{number_format((($det->cantidad*$det->precio)), 0, ",", ".")}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>                       
                    </div>
                </div><br>
                 
            </div>
        </div>
    </div>
    <!-- Fin ejemplo de tabla Listado -->
</main>

@endsection
