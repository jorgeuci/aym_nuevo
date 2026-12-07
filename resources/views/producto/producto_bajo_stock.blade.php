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
     
                       <h2>Lista de Productos con bajo stock</h2><br/>
                    
                    </div>

                    <div class="card-body">
                        <div class="table-rep-plugin">
                             <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="datatable-buttons-1" class="table table-bordered dt-responsive  nowrap w-100">                                                                                         
                                    <thead>                            
                                        <tr>                              
                                            <th  data-priority="1">Codigo</th>
                                            <th  data-priority="1">Nombre</th> 
                                            <th  data-priority="1">Stock actual</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                         @foreach($productos_bajo_stock as $prod)
                                            <tr>
                                                <td>{{$prod->ArtCode}}</td>
                                                <td>{{$prod->descripcion}}</td>
                                                <td>{{$prod->stock}}</td>                                                
                                            </tr>  
                                        @endforeach
                                    
                                    </tbody>
                                </table>
                                
                            </div>
                        </div> 
                        
                    </div>
                </div>

                <div class="card">

                    <div class="card-header">

                       <h2>Lista de Productos con sobre stock</h2><br/>

                    </div>

                    <div class="card-body">
                        <div class="table-rep-plugin">
                             <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="datatable-buttons-2" class="table table-bordered dt-responsive  nowrap w-100">                                                                                         
                                    <thead>                            
                                        <tr>                              
                                            <th  data-priority="1">Codigo</th>
                                            <th  data-priority="1">Nombre</th> 
                                            <th  data-priority="1">Stock actual</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                         @foreach($productos_sobre_stock as $prod)
                                            <tr>
                                                <td>{{$prod->ArtCode}}</td>
                                                <td>{{$prod->descripcion}}</td>
                                                <td>{{$prod->stock}}</td>                                                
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
        
<script>
$(document).ready(function () {
    $('#datatable-buttons-2').DataTable({
        ordering: false,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                orientation: 'portrait',
                title: 'Productos con Sobre Stock',
                customize: function (doc) {
                    // Centrar título
                    doc.styles.title = {
                        alignment: 'center',
                        fontSize: 14,
                        bold: true,
                        margin: [0, 10, 0, 10]
                    };

                    // Centrar la tabla
                    doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                    doc.content[1].alignment = 'center';

                    // Opcional: ajustar márgenes
                    doc.pageMargins = [40, 40, 40, 40];
                }
            },
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Productos con Sobre Stock',
            }
        ]
    });

    $('#datatable-buttons-1').DataTable({
        ordering: false,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                orientation: 'portrait',
                title: 'Productos con Bajo Stock',
                customize: function (doc) {
                    doc.styles.title = {
                        alignment: 'center',
                        fontSize: 14,
                        bold: true,
                        margin: [0, 10, 0, 10]
                    };
                    doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                    doc.content[1].alignment = 'center';
                    doc.pageMargins = [40, 40, 40, 40];
                }
            },
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Productos con Bajo Stock',
            }
        ]
    });
});
</script>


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

