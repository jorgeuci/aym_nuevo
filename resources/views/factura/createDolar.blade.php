@extends('layouts.master')

@section('title') Ventas @endsection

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

                       <h2>Factura Venta Dolares</h2><br/>                     
                       @if(session()->has('msj'))
                            <div class="alert alert-danger" role="alert">{{session('msj')}}</div>    
                        @endif
                        @if(session()->has('msj2'))
                            <div class="alert alert-success" role="alert">{{session('msj2')}}</div>    
                        @endif
                   
                    </div>

                    <div class="card-body">
                        <form id="form_mora" action="{{route('storeDolar')}}" method="POST"> 
                            @csrf
                        <div class="form-group row">
                            <div class="col-md-4">
                                <label class="col-md-3 form-control-label" for="rol">Cliente</label>
                                
                                <div class="col-md-4">
                                
                                    <select class="form-control" name="cliente_id" id="cliente_id" style= "width:330px">
                                                                        
                                        <option value="0" disabled>Seleccionar Cliente</option>

                                    </select>
                                
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="col-md-4 form-control-label" for="documento">FACTURAR</label>
                                
                                <div class="col-md-3">
                                
                                    <select class="form-control" name="contable" id="contable">                                                                        
                                        <option disabled>Seleccione</option>
                                        <option value="1">SI</option>
                                        <option value="0">NO</option>

                                    </select>
                                
                                </div>
                            </div>
                            <div class="col-md-5">
                                <label class="col-md-4 form-control-label" for="cantidad">Vendedor/a</label>
                                <div class="mb-3">
                                    <select style= "width:280px" class="form-control" name="vendedor_id" id="vendedor_id">  
                                        <option disabled value="0">Seleccione</option>                     
                                        @foreach($empleados as $v)                                    
                                            <option value="{{$v->id}}">{{$v->nombre}}</option>                                        
                                        @endforeach
                                    </select>                                
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">                            
                            <div class="col-md-3">
                                <label class="col-md-5 form-control-label" for="precio">N° Factura</label>
                                <div class="mb-3">
                                    <input type="text" id="fact_nro" name="fact_nro" class="form-control" placeholder="Ingrese nro de factura" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="col-md-5 form-control-label" for="precio">N° Fact. sugerido</label>
                                <div class="mb-3">
                                    <input readonly type="text" id="fact_nro_sug" name="fact_nro_sug" class="form-control" value="{{$nro_factura[0]->fact_nro + 1}}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="col-md-5 form-control-label" for="precio">Cotización</label>
                                <div class="mb-3">
                                    <input readonly type="text" id="cotizacion" name="cotizacion" class="form-control" value="{{number_format(($cotizaciones->valVenta), 0, ",", ".")}}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row border">
                            <div class="col-md-5">  
                            <label class="col-md-3 form-control-label" for="nombre">Producto</label>
                                <div class="mb-3">
                                    <select class="form-control" name="producto_id" id="producto_id"  onchange="obtenerPrecioDolar()" style= "width:400px">
                                                                    
                                        <option value="0" disabled>Seleccionar Producto</option>

                                    </select>
                                </div>
                                
                            </div>
                            <div class="col-md-4">
                                <label class="col-md-6 form-control-label" for="documento">Tipo Factura</label>
                                
                                <div class="mb-3">
                                
                                    <select class="form-control" name="tipo_factura" id="tipo_factura">
                                                                        
                                        <option value="0" disabled>Seleccione</option>
                                        <option value="0">Contado</option>
                                        <option value="1">Crédito</option>

                                    </select>
                                
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4">
                                <label class="col-md-3 form-control-label" for="cantidad">Cantidad</label>
                                <div class="mb-3">
                                    <input type="number" id="cantidad" name="cantidad" class="form-control" placeholder="Ingrese cantidad">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="col-md-3 form-control-label" for="precio">Precio</label>
                                <div class="mb-3">
                                    <input type="text" id="precio" name="precio" class="form-control number" placeholder="Ingrese precio">
                                </div>
                            </div>
                            <div class="col-md-3"> 
                            <label class="col-md-3 form-control-label" for="precio"></label> 
                                <div class="mb-3">                 
                                    <button type="button" id="agregar" class="btn btn-primary"><i class="fa fa-plus fa-1x"></i> Agregar detalle</button>
                                </div>
                            </div>
                        </div>
                         <div class="form-group row">
                            <div class="col-md-4">
                                <label class="col-md-3 form-control-label" for="precio">Precio USD</label>
                                <div class="mb-3">
                                    <input type="text" id="precio_usd" name="precio_usd" class="form-control" placeholder="Ingrese precio">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4">
                                <label class="col-md-3 form-control-label" for="cantidad">Precio Min.</label>
                                <div class="mb-3">
                                    <input readonly type="text" id="precio_min" name="precio_min" class="form-control" placeholder="Precio mínimo">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="col-md-3 form-control-label" for="precio">Precio Max</label>
                                <div class="mb-3">
                                    <input readonly type="text" id="precio_max" name="precio_max" class="form-control" placeholder="Precio máximo">
                                </div>
                            </div>
                            @if(auth()->user()->idrol == 1)
                            <div class="col-md-4">
                                <label class="col-md-3 form-control-label" for="precio">Stock</label>
                                <div class="mb-3">
                                    <input readonly type="text" id="stock" name="stock" class="form-control" placeholder="Stock">
                                </div>
                            </div>
                            @else
                            <div hidden class="col-md-4">
                                <label class="col-md-3 form-control-label" for="precio">Stock</label>
                                <div class="mb-3">
                                    <input readonly type="text" id="stock" name="stock" class="form-control" placeholder="Stock">
                                </div>
                            </div>
                            @endif
                        </div><br>
                        <div class="form-group row border">

                            <h3>Detalle de la venta</h3>

                            <div class="table-responsive col-md-12">
                                <table id="detalles" class="table table-bordered table-striped table-sm">
                                    <thead>
                                        <tr class="bg-info">
                                            <th>Eliminar</th>
                                            <th>Producto</th>
                                            <th>Precio(USD)</th>
                                            <th>Cantidad</th>
                                            <th>SubTotal (USD)</th>
                                        </tr>
                                    </thead>                                
                                    <tfoot>                             
                                        <tr>
                                            <th  colspan="4"><p align="right">TOTAL:</p></th>
                                            <th><p align="right"><span id="total_html">USD. 0.00</span></th>
                                        </tr>

                                        <tr>
                                            <th colspan="4"><p align="right">TOTAL IVA (5%):</p></th>
                                            <th><p align="right"><span id="total_iva_5_html">USD. 0.00</span><input type="hidden" name="total_iva_5" id="total_iva_5"></p></th>
                                        </tr>

                                        <tr>
                                            <th colspan="4"><p align="right">TOTAL IVA (10%):</p></th>
                                            <th><p align="right"><span id="total_iva_html">USD. 0.00</span><input type="hidden" name="total_iva" id="total_iva"></p></th>
                                        </tr>

                                        <tr>
                                            <th  colspan="4"><p align="right">TOTAL PAGAR:</p></th>
                                            <th><p align="right"><span align="right" id="total_pagar_html">USD. 0.00</span> <input type="hidden" name="total_pagar" id="total_pagar"></p></th>
                                        </tr>  
                                    </tfoot>
                                    <tbody>
                                    </tbody>  
                                </table>
                            </div>
                            
                            </div>

                            <div class="modal-footer form-group row" id="guardar">
                            
                            <div class="col-md">
                            <input type="hidden" name="_token" value="{{csrf_token()}}">
                            
                                <button type="submit" class="btn btn-success" id="btnRegistrar" onclick="disableButton()">
                                <i class="fa fa-save fa-2x"></i> Registrar
                            </button>
                            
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
    $(document).ready(function(){
   
        $("#contable").change( function() {
            if ($(this).val() === "0") {
                $("#fact_nro").prop("readonly", true);
            } else {
                $("#fact_nro").prop("readonly", false);
            }
        });
        
     });
