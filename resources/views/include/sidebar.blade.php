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
                @foreach ($modulos as $tipo => $subtipos)
                    <li class="nav-item {{ $tipo ? 'submenu' : '' }}">
                        @if ($tipo == '')
                            <ul class="nav nav-collapse">
                                @foreach ($subtipos as $subtipo => $modulos)
                                    @foreach ($modulos as $mod)
                                        <li class="nav-item">
                                            <a href="{{ route($mod->ruta) }}">
                                                <i class="{{ $mod->icon }}"></i>
                                                <p>{{ $mod->nombre }}</p>
                                            </a>
                                        </li>
                                    @endforeach
                                @endforeach
                            </ul>
                        @else
                            <a data-bs-toggle="collapse" href="#{{ str_replace(' ', '', $tipo) }}" aria-expanded="true">
                                <i class="bi bi-truck"></i>
                                <p>{{ $tipo }}</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="{{ str_replace(' ', '', $tipo) }}">
                                <ul class="nav nav-collapse">
                                    @foreach ($subtipos as $subtipo => $modulos)
                                        @if ($subtipo == '')
                                            @foreach ($modulos as $mod)
                                                <li class="nav-item">
                                                    <a href="{{ $mod->ruta ? route($mod->ruta) : '#' }}">
                                                        <i class="{{ $mod->icon }}"></i>
                                                        <p>{{ $mod->nombre }}</p>
                                                    </a>
                                                </li>
                                            @endforeach
                                        @else
                                            <li class="submenu">
                                                <a data-bs-toggle="collapse"
                                                    href="#{{ str_replace(' ', '', $subtipo) }}" class="collapsed"
                                                    aria-expanded="false">
                                                    <span class="sub-item"><i class="bi bi-archive-fill"></i>
                                                        {{ $subtipo }}</span>
                                                    <span class="caret"></span>
                                                </a>
                                                <div class="collapse" id="{{ str_replace(' ', '', $subtipo) }}">
                                                    <ul class="nav nav-collapse subnav">
                                                        @foreach ($modulos as $mod)
                                                            <li class="nav-item">
                                                                <a href="{{ $mod->ruta ? route($mod->ruta) : '#' }}">
                                                                    <span class="sub-item"><i
                                                                            class="{{ $mod->icon }}"></i>
                                                                        {{ $mod->nombre }}</span>
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </li>
                @endforeach

            </ul>
        </div>
    </div>
</div>
