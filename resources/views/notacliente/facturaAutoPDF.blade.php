<!DOCTYPE>
<html>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Nota de Crédito</title>
<div id="body" class="body">
    <style>
        #seccion1 {
            height: 580px;
        }
        #seccion2 {
            height: 570px;
        }
        #encabezado{
        font-size: 10px;
        }
        #alturaDiv{
        font-size: 10px;
        height: 270px;
        }
        #cabecera{
        height: 100px;
        }
        #cabecera2{
        height: 110px;
        }
        #fecha{
        font-size: 13px;
        }
        #timbrado{
        font-size: 8px;
        }
        #dir{
        font-size: 8px;
        }
        #ruc{
        font-size: 12px;
        }
        #idtd{ border: 1px solid blue; width: 30px; word-wrap: break-word; }
        card-body {
            margin: 1cm 1cm 1cm 1cm;
        }

        th.titulo { 
            width: 100px !important;  
        }
            
        td.gfg { 
            word-break: break-all; 
        } 
        
        .alturatabla { 
                height: 140px !important; 
                margin: 0px 0px 0px 0px;
            }
        .Row
        {
            display: table;
            width: 100%;
            table-layout: fixed;
            border-spacing: 10px;
        }
        .Column
        {
            display: table-cell;
        }
        .firma {
        float: right;
        }
        .total {
        float: right;
        font-size: 12px;
        }
        #numeroletra{
            padding-left: 120px;
            font-size: 12px;
        }
        th.cantidad { 
                width: 70px !important;  
        }
        td.desc { 
            width: 310px !important;  
        } 
        th.precioU { 
            width: 75px !important;  
        }
        th.exe { 
            width: 45px !important;  
        }
        th.cinco { 
            width: 45px !important;  
        }
        th.diez { 
            width: 75px !important;  
        }
        table{
            table-layout: fixed;
            width: 100%;
        }
        table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
        word-wrap: break-word;
        }
        
    </style>

    <section id="seccion">        
        <div id="cabecera">
            <div class="Row">
                <div  class="Column" style="text-align:center;" id="timbrado">
                    
                    <img src="{{ public_path('assets/images/inox.png') }}" alt="logo" height="90px" width="370px" /><br>
                  
                </div>
                
                <div class="Column" id="ruc" style="text-align:center;">
                    {{-- <strong>TIMBRADO N°:</strong> {{$fac[0]->timbrado}}<br>
                    <strong>Fecha Inicio Vigencia:</strong> {{ date('d-m-Y', strtotime($datos_timbrado->ini_timbrado))}}<br>
                    <strong>Fecha Fin Vigencia:</strong> {{ date('d-m-Y', strtotime($datos_timbrado->fin_timbrado))}}<br> --}}
                    <strong>RUC:</strong> 6698924-8<br>
                    <strong>NOTA DE CRÉDITO</strong><br>
                    <strong>NR:</strong> {{$fac[0]->nro_com}}<br>                  
                </div>
            </div>
        </div></br>
        
        <div class="Row">
            <div style="width:60%" class="Column" id="encabezado">                
                <strong>{{$diafecha}} de {{$mesLetra}} de 20{{$agefecha}}</strong><br>
                <strong>SEÑORES: {{$fac[0]->doc_cli}} </strong><br>
                <strong>DIRECCION: {{$fac[0]->direccion}} </strong><br>
            </div>
            <div class="Column" id="encabezado">
                <strong>FACTURA DE ORIGEN: {{$fac[0]->fact_origen}} </strong><br>
                <strong>RUC/CI: {{$fac[0]->num_documento}}</strong><br>
                @php 
                    $limitTel= substr($fac[0]->telefono,0, 15);
                @endphp
                <strong>TELEFONO: {{$limitTel}} </strong><br>
            </div>
            
        </div>
        @php
            $total_venta=0;
            $total_iv5=0;
            $total_iv10=0;
        @endphp
        <div style="border: 1px solid #0F0807;" id="alturaDiv">
            <!-- <table class="table-borderless alturatabla> -->
            <table>
                <thead class = "table-light">
                    <tr>
                        <th id="cant">CANT</th>
                        <th id="desc">DESCRIPCION</th>
                        <th id="precioU">PRECIO UNIT.</th>
                        <th id="exe">%DESC</th>
                        <th id="cinco">%IVA</th>
                        <th id="diez">TOTAL</th>                        
                    </tr>
                </thead>
                @foreach($fac as $f)
                <tbody>
                    <tr>
                        <td style="text-align:center;" style="width:10%">{{$f->cantidad}}</td>                       
                        <td id="desc" style="width:40%">{{$f->descripcion}}</td>
                        <td id="exe" style="text-align:center;width:12%">{{number_format(($f->precio_uni), 0, ",", ".")}}</td> 
                        <td id="cinco" style="text-align:center;width:15">0</td>
                        <td id="exe" style="text-align:center;width:10%">10</td>
                        <td id="diez" style="text-align:center;width:15% ">{{number_format(($f->cantidad*$f->precio_uni), 0, ",", ".")}}</td>
                    </tr>                              
                     @php
                        $total_venta=$total_venta + $f->precio_uni;
                    @endphp
                </tbody>
                @endforeach                
            </table><br>
                <img src="{{ public_path('assets/images/footerfact.jpg') }}" width="100%" />
        </div>
        <div id="encabezado">
            <table>
                <tr>
                    <td colspan=3 id="exe" style="width:40%">VALOR PARCIAL</td>
                    <td id="desc"></td>                    
                    <td ></td>
                    <td id="cinco" ></td>
                    <td id="cinco" ></td>
                    <td id="diez" style="text-align:center;width:15% ">{{number_format(($f->total_gral), 0, ",", ".")}}</td>
                </tr>
                <tr>
                    <td colspan=3 id="exe" style="width:40%">TOTAL A PAGAR</td>
                    <td id="desc"></td>                    
                    <td ></td>
                    <td id="cinco" ></td>
                    <td id="cinco" ></td>
                    <td id="diez" style="text-align:center;width:15% ">{{number_format(($f->total_gral), 0, ",", ".")}}</td>
                </tr>
                @php
                    $tota_iva= $total_iv10 + $total_iv5;
                @endphp
            </table><br>
        </div>
        <div id="numeroletra">
            <strong></strong>TOTAL GUARANIES: {{$tot_pag_let}}<br>
        </div>            
        <div id="numeroletra" style="border: 1px solid #0F0807;" class="Row">
            <div class="Column" id="encabezado">
                <strong>LIQUIDACIÓN IVA (5%):</strong>{{number_format(($fac[0]->iv5), 0, ",", ".")}}<br>
            </div>
            <div class="Column" id="encabezado"> 
                <strong>LIQUIDACIÓN. IVA (10%):</strong> {{number_format(($fac[0]->iv10), 0, ",", ".")}}<br>
            </div>
            <div class="Column" id="encabezado"> 
                <strong>TOTAL IVA:</strong> {{number_format(($fac[0]->iv5+$fac[0]->iv10), 0, ",", ".")}}<br>
            </div>
        </div><br>
    </section> 

