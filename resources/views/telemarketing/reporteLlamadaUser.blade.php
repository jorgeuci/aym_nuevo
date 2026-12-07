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
                <h2>Reporte de Llamadas a los Clientes</h2><br/>  
                @if ($date1 != "VACIO")
                    <h4>DESDE: {{ date('d/m/Y', strtotime($date1))}} HASTA: {{ date('d/m/Y', strtotime($date2))}}</h4>
                @else
                    <h4>FECHA: SIN SELECCIONAR</p>
                @endif
                <h4>USUARIO: {{$nombreUser}}</h4>
            </div>
            <div class="card-body">          
                <h4 class="text-left">Lista de Llamadas</h4><br/>
                <div class="table-rep-plugin">
                    <div class="table-responsive mb-0" data-pattern="priority-columns">
                        <table id="datatable4" class="display table table-bordered dt-responsive nowrap w-100">
                            <thead>                            
                                <tr>  
                                    <th>Ver</th> 
                                    <th>Cliente</th>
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
                                        <tr>
                                    @endif 
                                    @if($s->estado == "ABIERTO")
                                        <tr>
                                    @endif            
                                    <td>  
                                        <a href="{{URL::action('App\Http\Controllers\TelemarketingController@show',$s->id)}}">
                                            <button type="button" class="btn btn-warning btn-sm">
                                                <i class="fa fa-eye fa-1x"></i> Ver
                                            </button> &nbsp;
                                        </a>
                                    </td>   
                                    <td>{{$s->nombre}}</td>   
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
                                    <td>{{$s->usuario}}</td>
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
                // Opciones específicas para datatable1
            });
            $('#datatable2').DataTable({
                // Opciones específicas para datatable2
            });
            $('#datatable3').DataTable({
                // Opciones específicas para datatable3
            });
            $('#datatable4').DataTable({
                // Opciones específicas para datatable4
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