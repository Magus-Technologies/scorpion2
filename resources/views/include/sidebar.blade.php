<div class="sidebar" data-background-color="dark" style="background-color: #094D93 !important;">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark"
            style="background-color: #094D93 !important; border-bottom: 1px solid gray;">
            <a href="{{ route('dashboard') }}" class="logo">
                <img src="{{ asset('images/scorpion-white.png') }}" alt="navbar brand" class="navbar-brand"
                    height="30" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item active">
                    <a href="{{ route('dashboard') }}">
                        <i class="bi bi-house-door-fill"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="bi bi-truck"></i>
                    </span>
                    <h4 class="text-section">Modulos</h4>
                </li>
                <li class="nav-item submenu">
                    <a data-bs-toggle="collapse" href="#base" class="" aria-expanded="true">
                        <i class="bi bi-truck"></i>
                        <p>Recolección de Residuos</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="base" style="">
                        <ul class="nav nav-collapse">
                            <li class="nav-item">
                                <a href="{{ route('recoleccion.index') }}">
                                    <i class="bi bi-truck"></i>
                                    <p>Recolección</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('puntos-acopio.index') }}">
                                    <i class="bi bi-trash"></i>
                                    <p>Puntos de Acopio</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('residuos.index') }}">
                                    <i class="bi bi-trash"></i>
                                    <p>Residuos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('codigos-basilea.index') }}">
                                    <i class="bi bi-gear-fill"></i>
                                    <p>Código de Basilea</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('auxiliares.index') }}">
                                    <i class="bi bi-gear-fill"></i>
                                    <p>Auxiliares</p>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item submenu">
                    <a data-bs-toggle="collapse" href="#ordenes" class="" aria-expanded="true">
                        <i class="bi bi-clipboard2"></i>
                        <p>Orden de Trabajo</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="ordenes" style="">
                        <ul class="nav nav-collapse">
                            <li class="nav-item">
                                <a href="#">
                                    <i class="bi bi-link-45deg"></i>
                                    <p>Mis Ordenes de Trabajo</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#">
                                    <i class="bi bi-link-45deg"></i>
                                    <p>Adm. Ordenes de Trabajo</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('peligros.index') }}">
                                    <i class="bi bi-arrow-right-circle-fill"></i>
                                    <p>Peligros</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('riesgos.index') }}">
                                    <i class="bi bi-arrow-right-circle-fill"></i>
                                    <p>Riesgos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('controles.index') }}">
                                    <i class="bi bi-arrow-right-circle-fill"></i>
                                    <p>Controles</p>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item submenu">
                    <a data-bs-toggle="collapse" href="#config" class="" aria-expanded="true">
                        <i class="bi bi-gear-fill"></i>
                        <p>Configuración</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="config" style="">
                        <ul class="nav nav-collapse">
                            <li class="submenu">
                                <a data-bs-toggle="collapse" href="#subnav1" class="collapsed" aria-expanded="false">
                                    <span class="sub-item"><i class="bi bi-archive-fill"></i> Accesos</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse" id="subnav1" style="">
                                    <ul class="nav nav-collapse subnav">
                                        <li class="nav-item">
                                            <a href="{{ route('usuarios.index') }}">
                                                <span class="sub-item"><i class="bi bi-person-fill-add"></i>
                                                    <p>Usuarios</p>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="submenu">
                                <a data-bs-toggle="collapse" href="#subnav2" class="collapsed"
                                    aria-expanded="false">
                                    <span class="sub-item"><i class="bi bi-archive-fill"></i> Estructura</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse" id="subnav2" style="">
                                    <ul class="nav nav-collapse subnav">
                                        <li class="nav-item">
                                            <a href="{{ route('empleados.index') }}">
                                                <span class="sub-item"><i class="bi bi-person-fill-add"></i>
                                                    <p>Empleado</p>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('empresa.index') }}">
                                                <span class="sub-item"><i class="bi bi-person-lines-fill"></i>
                                                    <p>Empresa</p>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('estructura.index') }}">
                                                <span class="sub-item"><i class="bi bi-person-lines-fill"></i>
                                                    <p>Estructura</p>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('areas.index') }}">
                                                <span class="sub-item"><i class="bi bi-pin-map-fill"></i>
                                                    <p>Áreas</p>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('cargos.index') }}">
                                                <span class="sub-item"><i class="bi bi-list-columns-reverse"></i>
                                                    <p>Cargos</p>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('ubicacion-geografica.index') }}">
                                                <span class="sub-item"><i class="bi bi-geo-alt"></i>
                                                    <p>Ubicación Geografíca</p>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('vehiculos.index') }}">
                                                <span class="sub-item"><i class="bi bi-car-front-fill"></i>
                                                    <p>Vehiculos</p>
                                                </span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('estructura-auxiliares.index') }}">
                                                <span class="sub-item"><i class="bi bi-gear-fill"></i></i>
                                                    <p>Auxiliares</p>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="submenu">
                                <a data-bs-toggle="collapse" href="#subnav3" class="collapsed"
                                    aria-expanded="false">
                                    <span class="sub-item"><i class="bi bi-archive-fill"></i> Procesos</span>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse" id="subnav3" style="">
                                    <ul class="nav nav-collapse subnav">
                                        <li class="nav-item">
                                            <a href="{{ route('servicios-empresa.index') }}">
                                                <span class="sub-item"><i class="bi bi-gear-fill"></i></i>
                                                    <p>Servicios</p>
                                                </span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ route('cotizaciones.index') }}">
                        <i class="bi bi-clipboard-minus-fill"></i>
                        <p>Cotizaciones</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('propuesta.index') }}">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                        <p>Propuesta Económica</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('servicios.index') }}">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                        <p>Servicios</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('orden-sup.index') }}">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                        <p>Ordenes Trabajo Sup</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('orden-op.index') }}">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                        <p>Ordenes Trabajo Op</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
