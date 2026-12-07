@php
    $sis_desde="";
    $extension='layouts.master';
    $tit_desde='INOX ITAPÚA';
    $sis_desde=session()->get('sis_desde');
    if ($sis_desde == "electro")
    {
        $extension='layouts.masterElectro';
        $tit_desde='ELECTRODOMESTICOS';
    }
@endphp

@extends($extension)

@section('title') Productos @endsection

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
        @slot('title') {{$tit_desde}} @endslot
    @endcomponent
    <main class="main">
            <!-- Breadcrumb -->
        <div class="container-fluid">
                <!-- Ejemplo de tabla Listado -->
                <div class="card">

                    <div class="card-header">
     
                       <h2>Lista de Productos</h2><br/>
                       @if(session()->has('msj'))
                            <div class="alert alert-danger" role="alert">{{session('msj')}}</div>    
                        @endif
                        @if(session()->has('msj2'))
                            <div class="alert alert-success" role="alert">{{session('msj2')}}</div>    
                        @endif
                    
                    </div>

                    <div class="card-body">
                        <h3>Valor total de los productos = Gs. {{number_format(($total_valor), 0, ",", ".")}}</h3>
                        <h4 style="color: red; font-weight: bold;">Tener en cuenta que si el Stock de un producto está en negativo va a restar ese monto de la suma total. Asi como también si el precio de compra esta como "0" y si hay stock este no estará sumando en la totalidad</h4>
                        <br>
                        <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="datatable-buttons" class="table table-bordered dt-responsive  nowrap w-100">                              
                             
                                    <thead>                            
                                            <tr>                            
                                            <th  data-priority="1">Codigo</th>
                                            <th  data-priority="1">Nombre</th> 
                                            <th  data-priority="1">Stock</th> 
                                            <th  data-priority="1">Pr. Compra</th>
                                            <th  data-priority="1">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php 
                                            $total_valor = 0;
                                        @endphp
                                         @foreach($productos as $prod)
                                            <tr>  
                                                <td>{{$prod->ArtCode}}</td>
                                                <td>{{$prod->descripcion}}</td>
                                                <td>{{$prod->stock}}</td>
                                                <td>Gs. {{number_format(($prod->precio_compra), 0, ",", ".")}}</td>
                                                <td>Gs. {{number_format(($prod->valorTotal), 0, ",", ".")}}</td>
                                            </tr>  
                                            @php 
                                                $total_valor = $total_valor + $prod->valorTotal;
                                            @endphp
                                        @endforeach
                                        <tr class="dark">       
                                            <td >TOTALES</td>                             
                                            <td></td>
                                            <td></td> 
                                            <td></td> 
                                            <td>Gs. {{number_format(($total_valor), 0, ",", ".")}}</td>                                                                     
                                        </tr>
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

    <!-- Required datatable js -->
    <script src="{{ URL::asset('/assets/libs/datatables/datatables.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/jszip/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.js')}}"></script>
    <!-- Init js-->
    <script src="{{ URL::asset('assets/js/pages/table-responsive.init.js')}}"></script>
    <script src="{{ URL::asset('/assets/js/pages/datatables.init.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/inmueble/show.js') }}"></script>
    {{-- <script src="{{ URL::asset('/assets/js/inmueble/cuotas.js') }}"></script> --}}
    <script src="{{ URL::asset('/assets/js/moment.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
        <!-- Table Editable plugin -->
    <script src="{{ URL::asset('/assets/libs/table-edits/table-edits.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/pages/table-editable.int.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/inmueble/show_tab.js') }}" defer></script>
        

 

    <!-- Datatable init js -->

    <script>
        /*EDITAR CLIENTE EN VENTANA MODAL*/
        $('#abrirmodalEditar').on('show.bs.modal', function (event) {
        
            /*el button.data es lo que está en el button de editar*/
            var button = $(event.relatedTarget)
            
            var nombre_descripcion = button.data('descripcion')
            console.log(nombre_descripcion)

            var modal = $(this)
            // modal.find('.modal-title').text('New message to ' + recipient)
            /*los # son los id que se encuentran en el formulario*/
            modal.find('.modal-body #descripcion').val(nombre_descripcion);
        })
    </script>
@endsection

