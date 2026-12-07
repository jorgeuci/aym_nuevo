@extends('layouts.master')

@section('title') Telemarketing @endsection

@section('css')
<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.css')}}">
<link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
<meta name='csrf-token' content="{{ csrf_token() }}">
<style>
    .btn-toolbar {
        display: none !important;
    }
    #inmueble_select_row {
        width: 100%;
        display: flex;
        align-items: center;
    }
    #inmueble_select_row .col-md-6 {
        flex: 1;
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
                <h2>Nuevo Informe</h2><br />
                @if(session()->has('msj'))
                <div class="alert alert-danger" role="alert">{{session('msj')}}</div>
                @endif
                @if(session()->has('msj2'))
                <div class="alert alert-success" role="alert">{{session('msj2')}}</div>
                @endif
            </div>

            <div class="card-body">
                <form id="form_mora" action="{{route('telemarketing.store')}}" method="POST">
                    @csrf
                    <div class="form-group row">
                        <div class="col-md-4">
                            <label class="col-md-3 form-control-label" for="rol">Cliente</label>
                            <div class="mb-3">
                                <select class="form-control" name="cliente_id" id="cliente_id" style= "width:330px">
                                    <option value="0" readonly>Seleccionar Cliente</option>
                                </select>
                            </div>
                        </div> 
                    </div>
                    
                    <div class="row mb-4">
                        <label class="col-md-2 form-control-label" for="observacion">Que se le Ofreció</label>
                        <div class="col-md-8">
                            <textarea id="consulta"  name="consulta" class="form-control" placeholder="Ingrese oferta" required></textarea>    
                        </div>                            
                    </div>
                    <div class="row mb-4">
                        <label class="col-md-2 form-control-label" for="observacion">Respuesta del cliente</label>
                        <div class="col-md-8">
                            <textarea id="respuesta"  name="respuesta" class="form-control" placeholder="Ingrese respuesta del cliente" required></textarea>    
                        </div>                            
                    </div>
                    <div class="row mb-4">
                        <label class="col-md-2 form-control-label" for="observacion">Observaciones</label>
                        <div class="col-md-8">
                            <input type="text" id="observacion" name="observacion" class="form-control" placeholder="Ingrese observacion">
                        </div>                            
                    </div>
                  
                    <div class="form-group row">
                        <div class="col-md-3">
                            <label class="col-md-5 form-control-label" for="cant_cuota">Próxima Llamada</label>
                            <div class="mb-3"> 
                                <select class="form-control" name="myCheck" id="myCheck" onChange="mostrar(this.value);">                                           
                                    <option value="0">Seleccione</option>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>            
                                </select>
                            </div> 
                        </div>           
                    </div>
                    <div id="text" style="display:none" class="form-group row">
                        <label class="col-md-2 form-control-label" for="observacion">Próxima llamada</label>
                        <div class="col-md-8">
                            <input type="date" id="recordatorio" name="recordatorio" value="{{ date('Y-m-d') }}" class="form-control">
                        </div>                            
                    </div>
                    {{-- <div class="form-group row">
                        <div class="col-md-3">
                            <label class="col-md-5 form-control-label" for="cant_cuota">Estado</label>
                            <div class="mb-3"> 
                                <select class="form-control" name="estado" id="estado">                                                
                                    <option value="0" disabled>Seleccione</option>
                                    <option value="ABIERTO">ABIERTO</option>
                                    <option value="CERRADO">CERRADO</option>
                                </select>
                            </div> 
                        </div>           
                    </div> --}}
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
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
    function mostrar(id) {
        if (id == "Si") {
            $("#text").show();
        }

        if (id == "No") {
            $("#text").hide();
        }
    }
</script> 
<script type="text/javascript">
$(document).ready(function() {
    $("form").keypress(function(e) {
        if (e.which == 13) {
            return false;
        }
    });
});
</script>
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
    const number3 = document.querySelector('.number3');
    
    function formatNumber(n) {
        n = String(n).replace(/\D/g, "");
        return n === '' ? n : Number(n).toLocaleString();
    }
    number3.addEventListener('keyup', (e) => {
        const element = e.target;
        const value = element.value;
        element.value = formatNumber(value);
    });
    </script>

<script>
    const number4 = document.querySelector('.number4');
    
    function formatNumber(n) {
        n = String(n).replace(/\D/g, "");
        return n === '' ? n : Number(n).toLocaleString();
    }
    number4.addEventListener('keyup', (e) => {
        const element = e.target;
        const value = element.value;
        element.value = formatNumber(value);
    });
</script>
<script>
    const number5 = document.querySelector('.number5');
    
    function formatNumber(n) {
        n = String(n).replace(/\D/g, "");
        return n === '' ? n : Number(n).toLocaleString();
    }
    number5.addEventListener('keyup', (e) => {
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


<!-- Plugins js -->
<script src="{{ URL::asset('assets/libs/rwd-table/rwd-table.min.js')}}"></script>
<script src="{{ URL::asset('/assets/js/oventa/oventa.js') }}" defer></script>
<!-- Init js-->
<script src="{{ URL::asset('assets/js/pages/table-responsive.init.js')}}"></script>
<!-- Required datatable js -->
<script src="{{ URL::asset('/assets/libs/datatables/datatables.min.js') }}"></script>
<script src="{{ URL::asset('/assets/libs/jszip/jszip.min.js') }}"></script>
<script src="{{ URL::asset('/assets/libs/pdfmake/pdfmake.min.js') }}"></script>
<!-- Datatable init js -->
<script src="{{ URL::asset('/assets/js/pages/datatables.init.js') }}"></script>
@endsection