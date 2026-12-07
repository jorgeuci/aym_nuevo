<!DOCTYPE>
<html>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte por Fechas</title>
    
    <div class="card-body">
    <style> 
        #datos{
        text-align: left;
        font-size: 11px;
        font-family: "Times New Roman", Times, serif;
        LINE-HEIGHT:10px;
        /* font-weight: bold; */
        }
        #letratabla{
        text-align: left;
        font-size: 12px;
        font-family: "Times New Roman", Times, serif;
        LINE-HEIGHT:8px;
        /* font-weight: bold; */
        }
        #dictamen{
        text-align: left;
        font-size: 18px;
        font-family: "Times New Roman", Times, serif;
        /* font-weight: bold; */
        }
        #titulo{
        text-align: center;
        font-family: "Times New Roman", Times, serif;
        /* font-weight: bold; */
        }
        footer {
            /* background-color: black; */
            
            LINE-HEIGHT:5px;
            font-size: 9px;
            bottom: 0;
            width: 100%;
            height: 30px;
            position: fixed;
            /* color: white; */
            }
            hr {
            height: 0,3px;
            background-color: black;
            }
            .table {
            display: table;
            width: 100%;
            max-width: 100%;
            margin-bottom: 1rem;
            background-color: transparent;
            border-collapse: collapse;
            font-size: 12px;
            font-family: "Times New Roman", Times, serif;
        }
        .table-bordered {
            border: 1px solid #c2cfd6;
        }
        thead {
            display: table-header-group;
            vertical-align: middle;
            border-color: inherit;
        }
        tr {
            display: table-row;
            vertical-align: inherit;
            border-color: inherit;
        }
        .table th, .table td {
            padding: 0.40rem;
            vertical-align: top;
            border-top: 1px solid #c2cfd6;
        }
        .table thead th {
            vertical-align: bottom;
            border-bottom: 1px solid #c2cfd6;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 1px;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #c2cfd6;
        }
        th, td {
            display: table-cell;
            vertical-align: inherit;
        }
        th {
            font-weight: bold;
            text-align: -internal-center;
            text-align: left;
        }
        tbody {
            display: table-row-group;
            vertical-align: middle;
            border-color: inherit;
        }
        tr {
            display: table-row;
            vertical-align: inherit;
            border-color: inherit;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.05);
        }
        .izquierda{
            float:left;
        }
        .derecha{
            float:right;
        }

        #hr{
		page-break-after: always;
		border: none;
		margin: 0;
		padding: 0;
	    }
        #totales{		
            background-color: rgba(255,255,0,1);
            font-size: 12px;
            font-family: "Times New Roman", Times, serif;
            font-weight: bold;
        }
        #totales2{		
            background-color: #FFFFFF;
            font-size: 11px;
            font-family: "Times New Roman", Times, serif;
        }
        #marco{
		
            page-break-inside: auto;
	    }
        body {
            margin: 1cm 1cm 1cm;
        }
    </style>
   
    <header>
        <h2 id="titulo" class="text-center">Arqueo del dia: {{ date('d-m-Y', strtotime($fecha_arqueo)) }}</h2>   
                        <h3 id="titulo" class="text-center">Cajero: {{ $cajeroNombre }}</h3>

    </header>
    <section id="marco">
        <div>
            <h3>GUARANÍES</h3>
            <table id="letratabla" class="table table-bordered table-striped table-sm">  
           <thead>                               
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Pago / Factura Nro</th>
                    <th>Importe</th>
                    <th>Efectivo</th>
                    <th>Transf</th>
                    <th>Cheque</th>
                    <th>T. Debito</th>
                    <th>T. Crédito</th>
                </tr>    
            </thead>
            
            <tbody>
            @php
                $totaldia = 0;
                $totalefe = 0;
                $totaltran = 0;
                $totalche = 0;
                $totaltd = 0;
                $totaltc = 0;                   
            @endphp
            @if($arqueo=="Vacio")
                <tr><td><h3>NO HUBO COBROS</h3></td></tr>
                </tbody>
                @else
                    @foreach($arqueo as $ar)
                        @if($ar->moneda == "GS")
                        <tr>                                    
                            <td>{{ date('d-m-Y', strtotime($ar->fechapago)) }}</td>
                            <td>{{$ar->cliente}}</td>
                            <td>Pago {{$ar->cuota}} / {{$ar->producto}}</td>
                            <td>Gs. {{number_format(($ar->importe), 0, ",", ".")}} </td>  
                            <td>Gs. {{number_format($ar->total_pagf, 0, ",", ".")}}</td>
                            <td>Gs. {{number_format($ar->total_pagtr, 0, ",", ".")}}</td>
                            <td>Gs. {{number_format($ar->total_pagch, 0, ",", ".")}}</td>
                            <td>Gs. {{number_format($ar->total_pagtd, 0, ",", ".")}}</td>
                            <td>Gs. {{number_format($ar->total_pagtc, 0, ",", ".")}}</td>                          
                        </tr>  
                        @php
                            $totaldia=$totaldia + $ar->importe;  
                            $totalefe=$totalefe + $ar->total_pagf; 
                            $totaltran=$totaltran + $ar->total_pagtr; 
                            $totalche=$totalche + $ar->total_pagch; 
                            $totaltd=$totaltd + $ar->total_pagtd; 
                            $totaltc=$totaltc + $ar->total_pagtc;                                                       
                        @endphp
                        @endif
                @endforeach
                <tr id="totales"> 
                    <td></td> 
                    <td></td>     
                    <td>Total</td>                                                 
                    <td>Gs. {{number_format(($totaldia), 0, ",", ".")}}</td>  
                    <td>Gs. {{number_format(($totalefe), 0, ",", ".")}}</td> 
                    <td>Gs. {{number_format(($totaltran), 0, ",", ".")}}</td> 
                    <td>Gs. {{number_format(($totalche), 0, ",", ".")}}</td> 
                    <td>Gs. {{number_format(($totaltd), 0, ",", ".")}}</td> 
                    <td>Gs. {{number_format(($totaltc), 0, ",", ".")}}</td>                                               
                </tr>
            </tbody>
            @endif
        </table>
        </div>

        <div>
             <h3>DÓLARES</h3>
            <table id="letratabla" class="table table-bordered table-striped table-sm">  
           <thead>                               
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Pago / Factura Nro</th>
                    <th>Importe</th>
                    <th>Efectivo</th>
                    <th>Transf</th>
                    <th>Cheque</th>
                    <th>T. Debito</th>
                    <th>T. Crédito</th>
                </tr>    
            </thead>
            
            <tbody>
            @php
                $totaldia_usd = 0;
                $totalefe_usd = 0;
                $totaltran_usd = 0;
                $totalche_usd = 0;
                $totaltd_usd = 0;
                $totaltc_usd = 0;                   
            @endphp
            @if($arqueo=="Vacio")
                <tr><td><h3>NO HUBO COBROS</h3></td></tr>
                </tbody>
                @else
                    @foreach($arqueo as $ar)
                        @if($ar->moneda == "USD")
                        <tr>                                    
                            <td>{{ date('d-m-Y', strtotime($ar->fechapago)) }}</td>
                            <td>{{$ar->cliente}}</td>
                            <td>Pago {{$ar->cuota}} / {{$ar->producto}}</td>
                            <td>USD. {{number_format(($ar->importe), 2, ".", "")}} </td>  
                            <td>USD. {{number_format($ar->total_pagf, 2, ".", "")}}</td>
                            <td>USD. {{number_format($ar->total_pagtr, 2, ".", "")}}</td>
                            <td>USD. {{number_format($ar->total_pagch, 2, ".", "")}}</td>
                            <td>USD. {{number_format($ar->total_pagtd, 2, ".", "")}}</td>
                            <td>USD. {{number_format($ar->total_pagtc, 2, ".", "")}}</td>                          
                        </tr>  
                        @php
                            $totaldia_usd=$totaldia_usd + $ar->importe;  
                            $totalefe_usd=$totalefe_usd + $ar->total_pagf; 
                            $totaltran_usd=$totaltran_usd + $ar->total_pagtr; 
                            $totalche_usd=$totalche_usd + $ar->total_pagch; 
                            $totaltd_usd=$totaltd_usd + $ar->total_pagtd; 
                            $totaltc_usd=$totaltc_usd + $ar->total_pagtc;                                                       
                        @endphp
                        @endif
                @endforeach
                <tr id="totales"> 
                    <td></td> 
                    <td></td>     
                    <td>Total</td>                                                 
                    <td>USD. {{number_format(($totaldia_usd), 2, ".", "")}}</td>  
                    <td>USD. {{number_format(($totalefe_usd), 2, ".", "")}}</td> 
                    <td>USD. {{number_format(($totaltran_usd), 2, ".", "")}}</td> 
                    <td>USD. {{number_format(($totalche_usd), 2, ".", "")}}</td> 
                    <td>USD. {{number_format(($totaltd_usd), 2, ".", "")}}</td> 
                    <td>USD. {{number_format(($totaltc_usd), 2, ".", "")}}</td>                                               
                </tr>
            </tbody>
            @endif
        </table>
        </div>
    </section>  
  <footer>
    <hr>
    <p><b>Credipar S.A.</b> <b>Usuario:</b> {{auth()->user()->name}}</p>
    <p><b>{{date('d-m-Y H:i:s')}}</b></p>
  </footer>
</html>