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
                <h2>Nota de Crédito</h2><br />
                @if(session()->has('msj'))
                <div class="alert alert-danger" role="alert">{{session('msj')}}</div>
                @endif
                @if(session()->has('msj2'))
                <div class="alert alert-success" role="alert">{{session('msj2')}}</div>
                @endif
            </div>

            <div class="card-body">
                <form id="form_mora" action="{{route('notacliente.update','test')}}" method="POST">
                    {{method_field('patch')}}
                        @csrf
                    <div class="form-group row">
                        <div class="col-md-5">
                            <label class="col-md-3 form-control-label" for="rol">Cliente</label>

                            <div class="mb-3">

                                <select class="form-control" name="cliente_id" id="cliente_id" style="width:400px" onchange=" obtenerFacturas()">

                                    <option value="{{$notacliente->cliente_id}}" >{{$notacliente->cliente}}</option>

                                </select>

                            </div>
                            <div class="mb-3">
                                <input type="hidden" id="cliente_id" name="cliente_id" value="{{$notacliente->cliente_id}}" class="form-control">
                                <input readonly type="hidden" id="cliente" name="cliente" value="{{$notacliente->cliente}}" class="form-control">
                                <input type="hidden" id="notahidden_id" name="notahidden_id" value="{{$notacliente->id}}" class="form-control">
                                <input type="hidden" id="iva_5" name="iva_5" value="{{$notacliente->total_iva_5}}" class="form-control">
                                <input type="hidden" id="iva_10" name="iva_10" value="{{$notacliente->total_iva_10}}" class="form-control">
                                <input type="hidden" id="vendedor_id" name="vendedor_id" value="{{$notacliente->vendedor_id}}" class="form-control">
                                <input type="hidden" id="nro_orden" name="nro_orden" value="{{$notacliente->nro_orden}}" class="form-control">
                            </div>
                        </div>
                    </div>
                      <div class="form-group row border">                        
                            <div class="col-md-5">
                                <div class="mb-3">            
                                    <label class="col-md-5 form-control-label" for="cant_cuota">Facturas SII</label>
                                    <select class="form-control" name="factura_id" id="factura_id" >

                                            @if($facturas == null)
                                                <option value="0" disabled>Seleccionar Factura</option>
                                            @else
                                                 <option value="{{$facturas->id}}">{{$facturas->fact_impresion}} - {{number_format(($facturas->total_gral), 0, ",", ".")}}</option>
                                            @endif                                                                        

                                    </select>
                                </div>
                            </div>
                    </div>
                    <div class="form-group row border">
                        <div class="col-md-7">
                            <label class="col-md-5 form-control-label" for="nombre">Producto</label>
                            <div class="mb-3">
                                <input type="text" min="0" id="producto" name="producto" class="form-control"
                                    placeholder="Ingrese el contenido de la nota">
                            </div>
                        </div>
                    <div class="form-group row">
                        <div class="col-md-3">
                            <label class="col-md-6 form-control-label" for="cantidad">Cantidad</label>
                            <div class="mb-3">
                                <input type="number" min="0" id="cantidad" name="cantidad" class="form-control"
                                    placeholder="Ingrese cantidad">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="col-md-5 form-control-label" for="precio">Precio</label>
                            <div class="mb-3">
                                <input type="text" id="precio" name="precio" class="form-control number"
                                    placeholder="Ingrese precio">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="col-md-3 form-control-label" for="precio"></label>
                            <div class="mb-3">
                                <button type="button" id="agregar" class="btn btn-primary"><i
                                        class="fa fa-plus fa-1x"></i> Agregar detalle</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row border">

                        <h3>Detalles</h3>

                        <div class="table-responsive col-md-12">
                            <table id="detalles" class="table table-bordered table-striped table-sm">
                                <thead>
                                    <tr class="bg-info">
                                        <th>Eliminar</th>
                                        <th>Producto</th>
                                        <th>Precio(Gs)</th>
                                        <th>Cantidad</th>
                                        <th>SubTotal (Gs)</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th colspan="4">
                                            <p align="right">TOTAL:</p>
                                        </th>
                                        <th>
                                            <p align="right"><span id="total_html">Gs. 0.00</span>
                                            <input type="hidden" name="total" id="total">
                                        </th>
                                    </tr>

                                    <tr>
                                        <th colspan="4">
                                            <p align="right">TOTAL IVA (5%):</p>
                                        </th>
                                        <th>
                                            <p align="right"><span id="total_iva_5_html">Gs. 0.00</span><input
                                                    type="hidden" name="total_iva_5" id="total_iva_5"></p>
                                        </th>
                                    </tr>

                                    <tr>
                                        <th colspan="4">
                                            <p align="right">TOTAL IVA (10%):</p>
                                        </th>
                                        <th>
                                            <p align="right"><span id="total_iva_html">Gs. 0.00</span><input
                                                    type="hidden" name="total_iva_10" id="total_iva_10"></p>
                                        </th>
                                    </tr>

                                    <tr>
                                        <th colspan="4">
                                            <p align="right">TOTAL PAGAR:</p>
                                        </th>
                                        <th>
                                            <p align="right"><span align="right" id="total_pagar_html">Gs. 0.00</span>
                                                <input type="hidden" name="total_pagar" id="total_pagar">
                                            </p>
                                        </th>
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

                            <button type="submit" class="btn btn-success"><i class="fa fa-save fa-2x"></i>
                                Registrar</button>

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

