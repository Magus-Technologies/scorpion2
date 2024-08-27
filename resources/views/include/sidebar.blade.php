<div class="sidebar" data-background-color="dark" style="background-color: #094D93 !important;">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark"
            style="background-color: #094D93 !important; border-bottom: 1px solid gray;">
            <a href="/" class="logo">
                <img src="{{ asset('images/scorpion-white.png') }}" alt="navbar brand" class="navbar-brand" height="30" />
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
                    <a href="/">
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
                {{-- <li class="nav-item">
                    <a href="">
                        <i class="bi bi-truck"></i>
                        <p>Programación Delivery</p>
                    </a>
                </li> --}}
            </ul>
        </div>
    </div>
</div>
