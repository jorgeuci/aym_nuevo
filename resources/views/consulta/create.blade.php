@extends('layouts.master')

@section('title') Compras @endsection

@section('css')
        <!-- DataTables -->
        <link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.css')}}">
        <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
        <meta name='csrf-token' content="{{ csrf_token() }}">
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

                       <h2>Cargar consulta de precios</h2><br/>
                       @if(session()->has('msj'))
                            <div class="alert alert-danger" role="alert">{{session('msj')}}</div>
                        @endif
                        @if(session()->has('msj2'))
                            <div class="alert alert-success" role="alert">{{session('msj2')}}</div>
                        @endif

                    </div>

                    <div class="card-body">
                        <form id="form_mora" action="{{route('consulta.store')}}" method="POST">
                        <div class="form-group row">
                            <div class="col-md-4">
                                <label class="col-md-3 form-control-label" for="rol">Proveedor</label>

                                <div class="mb-3">

                                    <select class="form-control" name="proveedor_id" id="proveedor_id" style= "width:300px">

                                        <option value="0" disabled>Seleccionar Proveedor</option>

                                    </select>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="col-md-6 form-control-label" for="precio">Fecha</label>
                                <div class="mb-3">
                                    <input type="date" id="fecha" name="fecha" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row border">
                            <div class="col-md-5">
                                <label class="col-md-3 form-control-label" for="nombre">Producto</label>
                                <div class="mb-3">
                                    <select class="form-control" name="producto_id" id="producto_id" style= "width:400px">

                                        <option value="0" disabled>Seleccionar Producto</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="col-md-6 form-control-label" for="precio">Precio por unidad</label>
                                <div class="mb-3">
                                    <input type="text" id="precio" name="precio" class="form-control number" placeholder="Ingrese precio">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4">
                                <label class="col-md-6 form-control-label" for="precio">Precio al p/ mayor</label>
                                <div class="mb-3">
                                    <input type="text" id="precio_mayor" name="precio_mayor" class="form-control number" value=0 placeholder="Ingrese precio">
                                </div>
                            </div>
                            <div class="col-md-3">
                            <label class="col-md-3 form-control-label" for="precio"></label>
                                <div class="mb-3">
                                    <button type="button" id="agregar" class="btn btn-primary"><i class="fa fa-plus fa-1x"></i> Agregar detalle</button>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md- form-control-label" for="precio">Comentario</label>
                            <textarea type="text" id="comentario" name="comentario" class="form-control"></textarea>
                        </div><br>
                        <div class="form-group row border">

                            <h3>Lista de Compras a Proveedores</h3>

                            <div class="table-responsive col-md-12">
                                <table id="detalles" class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr class="bg-info">
                                            <th>Eliminar</th>
                                            <th>Producto</th>
                                            <th>Precio(Gs)</th>
                                            <th>Precio p/ mayor(Gs)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            </div>

                            <div class="modal-footer form-group row" id="guardar">

                            <div class="col-md">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">

                                <button type="submit" class="btn btn-success"><i class="fa fa-save fa-2x"></i> Guardar</button>

                            </div>

                        </div>
                        </form>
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
        const number = document.querySelector('.number');
        function formatNumber (n) {
            n = String(n).replace(/\D/g, "");
        return n === '' ? n : Number(n).toLocaleString();
        }
        number.addEventListener('keyup', (e) => {
            const element = e.target;
            const value = element.value;
        element.value = formatNumber(value);
        });
    </script>

    <script type="text/javascript">
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $(document).ready(function(){
            $('#proveedor_id').select2({
                ajax:{
                    url:"{{route('getProveedores') }}",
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

<script type="text/javascript">
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $(document).ready(function(){
            $('#producto_id').select2({
                ajax:{
                    url:"{{route('getProductosCompra') }}",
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

     $(document).ready(function(){

        $("#agregar").click(function(){

            agregar();
        });

     });

      var cont=0;

        function agregar(){

             producto_id= $("#producto_id").val();
             producto= $("#producto_id option:selected").text();
             precio= $("#precio").val();
             precio_mayor= $("#precio_mayor").val();

            if(producto_id !="" && precio!=""){
               precioFinal = precio.replaceAll(".","");
               precioFinal = precioFinal.replaceAll(",","");
               precioMayor = precio_mayor.replaceAll(".","");
               precioMayor = precioMayor.replaceAll(",","");
               //console.log(precioFinal);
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

               //totales para la vista
               var fila= '<tr class="selected" id="fila'+cont+'"><td><button type="button" class="btn btn-danger btn-sm" onclick="eliminar('+cont+');"><i class="fa fa-times fa-2x"></i></button></td> <td><input type="hidden" name="producto_id[]" value="'+producto_id+'">'+producto+'</td> <td><input readonly type="text" id="precio[]" name="precio[]"  value="'+precio+'"> </td><td><input readonly type="text" id="precio_mayor[]" name="precio_mayor[]"  value="'+precio_mayor+'"> </td></tr>';
               cont++;
               limpiar();
               $('#detalles').append(fila);

               }else{

                   Swal.fire({
                   type: 'error',
                   //title: 'Oops...',
                   text: 'Rellene todos los campos',

                   })
               }
        }


        function limpiar(){
           $("#precio").val("");
           $("#precio_mayor").val("0");
        }
        
        function eliminar(index){
           $("#fila" + index).remove();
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
