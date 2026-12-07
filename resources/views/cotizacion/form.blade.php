     
   
     <div class="row mb-4">
        <label for="horizontal-firstname-input" class="col-sm-2 col-form-label">Moneda</label>
        <div class="col-sm-7">
            <select class="form-control" name="moneda" id="moneda">                                     
                <option value="0" disabled>Seleccione Moneda</option>
                <option value="USD">Dolares</option>
                <option value="GS">Guaranies</option>                
            </select>
        </div>
    </div>
    <div class="row mb-4">
        <label for="horizontal-firstname-input" class="col-sm-3 col-form-label">Compra</label>
        <div class="col-sm-9">
            <input type="text" id="valCompra" name="valCompra" class="form-control" placeholder="Ingrese la compra">
            
        </div>
    </div>
    <div class="row mb-4">
        <label for="horizontal-firstname-input" class="col-sm-3 col-form-label">Venta</label>
        <div class="col-sm-9">
            <input type="text" id="valVenta" name="valVenta" class="form-control" placeholder="Ingrese la venta">
        </div>
    </div>
    <div class="row mb-4">
        <label for="horizontal-firstname-input" class="col-sm-3 col-form-label">Fecha</label>
        <div class="col-sm-9">
            <input type="date" id="fecha" name="fecha" class="form-control" placeholder="Ingrese la venta">
        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div>