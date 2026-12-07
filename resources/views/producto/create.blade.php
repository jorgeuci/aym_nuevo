@extends('layouts.master')

@section('title') Ventas @endsection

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
        @slot('li_1') Tables @endslot
        @slot('title') {{config('global.nombre_empresa')}} @endslot
    @endcomponent
<main class="main">
            <!-- Breadcrumb -->
            <div class="container-fluid">
                <!-- Ejemplo de tabla Listado -->
                <div class="card">
                    <div class="card-header">

                       <h2>Buscar Producto</h2><br/>                     
                       @if(session()->has('msj'))
                            <div class="alert alert-danger" role="alert">{{session('msj')}}</div>    
                        @endif
                        @if(session()->has('msj2'))
                            <div class="alert alert-success" role="alert">{{session('msj2')}}</div>    
                        @endif
                   
                    </div>

                    <div class="card-body">
                        <form id="fecha_comp" action="{{route('buscar_precios')}}" method="POST"> 
                            {{csrf_field()}}
                            <div class="form-group row border">
                                <div class="col-md-5">  
                                <label class="col-md-3 form-control-label" for="nombre">Producto</label>
                                    <div class="mb-3">
                                        <select class="form-control" name="producto_id" id="producto_id"  onchange="obtenerPrecio()" style= "width:400px">
                                                                        
                                            <option value="0" disabled>Seleccionar Producto</option>

                                        </select>
                                    </div>
                                    
                                </div>
                                <div class="col-md-3"> 
                                <label class="col-md-3 form-control-label" for="precio"></label> 
                                    <div class="mb-3">                 
                                        <button type="submit" id="agregar" class="btn btn-primary"><i class="fa fa-plus fa-1x"></i> Buscar</button>
                                    </div>
                                </div>
                            </div>                            
                        </form>
                       <br>
                        @if($precios != "VACIO")
                        <h4>Datos del producto</h4>
                        <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="" class="display table table-bordered dt-responsive  nowrap w-100">
                                    <thead>                            
                                            <tr>       
                                            <th  data-priority="1">Producto</th> 
                                            <th  data-priority="1">P. Compra Actual</th> 
                                            <th  data-priority="1">P. Venta</th>
                                            <th  data-priority="1">P. Compra Anterior</th>  
                                        </tr>
                                    </thead>
                                    <tbody>

                                         @foreach($productos as $pr)                                        
                                            <tr>
                                                <td>{{$pr->producto}}</td>
                                                <td>{{number_format(($pr->precio_compra), 0, ",", ".")}}</td>
                                                <td>{{number_format(($pr->precio_venta), 0, ",", ".")}}</td>
                                                <td>{{number_format(($pr->preciocompra_ant), 0, ",", ".")}}</td>
                                            </tr>  
                                        @endforeach
                                    
                                    </tbody>
                                </table>
                                
                            </div> 
                        </div><br> 
                        @endif
                        @if($precios != "VACIO")
                        <h4>Precios de compra del Producto</h4>
                        <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="" class="display table table-bordered dt-responsive  nowrap w-100">
                                    <thead>                            
                                            <tr>       
                                            <th  data-priority="1">Proveedor</th> 
                                            <th  data-priority="1">Precio Actual</th>                                                                      
                                            <th  data-priority="1">Fecha de Compra</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                         @foreach($precios as $p)                                        
                                            <tr>
                                                <td>{{$p->proveedor}}</td>
                                                <td>{{number_format(($p->precio), 0, ",", ".")}}</td>
                                                <td>{{ date('d-m-Y', strtotime($p->fecha)) }}</td>                                                                                                      
                                            </tr>  
                                        @endforeach
                                    
                                    </tbody>
                                </table>
                                
                            </div> 
                        </div><br>
                        @endif

                        <!-- SECTOR DE PRECIOS CONSULTADOS A OTROS PROVEEDORES -->
                         @if($consultas != "VACIO")
                        <h4>Precios Consultados del Producto</h4>
                        <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                <table id="" class="display table table-bordered dt-responsive  nowrap w-100">
                                    <thead>                            
                                            <tr>       
                                            <th  data-priority="1">Proveedor</th> 
                                            <th  data-priority="1">Precio Unidad</th>  
                                            <th  data-priority="1">Precio p/ Mayor</th>                                                                    
                                            <th  data-priority="1">Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                         @foreach($consultas as $pc)                                        
                                            <tr>
                                                <td>{{$pc->proveedor}}</td>
                                                <td>{{number_format(($pc->precio), 0, ",", ".")}}</td>
                                                <td>{{number_format(($pc->precio_mayor), 0, ",", ".")}}</td>
                                                <td>{{ date('d-m-Y', strtotime($pc->fecha)) }}</td>                                                                                                      
                                            </tr>  
                                        @endforeach
                                    
                                    </tbody>
                                </table>
                                
                            </div> 
                        </div> 
                        @endif
                    </div>
                </div>
                <!-- Fin ejemplo de tabla Listado -->
            </div>

</main>

@endsection

@section('script')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            $('table.display').DataTable();
        });
    </script>

<script type="text/javascript">
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $(document).ready(function(){
            $('#producto_id').select2({
                ajax:{
                    url:"{{route('getProductos') }}",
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


<script>

function obtenerPrecio()//funcion para enviar datos de la empresa al form
    {
        
        var producto_id = document.getElementById("producto_id").value //aca nos trae el id del medidor para consultar  
        $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': '<?= csrf_token() ?>'
                    }
                });

        $.ajax({
                //headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                type:  'post',
                dataType: 'json',
                data:  {producto_id:producto_id},
                url:   '{{ url('/obtenerPrecio') }}', //URL que indica la ruta en web.php                                    
                        
                success:  function (data) {

                    //funcion para agregar separador de miles
                    var formatNumber = {
                            separador: ".", // separador para los miles
                            sepDecimal: ',', // separador para los decimales
                            formatear:function (num){
                            num +='';
                            var splitStr = num.split('.');
                            var splitLeft = splitStr[0];
                            //var splitRight = splitStr.length > 1 ? this.sepDecimal + splitStr[1] : '';
                            var regx = /(\d+)(\d{3})/;
                            while (regx.test(splitLeft)) {
                            splitLeft = splitLeft.replace(regx, '$1' + this.separador + '$2');
                            }
                            return this.simbol + splitLeft;
                            },
                            new:function(num, simbol){
                            this.simbol = simbol ||'';
                            return this.formatear(num);
                            }
                        }
                    //let numero1 =  (data.var[0].precio_venta).replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                    console.log(formatNumber.new(data.var[0].precio_venta));
                    document.getElementById("precio").value = formatNumber.new(data.var[0].precio_venta);
                    document.getElementById("precio_min").value = formatNumber.new(data.var[0].precio_min);
                    document.getElementById("precio_max").value = formatNumber.new(data.var[0].precio_max);
                    document.getElementById("stock").value = data.var[0].stock;
                    
                    
                }
                
        });
        
    }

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