@extends('layouts.master')

@section('title') @lang('translation.Dashboards') @endsection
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
        @slot('li_1') Sistema de Gestión de Cobros @endslot
        @slot('title') {{config('global.nombre_empresa')}} @endslot
    @endcomponent
   
    <main class="main">
            <!-- Breadcrumb -->
           <div class="container-fluid">
                <!-- Ejemplo de tabla Listado -->
                <div class="card">
                    <div class="card-header">
                       <h2>Bienvenido</h2><br/>                       
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-md-6">
                                <h4><b>Cheques a Favor</b></h4>
                                <hr>
                                <h4 style ='color:green'>Total Cheques pendientes de Cobro: Gs. {{number_format(($suma_total), 0, ",", ".")}}</h4>
                                <h4 style ='color:green'>Total Cheques pendientes de Cobro de {{$nombre_mes_actual}}: Gs. {{number_format(($suma_total_mes_actual), 0, ",", ".")}}</h4>
                            </div>
                            <div class="col-md-6">
                                <h4><b>Cheques emitidos</b></h4>
                                <hr>
                                <h4 style ='color:red'>Total Cheques emitidos: Gs. {{number_format(($suma_total_cheques_emitidos), 0, ",", ".")}}</h4>
                                <h4 style ='color:red'>Total Cheques emitidos en {{$nombre_mes_actual}}: Gs. {{number_format(($suma_total_cheques_emitidos_mes_actual), 0, ",", ".")}}</h4>
                            </div>
                        </div><br>
                        @php 
                            $saldo_cheques = $suma_total- $suma_total_cheques_emitidos;
                        @endphp
                        <div class="form-group row">
                            <div class="col-md-6">
                                <hr>
                                @if($saldo_cheques > 0)
                                    <h4 style ='color:green'>Saldo de cheques: Gs. {{number_format(($saldo_cheques), 0, ",", ".")}}</h4>
                                @else
                                    <h4 style ='color:red'>Saldo de cheques: Gs. {{number_format(($saldo_cheques), 0, ",", ".")}}</h4>
                                @endif
                            </div>
                        </div>
                    </div>
                     @if(auth()->user()->idrol == 1) 
                     <div class="card-header">
                       <h3>Totales de compra y venta</h3><br/>
                    </div>
                    <div class="card-body">
                         <!-- <h4>Cheques recibidos</h4><br/> -->
                         <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="" class="display table table-bordered dt-responsive  nowrap w-100">                                                                                         
                                    <thead>                            
                                        <tr>                  
                                            <th  data-priority="1">TOTAL FACTURADO</th>             
                                            <th  data-priority="1">TOTAL COMPRADO</th>                                            
                                            <th  data-priority="1">SALDO</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr style ='color:red' >                                                
                                            <td>Gs. {{number_format(($total_venta), 0, ",", ".")}}</td> 
                                            <td>Gs. {{number_format(($total_compra_gasto), 0, ",", ".")}}</td>
                                            <td>Gs. {{number_format(($saldoFactura), 0, ",", ".")}}</td>                                               
                                        </tr>
                                    </tbody>
                                </table>
                                
                            </div> 
                        </div> 
                        
                    </div>
                    <div class="card-header">
                       <h3>Deuda a créditos próximas por cobrar (GUARANIES)</h3><br/>
                    </div>
                    <div class="card-body">
                         <!-- <h4>Cheques recibidos</h4><br/> -->
                         <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="" class="display table table-bordered dt-responsive  nowrap w-100">                                                                                         
                                    <thead>                            
                                        <tr>                  
                                            <th  data-priority="1">Factura</th>             
                                            <th  data-priority="1">Cliente</th>                                            
                                            <th  data-priority="1">Total</th>
                                            <th  data-priority="1">Saldo</th>
                                            <th  data-priority="1">Fec.Creación</th>
                                            <th  data-priority="1">Vencimiento</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($credito_gs as $cg)
                                            <!-- El if realiza el filtro de datos de acuerdo a la empresa del usuario logueado
                                            Asi cada usuario solo puede ver datos de su empresa -->
                                        @php 
                                            $date1 = $now;
                                            $date2 = $cg->fecha_pago;
                                            $diff = $date1->diffInDays($date2);                                            
                                        @endphp
                                        @if($date2<=$date1)
                                            <tr style ='color:red' >                                                
                                                <td>{{$cg->factura}}</td> 
                                                <td>{{$cg->nombre}}</td>
                                                <td>Gs. {{number_format(($cg->total), 0, ",", ".")}}</td>
                                                <td>Gs. {{number_format(($cg->total - $cg->total_pag), 0, ",", ".")}}</td>
                                                <td>{{ date('d-m-Y', strtotime($cg->fec_vto)) }}</td>  
                                                <td>{{ date('d-m-Y', strtotime($cg->fecha_pago)) }}</td>                                                
                                            </tr>
                                        @else
                                            <tr>
                                                <td>{{$cg->factura}}</td> 
                                                <td>{{$cg->nombre}}</td> 
                                                <td>Gs. {{number_format(($cg->total), 0, ",", ".")}}</td>
                                                <td>Gs. {{number_format(($cg->total - $cg->total_pag), 0, ",", ".")}}</td>
                                                <td>{{ date('d-m-Y', strtotime($cg->fec_vto)) }}</td>  
                                                <td>{{ date('d-m-Y', strtotime($cg->fecha_pago)) }}</td>                                                
                                            </tr>
                                        @endif
                                    @endforeach
                                    
                                    </tbody>
                                </table>
                                
                            </div> 
                        </div> 
                        
                    </div>
                    @endif
                     @if(auth()->user()->idrol == 1) 
                    <div class="card-header">
                       <h3>Deuda a créditos próximas por cobrar(DOLARES)</h3><br/>
                    </div>
                    <div class="card-body">
                         <!-- <h4>Cheques recibidos</h4><br/> -->
                         <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="" class="display table table-bordered dt-responsive  nowrap w-100">                                                                                         
                                    <thead>                            
                                        <tr>                  
                                            <th  data-priority="1">Factura</th>             
                                            <th  data-priority="1">Cliente</th>                                            
                                            <th  data-priority="1">Total</th>
                                            <th  data-priority="1">Saldo</th>
                                            <th  data-priority="1">Fec.Creación</th>
                                            <th  data-priority="1">Vencimiento</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($credito_us as $cu)
                                            <!-- El if realiza el filtro de datos de acuerdo a la empresa del usuario logueado
                                            Asi cada usuario solo puede ver datos de su empresa -->
                                        @php 
                                            $date1 = $now;
                                            $date2 = $cu->fecha_pago;
                                            $diff = $date1->diffInDays($date2);                                            
                                        @endphp
                                        @if($date2<=$date1)
                                            <tr style ='color:red' >                                                
                                                <td>{{$cu->factura}}</td> 
                                                <td>{{$cu->nombre}}</td>
                                                <td>USD. {{number_format(($cu->total), 2, ".", "")}}</td>
                                                <td>USD. {{number_format(($cu->total - $cu->total_pag), 2, ".", "")}}</td>
                                                <td>{{ date('d-m-Y', strtotime($cu->fec_vto)) }}</td>  
                                                <td>{{ date('d-m-Y', strtotime($cu->fecha_pago)) }}</td>                                                
                                            </tr>
                                        @else
                                            <tr>
                                                <td>{{$cu->factura}}</td> 
                                                <td>{{$cu->nombre}}</td> 
                                                <td>USD. {{number_format(($cu->total), 2, ".", "")}}</td>
                                                <td>USD. {{number_format(($cu->total - $cu->total_pag), 2, ".", "")}}</td>
                                                <td>{{ date('d-m-Y', strtotime($cu->fec_vto)) }}</td>  
                                                <td>{{ date('d-m-Y', strtotime($cu->fecha_pago)) }}</td>                                                
                                            </tr>
                                        @endif
                                    @endforeach
                                    
                                    </tbody>
                                </table>
                                
                            </div> 
                        </div> 
                        
                    </div>
                    @endif
                    @if(auth()->user()->idrol == 1) 
                    <div class="card-header">
                       <h3>Cheques próximos a vencer y Facturas por cobrar por caja</h3><br/>
                    </div>
                    @endif
                </div>
            @if(auth()->user()->idrol == 1) 
                    <div class="card-body">
                         <h4>Cheques recibidos</h4><br/>
                        <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="tech-companies-1" class="table table-striped">                               
                                    <thead>                            
                                            <tr>                              
                                            <th  data-priority="1">N° Cheque</th>
                                            <th  data-priority="1">Librador</th> 
                                            <th  data-priority="1">Importe</th>
                                            <th  data-priority="1">Vencimiento</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php 
                                        $total_cobrar = 0;
                                    @endphp

                                    @foreach($cheques_recibidos as $c)
                                            <!-- El if realiza el filtro de datos de acuerdo a la empresa del usuario logueado
                                            Asi cada usuario solo puede ver datos de su empresa -->
                                        @php 
                                            $date1 = $now;
                                            $date2 = $c->fec_venc;
                                            $diff = $date1->diffInDays($date2);     
                                            error_log("DIAS DIAS: ".$diff)    ;                                   
                                        @endphp
                                        @if($diff<=2 || $c->estado == 1)
                                            <tr style ='color:red' >
                                                <td>{{$c->nro_cheque}}</td>
                                                <td>{{$c->librador}}</td> 
                                                <td>Gs. {{number_format(($c->importe_cheque), 0, ",", ".")}}</td>
                                                <td>{{ date('d-m-Y', strtotime($c->fec_venc)) }}</td>                                                
                                            </tr>
                                            @php 
                                                $total_cobrar = $total_cobrar + $c->importe_cheque;                           
                                            @endphp
                                        @endif
                                    @endforeach
                                    <tr style ='color:black' >
                                        <td><b>TOTAL POR COBRAR</b></td>
                                        <td></td> 
                                        <td><b>Gs. {{number_format(($total_cobrar), 0, ",", ".")}}</b></td>
                                        <td></td>                                                
                                    </tr>
                                    </tbody>
                                </table>
                                
                            </div> 
                        </div> 
                        
                    </div>

                    <div class="card-body">
                         <h4>Cheques emitidos</h4><br/>
                        <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="tech-companies-1" class="table table-striped">                               
                                    <thead>                            
                                            <tr>                              
                                            <th  data-priority="1">N° Cheque</th>
                                            <th  data-priority="1">A la orden de:</th> 
                                            <th  data-priority="1">Importe</th>
                                            <th  data-priority="1">Vencimiento</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($cheques_emitidos as $c)
                                            <!-- El if realiza el filtro de datos de acuerdo a la empresa del usuario logueado
                                            Asi cada usuario solo puede ver datos de su empresa -->
                                        @php 
                                            $date1 = $now;
                                            $date2 = $c->fec_venc;
                                            $diff = $date1->diffInDays($date2);                                            
                                        @endphp
                                        @if($diff<=2)
                                            <tr style ='color:red' >
                                                <td>{{$c->nro_cheque}}</td>
                                                <td>{{$c->librador}}</td> 
                                                <td>Gs. {{number_format(($c->importe_cheque), 0, ",", ".")}}</td>
                                                <td>{{ date('d-m-Y', strtotime($c->fec_venc)) }}</td>                                                
                                            </tr>
                                        @endif
                                    @endforeach
                                    
                                    </tbody>
                                </table>
                                
                            </div> 
                        </div> 
                        
                    </div>
                    @endif
                     <div class="card-body">
                         <h4>Facturas por cobrar por caja</h4><br/>
                        <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="" class="display table table-bordered dt-responsive  nowrap w-100">                                                            
                                    <thead>                            
                                            <tr>                              
                                            <th  data-priority="1">N° Fact</th>
                                            <th  data-priority="1">Cliente</th> 
                                            <th  data-priority="1">Fecha</th> 
                                            <th  data-priority="1">Total Fact</th>
                                            <th  data-priority="1">Total Pagado</th>
                                            <th  data-priority="1">Saldo a Pagar</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($cuotas_pagar as $c)                                       
                                            <tr style ='color:red' >
                                                <td>{{$c->factura}}</td>
                                                <td>{{$c->nombre}}</td>
                                                <td>{{$c->fecha}}</td>
                                                <td>{{number_format(($c->total), 0, ",", ".")}}</td>
                                                <td>{{number_format(($c->pagado), 0, ",", ".")}}</td>
                                                <td>{{number_format(($c->saldo), 0, ",", ".")}}</td>
                                            </tr>
                                    @endforeach
                                    
                                    </tbody>
                                </table>
                                
                            </div> 
                        </div> 
                        
                    </div>
                </div>
        
        </div><br>   
        </main>

@endsection
@section('script')

<script>
        $(document).ready(function () {
            $('table.display').DataTable();
             order: [[0, 'desc']]
        });
    </script>
        
    <!-- Required datatable js -->
    <script src="{{ URL::asset('/assets/libs/datatables/datatables.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/jszip/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/table-responsive.init.js')}}"></script>
    <script src="{{ URL::asset('/assets/js/pages/datatables.init.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/producto/show.js') }}"></script>
    {{-- <script src="{{ URL::asset('/assets/js/inmueble/cuotas.js') }}"></script> --}}
    <script src="{{ URL::asset('/assets/js/moment.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
        <!-- Table Editable plugin -->
    <script src="{{ URL::asset('/assets/libs/table-edits/table-edits.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/pages/table-editable.int.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/producto/show_tab.js') }}" defer></script>
    <script src="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css" defer></script>
        
@endsection
