<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" key="t-menu">@lang('translation.Menu')</li>

                <li>
                    <a class="waves-effect" href="{{url('cliente')}}" onclick="event.preventDefault(); document.getElementById('cliente-form').submit();">
                    <i class="bx bxs-user-detail"></i>
                    <span>Clientes</span></a>
                    <form id="cliente-form" action="{{url('cliente')}}" method="GET" style="display: none;">
                        {{csrf_field()}} 
                        </form>
                </li> 

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fas fa-cash-register"></i>
                        <span key="t-invoices">Caja</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a class="waves-effect"  href="{{url('caja')}}" onclick="event.preventDefault(); document.getElementById('caja-form').submit();">
                            <span>Cobrar</span></a>
                            <form id="caja-form" action="{{url('caja')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                        <li>
                            <a class="waves-effect"  href="{{url('arqueo')}}" onclick="event.preventDefault(); document.getElementById('arqueo-form').submit();">
                            <span>Arqueo del día</span></a>
                            <form id="arqueo-form" action="{{url('arqueo')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                    </ul>
                </li>

                <li>
                    <a class="waves-effect" href="{{url('producto')}}" onclick="event.preventDefault(); document.getElementById('producto-form').submit();">
                    <i class="bx bxs-user-detail"></i>
                    <span>Productos</span></a>
                    <form id="producto-form" action="{{url('producto')}}" method="GET" style="display: none;">
                        {{csrf_field()}} 
                        </form>
                </li> 

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                    <i class="fas fa-file-invoice-dollar"></i> 
                        <span key="t-invoices">Ventas</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a class="waves-effect"  href="{{url('factura')}}" onclick="event.preventDefault(); document.getElementById('factura-form').submit();">
                            <span>Factura Venta</span></a>
                            <form id="factura-form" action="{{url('factura')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                                </form> 
                        </li>
                        <li><a class="waves-effect"  href="{{url('comprobante')}}" onclick="event.preventDefault(); document.getElementById('comprobante-form').submit();">    
                            <span>Recibos de cobro</span></a>
                            <form id="comprobante-form" action="{{url('comprobante')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                        <li><a class="waves-effect"  href="{{url('pago')}}" onclick="event.preventDefault(); document.getElementById('pago-form').submit();">    
                            <span>Pagos</span></a>
                            <form id="pago-form" action="{{url('pago')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                        <li>
                            <a class="waves-effect" href="{{url('cotizacion')}}" onclick="event.preventDefault(); document.getElementById('cotizacion-form').submit();">
                            <span>Cotización</span></a>
                            <form id="cotizacion-form" action="{{url('cotizacion')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                                </form>
                        </li>
                    </ul>
                     
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                    <i class="fas fa-file-invoice-dollar"></i> 
                        <span key="t-invoices">Compras</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a class="waves-effect"  href="{{url('compra')}}" onclick="event.preventDefault(); document.getElementById('compra-form').submit();">
                            <span>Factura Compra</span></a>
                            <form id="compra-form" action="{{url('compra')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                                </form> 
                        </li>
                        <li><a class="waves-effect"  href="{{url('proveedor')}}" onclick="event.preventDefault(); document.getElementById('proveedor-form').submit();">    
                            <span>Proveedores</span></a>
                            <form id="proveedor-form" action="{{url('proveedor')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                        <li><a class="waves-effect"  href="{{url('gasto')}}" onclick="event.preventDefault(); document.getElementById('gasto-form').submit();">    
                            <span>Gastos</span></a>
                            <form id="gasto-form" action="{{url('gasto')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                        <li><a class="waves-effect"  href="{{url('concepto')}}" onclick="event.preventDefault(); document.getElementById('concepto-form').submit();">    
                            <span>Conceptos para gastos</span></a>
                            <form id="concepto-form" action="{{url('concepto')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                    </ul>
                     
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                    <i class="fas fa-file-signature"></i> 
                        <span key="t-invoices">Nota de Crédito</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a class="waves-effect"  href="{{url('notacliente/create')}}" onclick="event.preventDefault(); document.getElementById('notacliente/create-form').submit();">
                            <span>Crear N.Credito Cliente</span></a>
                            <form id="notacliente/create-form" action="{{url('notacliente/create')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                        <li><a class="waves-effect"  href="{{url('notacliente')}}" onclick="event.preventDefault(); document.getElementById('notacliente-form').submit();">
                            <span>Lista de notas Cliente</span></a>
                            <form id="notacliente-form" action="{{url('notacliente')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                    </ul>                     
                </li>

                <li class="nav-item">
                    <a class="waves-effect"  href="{{url('presupuesto')}}" onclick="event.preventDefault(); document.getElementById('presupuesto-form').submit();">
                    <i class="fas fa-file-invoice-dollar"></i> 
                    <span>Presupuestos</span></a>
                    <form id="presupuesto-form" action="{{url('presupuesto')}}" method="GET" style="display: none;">
                        {{csrf_field()}} 
                        </form> 
                </li>

                <li class="nav-item">
                    <a class="waves-effect" href="{{url('telemarketing')}}" onclick="event.preventDefault(); document.getElementById('telemarketing-form').submit();">
                    <i class="fa fa-clipboard"></i>
                    <span>TELEMARKETING</span></a>
                    <form id="telemarketing-form" action="{{url('telemarketing')}}" method="GET" style="display: none;">
                        {{csrf_field()}} 
                        </form> 
                </li> 

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fa fa-clipboard"></i>
                        <span key="t-invoices">Reportes Telemarketing</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a class="waves-effect"  href="{{url('reporteFecha')}}" onclick="event.preventDefault(); document.getElementById('reporteFecha-form').submit();">    
                            <span>Reporte por Fechas</span></a>
                            <form id="reporteFecha-form" action="{{url('reporteFecha')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                    </ul>
                </li>

                <!-- <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fas fa-cash-register"></i>
                        <span key="t-invoices">Reportes</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a class="waves-effect"  href="{{url('informe')}}" onclick="event.preventDefault(); document.getElementById('informe-form').submit();">
                            <span>Resumen Total</span></a>
                            <form id="informe-form" action="{{url('informe')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                                </form> 
                        </li>
                        <li><a class="waves-effect"  href="{{url('reporteDetalle')}}" onclick="event.preventDefault(); document.getElementById('reporteDetalle-form').submit();">    
                            <span>Reporte por Detalle</span></a>
                            <form id="reporteDetalle-form" action="{{url('reporteDetalle')}}" method="GET" style="display: none;">
                                {{csrf_field()}} 
                            </form> 
                        </li>
                    </ul>
                     
                </li> -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="dripicons-exit"></i>
                        <span key="t-invoices">{{Auth::user()->name}}</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target=".change-password">
                            <i class="bx bx-wrench font-size-16 align-middle me-1 text-danger"></i> 
                            <span key="t-settings">@lang('Cambiar contraseña')</span></a>
                        </li>

                        <li>
                            <a class="dropdown-item text-danger" href="javascript:void();" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bx bx-power-off font-size-16 align-middle me-1 text-danger"></i> 
                            <span key="t-logout">@lang('Cerrar Sesion')</span></a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                    
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->
