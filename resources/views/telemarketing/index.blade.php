@extends('layouts.master')

@section('title') Telemarketing @endsection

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
                       <h2>Lista de Seguimientos</h2><br/>
                       @if(session()->has('msj'))
                       <div class="alert alert-danger" role="alert">{{session('msj')}}</div>
                       @endif
                       <a href="{{URL::action('App\Http\Controllers\TelemarketingController@create')}}">
                            <button type="button" class="btn btn-primary waves-effect waves-light" >Agregar Seguimiento
                                <i class="fa fa-success fa-1x"></i> 
                            </button>
                        </a>
                    </div>
                    {{-- <div class="card-header">
                        <h2>Referencias</h2><br/>
                        <div>
                            <button disabled type="button" class="btn btn-success btn-sm">
                                <i class="fa fa-check fa-2x"></i> ABIERTO = En comunicación con el cliente
                            </button>                        
                        </div></br>                            
                            <button disabled type="button" class="btn btn-danger btn-sm">
                                <i class="fa fa-times fa-2x"></i> CERRADO = Cliente ya consultado y cerrado
                            </button> 
                        </div>
                     </div> --}}
                     <div class="alert alert-danger" role="alert">
                        <h3>Recordatorio - Llamar a:</h3><br/>
                        @foreach($recordatorios as $s)
                        @if((auth()->user()->id) == ($s->user_id) || ((auth()->user()->idrol) == 3) || ((auth()->user()->idrol) == 4) || ((auth()->user()->idrol) == 6) || ((auth()->user()->idrol) == 7) || ((auth()->user()->idrol) == 9) && (auth()->user()->idsucursal == $s->sucursal)) 
                        <h6>Nombre: {{$s->nombre}} - Documento: {{$s->documento}} - Teléfono: {{$s->telefono}}</h6>                                
                            @endif
                        @endforeach            
                    </div>
                <div class="card-body">     
                    <div class="form-group row">
                        <div class="col-md-6">
                        {!!Form::open(array('url'=>'telemarketing','method'=>'GET','autocomplete'=>'off','role'=>'search'))!!} 
                            <div class="input-group">
                               
                                <input type="text" name="buscarTexto" class="form-control" placeholder="Buscar texto" value="{{$buscarTexto}}">
                                <button type="submit"  class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                            </div>
                        {{Form::close()}}
                        </div>
                    </div>                  
                    <div class="table-rep-plugin">
                        <div>
                            <table class="table table-striped">
                                    <thead>                             
                                        <tr>
                                            <th>Cliente</th>
                                            <th>Documento</th>
                                            <th>Fecha</th>
                                            <th>Consulta</th>
                                            <th>Respuesta</th>
                                            {{-- <th>Estado</th> --}}
                                            <th>Seguidor</th> 
                                            <th>Recordatorio</th>
                                            <th>Editar</th>
                                            <th>Borrar</th>
                                            <th>Ver</th>
                                            {{-- <th>Imprimir</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach($telemarketing as $s)
                                        @if((auth()->user()->id == $s->user_id) || (auth()->user()->idrol == 1))  
                                            @if($s->estado == "CERRADO")
                                                <tr>
                                            @endif 
                                            @if($s->estado == "ABIERTO")
                                                <tr>
                                            @endif                                     
                                                    <td>{{$s->nombre}}</td>
                                                    <td>{{$s->documento}}</td>
                                                    <td>{{ date('d/m/Y', strtotime($s->fecha))}}</td>
                                                    <td>{{$s->consulta}}</td>
                                                    <td>{{$s->respuesta}}</td>
                                                    {{-- <td>     --}}
                                                    {{-- @if((auth()->user()->id == $s->user_id) || (auth()->user()->idrol == 1))  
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
                                                    <!-- <td>{{$s->myCheck}}</td> -->
                                                    @if($s->myCheck == "Si")
                                                    <td>{{ date('d/m/Y', strtotime($s->recordatorio))}}</td>
                                                    @else
                                                    <td>SIN FECHA</td>
                                                    @endif
                                                    @if((auth()->user()->id == $s->user_id) || (auth()->user()->idrol == 1)) 
                                                    <td>
                                                            <button type="button" class="btn btn-info btn-sm" data-id_seguimiento="{{$s->id}}" data-consulta="{{$s->consulta}}" data-respuesta="{{$s->respuesta}}" data-observacion="{{$s->observacion}}" data-llamada="{{$s->myCheck}}" data-recordatorio="{{$s->recordatorio}}" data-estado="{{$s->estado}}"   data-bs-toggle="modal" data-bs-target="#abrirmodalEditar">
                                                            <i class="fa fa-edit fa-1x"></i> Editar
                                                            </button> &nbsp;
                                                        </td>
                                                        @else  
                                                        <td>
                                                            <button hidden type="button" class="btn btn-info btn-sm" data-id_seguimiento="{{$s->id}}" data-consulta="{{$s->consulta}}" data-respuesta="{{$s->respuesta}}" data-observacion="{{$s->observacion}}" data-recordatorio="{{$s->recordatorio}}" data-estado="{{$s->estado}}" data-llamada="{{$s->myCheck}}"  data-bs-toggle="modal" data-bs-target="#abrirmodalEditar">
                                                            <i class="fa fa-edit fa-1x"></i> Editar
                                                            </button> &nbsp;
                                                        </td>
                                                    @endif  
                                                    <td>
                                                        @if((auth()->user()->nombre) == ($s->user) || ((auth()->user()->idrol) == 1))  
                                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#borrarRegistro-{{$s->id}}">
                                                                <i class="fa fa-trash fa-1x"></i> Borrar
                                                            </button>
                                                            @else
                                                            <button disabled type="button" class="btn btn-danger btn-sm">
                                                                <i class="fa fa-trash fa-1x"></i> Borrar
                                                            </button>
                                                        @endif
                                                    
                                                    </td>
                                                    <td>  
                                                        <a href="{{URL::action('App\Http\Controllers\TelemarketingController@show',$s->id)}}">
                                                            <button type="button" class="btn btn-warning btn-sm">
                                                                <i class="fa fa-eye fa-1x"></i> Ver
                                                            </button> &nbsp;
                                                        </a>
                                                    </td>
                                                    {{-- <td>              
                                                        <a href="{{URL::action('App\Http\Controllers\TelemarketingController@pdfSeguido',$s->id)}}" target= "_blank">
                                                            <button type="button" class="btn btn-info btn-sm">                                           
                                                                <i class="fa fa-file fa-1x"></i> Imprimir
                                                            </button> 
                                                        </td>
                                                    </tr> --}}
                                        @endif    
                                        @include('telemarketing.delete')
                                        @endforeach                                    
                                    </tbody>
                                </table>                                
                            </div> 
                        </div>                         
                    </div>
                </div> 
                {{$telemarketing->links()}}      
                  <!-- Fin ejemplo de tabla Listado -->
                <div class="modal fade" id="abrirmodalEditar" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalScrollableTitle">Actualizar Seguimiento</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{route('telemarketing.update','test')}}" method="post" class="form-horizontal">
                                    
                                    {{method_field('patch')}}
                                    {{csrf_field()}}

                                    <input type="hidden" id="id_seguimiento" name="id_seguimiento" value="">
                                    <input type="hidden" id="cliente_id" name="cliente_id" value="">
                                    
                                    @include('telemarketing.formActualizar')

                                </form>                                  
                            </div>
                            
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->      

                <div class="modal fade" id="cambiarEstado" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalScrollableTitle">Cambiar Estado de la Consulta</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{route('telemarketing.edit','test')}}" method="get" class="form-horizontal">
                                
                                {{csrf_field()}}

                                <input type="hidden" id="id_seguimiento2" name="id_seguimiento2" value="">
                                
                                <p>Estas seguro de cambiar el estado?</p>       

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>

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
         /*INICIO ventana modal para cambiar estado de Seguimiento*/
        
         $('#cambiarEstado').on('show.bs.modal', function (event) {
        
        //console.log('modal abierto');
        
        var button = $(event.relatedTarget) 
        var id_seguimiento2 = button.data('id_seguimiento2')
        var modal = $(this)
        // modal.find('.modal-title').text('New message to ' + recipient)
        
        modal.find('.modal-body #id_seguimiento2').val(id_seguimiento2 );
        })
    </script>

    <script>
         /*EDITAR SEGUIMIENTO EN VENTANA MODAL*/
         $('#abrirmodalEditar').on('show.bs.modal', function (event) {
        
        //console.log('modal abierto');
        /*el button.data es lo que está en el button de editar*/
        var button = $(event.relatedTarget)
        /*este id_medidor_modal_editar selecciona el medidor*/
        var cliente_id_modal_editar = button.data('cliente_id')       
        var consulta_modal_editar = button.data('consulta')
        var respuesta_modal_editar = button.data('respuesta')
        var observacion_modal_editar = button.data('observacion')
        var myCheck_modal_editar =  button.data('llamada')
        var recordatorio_modal_editar = button.data('recordatorio')        
        console.log(button.data('llamada'));
        var estado_modal_editar = button.data('estado')        
        //console.log(nombreCustcode_modal_editar);
        var id_seguimiento = button.data('id_seguimiento')
        
        var modal = $(this)
        // modal.find('.modal-title').text('New message to ' + recipient)
        /*los # son los id que se encuentran en el formulario*/
        modal.find('.modal-body #cliente_id').val(cliente_id_modal_editar);
        modal.find('.modal-body #consulta').val(consulta_modal_editar);
        modal.find('.modal-body #respuesta').val(respuesta_modal_editar);        
        modal.find('.modal-body #estado').val(estado_modal_editar);
        modal.find('.modal-body #observacion').val(observacion_modal_editar);  
        modal.find('.modal-body #myCheck').val(myCheck_modal_editar);     
        modal.find('.modal-body #recordatorio').val(recordatorio_modal_editar);
        
       // modal.find('.modal-body #subirImagen').html("<img src="img/producto/imagen_modal_editar">");
        modal.find('.modal-body #id_seguimiento').val(id_seguimiento);
        
        })
    </script>
    <script>
        $(document).ready(function () {
            $('#datatable').DataTable({
                order: [[0, 'desc']],
            });
        });
    </script>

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