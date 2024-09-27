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
                <li class="nav-item">
                    <a href="{{ route('empleados.index') }}">
                        <i class="bi bi-truck"></i>
                        <p>Crear Empleado</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('empresa.index') }}">
                        <i class="bi bi-truck"></i>
                        <p>Crear Empresa</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('vehiculos.index') }}">
                        <i class="bi bi-truck"></i>
                        <p>Vehiculos</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('cotizaciones.index') }}">
                        <i class="bi bi-truck"></i>
                        <p>Cotizaciones</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