</script>
<script>
    document.getElementById('form_mora').addEventListener('submit', function (event) {
        const btnRegistrar = document.getElementById('btnRegistrar');

        // Deshabilitar el botón para evitar múltiples clics
        btnRegistrar.disabled = true;

        // Cambiar el texto o agregar un spinner para indicar el procesamiento
        btnRegistrar.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Procesando...';
    });
</script>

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
            $('#cliente_id').select2({
                ajax:{
                    url:"{{route('getClientesVentas') }}",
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
     
     $(document).ready(function(){
        
        $("#agregar").click(function(){
   
            agregar();
        });
   
     });
   
      var cont=0;
      total=0;
      subtotal=[];
      totalVista=0;
      subtotalVista=[];

      $("#guardar").hide();
   
        function agregar(){
   
             producto_id= $("#producto_id").val();
             producto= $("#producto_id option:selected").text();
             cantidad= $("#cantidad").val();
             precio= $("#precio").val();
             precio_usd= $("#precio_usd").val();
             stockpro = $("#stock").val();
             precio_minimo= $("#precio_min").val();
             precio_maximo= $("#precio_max").val();
             iva=11;

             if(parseFloat(stockpro) < parseFloat(cantidad)){

                Swal.fire({
                type: 'error',
                title: 'Cuidado',
                text: 'Stock insuficiente!'
                })
                
            }
             
            if(producto_id !="" && cantidad!="" && cantidad>0 && precio_usd!="" && precio_usd!="null"){
               precioFinal = precio_usd.replaceAll(",","");
               subtotal[cont]=(cantidad*precioFinal).toFixed(2);
               total= parseFloat(total) + parseFloat(subtotal[cont]);

               //funcion para agregar separador de miles
              var formatNumber = {
                    separador: ",", // separador para los miles
                    sepDecimal: '.', // separador para los decimales
                    formatear:function (num){
                    num +='';
                    var splitStr = num.split(',');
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
               subtotalVista[cont]=formatNumber.new(subtotal[cont]);
               totalVista=formatNumber.new (total);
                
               var fila= '<tr class="selected" id="fila'+cont+'"><td><button type="button" class="btn btn-danger btn-sm" onclick="eliminar('+cont+
               ');"><i class="fa fa-times fa-2x"></i></button></td> <td><input type="hidden" name="producto_id[]" value="'+producto_id+
               '">'+producto+'</td> <td><input hidden type="text" id="precio[]" name="precio[]"  value="'+precio+
               '"> <input readonly type="text" id="precio_usd[]" name="precio_usd[]"  value="'+precio_usd+
               '"> </td>  <td><input readonly type="number" name="cantidad[]" value="'+cantidad+
               '"> </td> <td>USD. '+subtotalVista[cont]+' </td></tr>';
               cont++;
               limpiar();
               totales();
               
               evaluar();
               $('#detalles').append(fila);
               
               }else{
   
                   Swal.fire({
                   type: 'error',
                   //title: 'Oops...',
                   text: 'Rellene todos los campos del detalle de la venta',
                   
                   })
               
               }
            
        }
   
       
        function limpiar(){
           
           $("#cantidad").val("");
           $("#precio").val("");
           $("#precio_usd").val("");
           
   
        }
   
        function totales(){

            var formatNumber = {
            separador: ",", // separador para los miles
            sepDecimal: '.', // separador para los decimales
            formatear: function(num) {
                num += '';
                var splitStr = num.split(',');
                var splitLeft = splitStr[0];
                //var splitRight = splitStr.length > 1 ? this.sepDecimal + splitStr[1] : '';
                var regx = /(\d+)(\d{3})/;
                while (regx.test(splitLeft)) {
                    splitLeft = splitLeft.replace(regx, '$1' + this.separador + '$2');
                }
                return this.simbol + splitLeft;
            },
            new: function(num, simbol) {
                this.simbol = simbol || '';
                return this.formatear(num);
            }
        }
   
           $("#total_html").html("USD. " + formatNumber.new(total));
           $("#total").html("USD. " + total.toFixed(2));
           //total_iva=total*iva/100;
           total_iva=(total/iva).toFixed(2);
           total_pagar=total.toFixed(2);
           $("#total_iva_html").html("USD. " + formatNumber.new(total_iva));
           $("#total_pagar_html").html("USD. " + formatNumber.new(total_pagar));
           $("#total_pagar").val(total_pagar);
           $("#total_iva").val(total_iva);
           
        }
   
   
   
        function evaluar(){
   
            if(total>0){
   
              $("#guardar").show();
   
            } else{
                 
              $("#guardar").hide();
            }
        }
   
        function eliminar(index){
   
           total=total-subtotal[index];
           //total_iva= total*11/100;
           total_iva=(total/iva).toFixed(2);
           total_pagar_html = total;
          
           $("#total_html").html("USD." + total);
           $("#total_iva_html").html("USD." + total_iva);
           $("#total_pagar_html").html("USD." + total_pagar_html);
           $("#total_pagar").val(total_pagar_html);
          
           $("#fila" + index).remove();
           evaluar();
        }
   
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

    function obtenerPrecioDolar()//funcion para enviar datos de la empresa al form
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
                    var dolar = document.getElementById("cotizacion").value
                    dolar = dolar.replaceAll(".","");
                    precioDolar = data.var[0].precio_venta / dolar;
                    document.getElementById("precio_usd").value = precioDolar.toFixed(2);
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