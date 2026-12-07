 
    <div class="row mb-4">
                <label for="nombre" class="col-sm-3 col-form-label">Nombre</label>
                <div class="col-sm-9">
                    <input type="text" id="nombre" name="nombre" class="form-control"  placeholder="Ingrese nombre y apellido">
                </div>
    </div>

    <div class="row mb-4">
                <label for="apellido" class="col-sm-3 col-form-label">N° Documento</label>
                <div class="col-sm-9">
                    <input type="text" id="num_documento" name="num_documento" class="form-control"  placeholder="Ingrese nro documento">
                </div>
    </div>
    
    <div class="row mb-4">
                <label for="horizontal-firstname-input" class="col-sm-3 col-form-label">N° Patronal</label>
                <div class="col-sm-9">
                    <input type="text" id="nro_patronal" name="nro_patronal" class="form-control" placeholder="Ingrese nro patronal">
                </div>
    </div>
    
    <div class="row mb-2">
                <label class="col-md-3 col-form-label" for="telefono">Telefono</label>
                <div class="col-md-6">
                  
                    <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Ingrese el telefono">
                       
                </div>
    </div>

    <div class="row mb-2">
                <label class="col-md-3 col-form-label" for="telefono">Salario Básico</label>
                <div class="col-md-6">
                  
                    <input type="text" id="salario_basico" name="salario_basico" class="form-control" placeholder="Ingrese el salario basico">
                       
                </div>
    </div>

    <div class="row mb-4">
        <label for="horizontal-firstname-input" class="col-sm-2 col-form-label">IPS</label>
        <div class="col-sm-2">                            
            <select class="form-control" name="ips_id" id="ips_id">                                                                        
                <option disabled>Seleccione</option>
                <option value="0">NO</option>
                <option value="1">SI</option>
            </select>                            
        </div>
    </div>    

    <div class="col-md-5">
        <label class="col-md-4 form-control-label" for="cantidad">Usuario</label>
        <div class="mb-3">
            <select style= "width:280px" class="form-control" name="user_id" id="user_id">  
                <option disabled value="0">Seleccione</option>                     
                @foreach($usuarios as $u)                                    
                    <option value="{{$u->id}}">{{$u->name}}</option>                                        
                @endforeach
            </select>                                
        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div>