function formatNumber(n) {
    n = String(n).replace(/\D/g, "");
    return n === '' ? n : Number(n).toLocaleString();
}
number.addEventListener('keyup', (e) => {
    const element = e.target;
    const value = element.value;
    element.value = formatNumber(value);
});
</script>

<script>
const number2 = document.querySelector('.number2');

function formatNumber(n) {
    n = String(n).replace(/\D/g, "");
    return n === '' ? n : Number(n).toLocaleString();
}
number2.addEventListener('keyup', (e) => {
    const element = e.target;
    const value = element.value;
    element.value = formatNumber(value);
});
</script>

<script>
    function obtenerFacturas(){
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        var cliente_factura = document.getElementById("cliente_id").value;
        console.log(cliente_factura);
    
        // Verificar si Select2 está inicializado antes de destruirlo
        if ($('#factura_id').hasClass("select2-hidden-accessible")) {
            $('#factura_id').select2('destroy'); // Destruir si está inicializado
        }
        
        // Limpiar las opciones del select
        $('#factura_id').empty().append('<option value="0" disabled>Seleccionar Factura</option>');
    
        // Inicializar el Select2 con la nueva configuración
        $('#factura_id').select2({
            ajax: {
                url: "{{route('getFacturasCliente') }}",
                type: 'post',
                dataType: 'json',
                delay: 100,
                data: function(params) {
                    return {
                        _token: CSRF_TOKEN,
                        search: params.term,
                        cliente_factura: cliente_factura
                    };
                },
                processResults: function(response) {
                    return {
                        results: response
                    };
                },
                cache: true
            },
            placeholder: 'Seleccionar Factura',
            allowClear: true
        });
    }
</script>


<script type="text/javascript">
    var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
    //console.log(CSRF_TOKEN);
    $(document).ready(function() {
        $('#cliente_id').select2({
            ajax: {
                url: "{{route('getClientesVentas') }}",
                type: 'post',
                dataType: 'json',
                delay: 100,
                data: function(params) {
                    return {
                        _token: CSRF_TOKEN,
                        search: params.term
                    }
                },
                processResults: function(response) {
                    return {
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

      
   
        function agregar(){
   
            //producto_id= $("#producto_id").val();
            producto= $("#producto").val();
            cantidad= $("#cantidad").val();
            precio= $("#precio").val();
            iva=11;
             
                
                 if(producto !="" && cantidad!="" && cantidad>0 && precio!="" && precio!="null"){
                    precioFinal = precio.replaceAll(".","");
                    
                    subtotal[cont]=Math.round(cantidad*precioFinal);
                    total= total+subtotal[cont];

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
                    subtotalVista[cont]=formatNumber.new( subtotal[cont]);
                    totalVista=formatNumber.new (total);
                        
                    var fila= '<tr class="selected" id="fila'+cont+'"><td><button type="button" class="btn btn-danger btn-sm" onclick="eliminar('+cont+');"><i class="fa fa-times fa-2x"></i></button></td><td><input type="hidden" name="producto[]" value="'+producto+'">'+producto+'</td> <td><input readonly type="text" id="precio[]" name="precio[]"  value="'+precio+'"> </td>  <td><input readonly style="width:45px" type="number" name="cantidad[]" value="'+cantidad+'"> </td> <td> Gs. '+subtotalVista[cont]+' </td></tr>';
                    cont++;
                 
                    limpiar();
                    totales();
                    
                    // evaluar();
                    $('#detalles').append(fila);
                    
                    }else{
        
                        Swal.fire({
                        type: 'error',
                        //title: 'Oops...',
                        text: 'Rellene todos los campos del detalle de la venta',
                        
                        })
                    
                    }
            
            
   
       
        function limpiar(){
           
            $("#cantidad").val("");
            $("#precio").val("");
            $("#producto").val("");
          
           
   
        }
   
        function totales(){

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
            

                $("#total_html").html("Gs. " + formatNumber.new(total));
                $("#total").html("Gs. " + total);    
                $("#total").val(total);      
                //total_iva=total*iva/100;
                total_iva=Math.round(total/iva);
                total_pagar=total;
                $("#total_iva_html").html("Gs. " + formatNumber.new(total_iva));
                $("#total_pagar_html").html("Gs. " + formatNumber.new(total_pagar));
                $("#total_pagar").val(total_pagar);
                $("#total_iva_10").val(total_iva);
            
            }
   
            function eliminar(index){
            total=total-subtotal[index];
            //total_iva= total*11/100;
            total_iva=Math.round(total/iva);
            total_pagar_html = total;
            $("#total_html").html("Gs." + total);
            $("#total_iva_html").html("Gs." + total_iva);
            $("#total_pagar_html").html("Gs." + total_pagar_html);
            $("#total_pagar").val(total_pagar_html);
            $("#total").val(total_pagar_html);
            
            $("#fila" + index).remove();
            evaluar();
      
            }
        }
             
    </script>

<!-- Plugins js -->
<script src="{{ URL::asset('/assets/js/notacliente/notacliente.js') }}" defer></script>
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