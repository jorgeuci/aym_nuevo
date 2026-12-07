
<input type="text" hidden id="cliente_id" name="cliente_id" class="form-control">

<div class="form-group row">
    <div class="row mb-4">
        <label class="col-md-2 form-control-label" for="consulta">Consulta al cliente</label>
        <div class="col-md-9">
            <input type="text" id="consulta" name="consulta" class="form-control" placeholder="Ingrese el ofrecimiento al cliente">
        </div>
    </div>
</div>

<div class="form-group row">
    <div class="row mb-4">
        <label class="col-md-2 form-control-label" for="respuesta">Respuesta del cliente</label>
        <div class="col-md-9">
            <input type="text" id="respuesta" name="respuesta" class="form-control" placeholder="Ingrese la respuesta del cliente">
        </div>
    </div>
</div>

<div class="form-group row">
    <div class="row mb-4">
        <label class="col-md-2 form-control-label" for="observacion">Observacion</label>
        <div class="col-md-9">
            <input type="text" id="observacion" name="observacion" class="form-control" placeholder="Ingrese la observacion de ser necesaria">
        </div>
    </div>   
</div>

<div class="form-group row">
    <label class="col-md-2 form-control-label" for="myCheck">Próxima Llamada</label>
            
            <div class="col-md-3">
            
                <select class="form-control" name="myCheck" id="myCheck" onclick="mostrar2(this.value);">
                                                
                    <option disabled value="0">Seleccione</option>
                    <option value="Si">Si</option>
                    <option value="No">No</option>

                </select>
                  
            </div> 
            <label class="col-md-5 form-control-label">Clickea sobre el "Si" para ver la fecha</label>
</div> 
   
    <div id="text2" style="display:none" class="form-group row">
                <label class="col-md-2 form-control-label" for="recordatorio">Próxima llamada</label>
                <div class="col-md-4">
                    <input type="date" id="recordatorio" name="recordatorio" value="{{ date('Y-m-d') }}" class="form-control">
                      
                </div>
    </div>


 <div class="form-group row">
        <label class="col-md-2 form-control-label" for="estado">Estado</label>
        
        <div class="col-md-2">
        
            <select class="form-control" name="estado" id="estado">
                                            
                <option value="0" disabled>Seleccione</option>
                <option value="ABIERTO">ABIERTO</option>
                <option value="CERRADO">CERRADO</option>
            </select>
        
        </div>                      
</div>

<div class="modal-footer">
    <button type="submit" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
    <button type="submit" class="btn btn-primary">Guardar</button>
</div>

<script>
    function mostrar2(id) {
        if (id == "Si") {
            $("#text2").show();
        }

        if (id == "No") {
            $("#text2").hide();
        }
    }
    function mostrar3(id) {
        if (id == "Si") {
            $("#text2").show();
        }

        if (id == "No") {
            $("#text2").hide();
        }
    }
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
        $("#idcliente").select2({
            placeholder:'Escribe y Seleciona Cliente',
            allowClear: true,
             minimumInputLength: 4
        });
    });
</script>   
