var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
var cliente_id = document.getElementById("cliente_id").value
const llenarTablaCuotas = document.getElementById('detalles');
var cont = 0;
total = 0;
subtotal = [];
subtotalSuma = [];
totalVista = 0;
subtotalVista = [];

    async function renderdetalle() 
    {
        console.log('loading');
        // while(llenarTablaCuotas.firstChild)
        // {
        //     llenarTablaCuotas.removeChild(llenarTablaCuotas.firstChild);
        // }
        let notacliente_det = await getDetalles();

        if (notacliente_det.length>0)
        {
            notacliente_det.forEach(od => 
                {
                    notacliente_id = od.id;
                    producto = od.producto;
                    cantidad = od.cantidad;
                    precio = od.precio;
            
                    iva = 11;
        
                    if (producto != "" && cantidad != "" && cantidad > 0 && precio != "")
                    {
                        precioFinal = precio;
                        subtotal[cont] = Math.round(cantidad * precioFinal);
                        subtotalSuma[cont] = Math.round(subtotal[cont]);
                        console.log("sub con descu= " + subtotalSuma[cont]);
                        //total = total + subtotal[cont];                    
                        //funcion para agregar separador de miles
                        var formatNumber = {
                            separador: ".", // separador para los miles
                            sepDecimal: ',', // separador para los decimales
                            formatear: function (num) {
                                num += '';
                                var splitStr = num.split('.');
                                var splitLeft = splitStr[0];
                                //var splitRight = splitStr.length > 1 ? this.sepDecimal + splitStr[1] : '';
                                var regx = /(\d+)(\d{3})/;
                                while (regx.test(splitLeft)) {
                                    splitLeft = splitLeft.replace(regx, '$1' + this.separador + '$2');
                                }
                                return this.simbol + splitLeft;
                            },
                            new: function (num, simbol) {
                                this.simbol = simbol || '';
                                return this.formatear(num);
                            }
                        }
                    precio = formatNumber.new(precioFinal);
                    //totales para la vista
                    subtotalVista[cont] = formatNumber.new(subtotal[cont]);

                    total = total + subtotalSuma[cont]; 
                    totalVista = formatNumber.new(total);                    

                    var fila= '<tr class="selected" id="fila'+cont+'"><td><button type="button" class="btn btn-danger btn-sm" onclick="eliminar('+cont+');"><i class="fa fa-times fa-2x"></i></button></td><td><input type="hidden" name="producto[]" value="'+producto+'">'+producto+'</td> <td><input readonly type="text" id="precio[]" name="precio[]"  value="'+precio+'"> </td>  <td><input readonly style="width:45px" type="number" name="cantidad[]" value="'+cantidad+'"> </td> <td> Gs. '+subtotalVista[cont]+' </td></tr>';

                    }
                    cont++;
                    limpiar();
                    totales();

                    // evaluar();
                    $('#detalles').append(fila);

               
            })           
        }
    }

    async function getDetalles() 
    {
        var notahidden_id = document.getElementById("notahidden_id").value;
        console.log(notahidden_id);
        let url = '../obtenerNotacliente/' + notahidden_id;
        try 
        {
            let res = await fetch(url);
            return await res.json();
        } catch (error) {
            console.log(error);
        }
    };

    window.onload =  renderdetalle();

function limpiar() {

    $("#cantidad").val("");
    $("#precio").val("");
    $("#producto").val("");
    

}

function totales() {

    var formatNumber = {
        separador: ".", // separador para los miles
        sepDecimal: ',', // separador para los decimales
        formatear: function (num) {
            num += '';
            var splitStr = num.split('.');
            var splitLeft = splitStr[0];
            //var splitRight = splitStr.length > 1 ? this.sepDecimal + splitStr[1] : '';
            var regx = /(\d+)(\d{3})/;
            while (regx.test(splitLeft)) {
                splitLeft = splitLeft.replace(regx, '$1' + this.separador + '$2');
            }
            return this.simbol + splitLeft;
        },
        new: function (num, simbol) {
            this.simbol = simbol || '';
            return this.formatear(num);
        }
    }
    subtotal.forEach(calculaTotal);
    function calculaTotal(linea){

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



// function evaluar() {

//     if (total > 0) {

//         $("#guardar").show();

//     } else {

//         $("#guardar").hide();
//     }
// }

function eliminar(index) {
    
    console.log("total="+total);
    console.log("total con descuento=" + subtotalSuma[index]);
    console.log("total sin descuento=" + subtotal[index]);
    
    total = total - subtotalSuma[index];
    //total_iva= total*11/100;
    total_iva = Math.round(total / iva);

    total_pagar_html = total;
    
    console.log("entro en eliminar de js"+total);
    $("#total_html").html("Gs." + total);
    $("#total_iva_html").html("Gs." + total_iva);
    $("#total_pagar_html").html("Gs." + total_pagar_html);
    $("#total_pagar").val(total_pagar_html);
    $("#total").val(total_pagar_html);
    $("#total_iva_10").val(total_iva);

    $("#fila" + index).remove();
    // evaluar();
}
       

   