<!-- DUPLICADO DE FACTURA -->

     <section id="seccion">        
        <div id="cabecera">
            <div class="Row">
                <div  class="Column" style="text-align:center;" id="timbrado">
                    
                    <img src="{{ public_path('assets/images/inox.png') }}" alt="logo" height="90px" width="370px" /><br>
                    
                </div>
                
                <div class="Column" id="ruc" style="text-align:center;">
                    {{-- <strong>TIMBRADO N°:</strong> {{$fac[0]->timbrado}}<br>
                    <strong>Fecha Inicio Vigencia:</strong> {{ date('d-m-Y', strtotime($datos_timbrado->ini_timbrado))}}<br>
                    <strong>Fecha Fin Vigencia:</strong> {{ date('d-m-Y', strtotime($datos_timbrado->fin_timbrado))}}<br> --}}
                    <strong>RUC:</strong> 6698924-8<br>
                    <strong>NOTA DE CRÉDITO</strong><br>
                    <strong>NR:</strong> {{$fac[0]->nro_com}}<br>                
                </div>
            </div>
        </div></br>
        
        <div class="Row">
            <div style="width:60%" class="Column" id="encabezado">                
                <strong>{{$diafecha}} de {{$mesLetra}} de 20{{$agefecha}}</strong><br>
                <strong>SEÑORES: {{$fac[0]->doc_cli}} </strong><br>
                <strong>DIRECCION: {{$fac[0]->direccion}} </strong><br>
            </div>
            <div class="Column" id="encabezado">
                <strong>FACTURA DE ORIGEN: {{$fac[0]->fact_origen}} </strong><br>
                <strong>RUC/CI: {{$fac[0]->num_documento}}</strong><br>
                @php 
                    $limitTel= substr($fac[0]->telefono,0, 15);
                @endphp
                <strong>TELEFONO: {{$limitTel}} </strong><br>
            </div>
            
        </div>
        @php
            $total_venta=0;
            $total_iv5=0;
            $total_iv10=0;
        @endphp
        <div style="border: 1px solid #0F0807;" id="alturaDiv">
            <!-- <table class="table-borderless alturatabla> -->
            <table>
                <thead class = "table-light">
                    <tr>
                        <th id="cant">CANT</th>
                        <th id="desc">DESCRIPCION</th>
                        <th id="precioU">PRECIO UNIT.</th>
                        <th id="exe">%DESC</th>
                        <th id="cinco">%IVA</th>
                        <th id="diez">TOTAL</th>                        
                    </tr>
                </thead>
                @foreach($fac as $f)
                <tbody>
                    <tr>
                        <td style="text-align:center;" style="width:10%">{{$f->cantidad}}</td>                       
                        <td id="desc" style="width:40%">{{$f->descripcion}}</td>
                        <td id="exe" style="text-align:center;width:12%">{{number_format(($f->precio_uni), 0, ",", ".")}}</td> 
                        <td id="cinco" style="text-align:center;width:15">0</td>
                        <td id="exe" style="text-align:center;width:10%">10</td>
                        <td id="diez" style="text-align:center;width:15% ">{{number_format(($f->cantidad*$f->precio_uni), 0, ",", ".")}}</td>
                    </tr>                              
                     @php
                        $total_venta=$total_venta + $f->precio_uni;
                    @endphp
                </tbody>
                @endforeach                
            </table><br>
                <img src="{{ public_path('assets/images/footerfact.jpg') }}" width="100%" />
        </div>
        <div id="encabezado">
            <table>
                <tr>
                    <td colspan=3 id="exe" style="width:40%">VALOR PARCIAL</td>
                    <td id="desc"></td>                    
                    <td ></td>
                    <td id="cinco" ></td>
                    <td id="cinco" ></td>
                    <td id="diez" style="text-align:center;width:15% ">{{number_format(($f->total_gral), 0, ",", ".")}}</td>
                </tr>
                <tr>
                    <td colspan=3 id="exe" style="width:40%">TOTAL A PAGAR</td>
                    <td id="desc"></td>                    
                    <td ></td>
                    <td id="cinco" ></td>
                    <td id="cinco" ></td>
                    <td id="diez" style="text-align:center;width:15% ">{{number_format(($f->total_gral), 0, ",", ".")}}</td>
                </tr>
                @php
                    $tota_iva= $total_iv10 + $total_iv5;
                @endphp
            </table><br>
        </div>
        <div id="numeroletra">
            <strong></strong>TOTAL GUARANIES: {{$tot_pag_let}}<br>
        </div>            
        <div id="numeroletra" style="border: 1px solid #0F0807;" class="Row">
            <div class="Column" id="encabezado">
                <strong>LIQUIDACIÓN IVA (5%):</strong>{{number_format(($fac[0]->iv5), 0, ",", ".")}}<br>
            </div>
            <div class="Column" id="encabezado"> 
                <strong>LIQUIDACIÓN. IVA (10%):</strong> {{number_format(($fac[0]->iv10), 0, ",", ".")}}<br>
            </div>
            <div class="Column" id="encabezado"> 
                <strong>TOTAL IVA:</strong> {{number_format(($fac[0]->iv5+$fac[0]->iv10), 0, ",", ".")}}<br>
            </div>
        </div>
    </section>
</div>          
</html>
