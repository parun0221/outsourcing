<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <span class="brand-text">TALMAS</span> 
        @if(auth()->user()->role === 'admin')
            <span class="admin-text">ADMIN</span>
        @endif
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        {{-- <li class="menu-item">
            <a href="index.html" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li> --}}
        @can('isAdmin', Auth::user()) 
        <li class="menu-item {{ request()->is('admin-employee*') ? 'active' : '' }}">
            <a href="/admin-employee" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div>Talent</div>
            </a>
        </li>
        <li class="menu-item {{ request()->is('admin-customer*') ? 'active' : '' }}">
            <a href="/admin-customer" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div>Client</div>
            </a>
        </li>
        <li class="menu-item {{ request()->is('admin-skill*') ? 'active' : '' }}">
            <a href="/admin-skill" class="menu-link">
                <i class="menu-icon tf-icons bx bx-trophy"></i>
                <div>Skill</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('admin-position*') ? 'active' : '' }}">
            <a href="/admin-position" class="menu-link">
                <i class="menu-icon tf-icons bx bx-trophy"></i>
                <div>Position</div>
            </a>
        </li>
        @endcan
        
        @can('isCustomer', Auth::user())     
        <li class="menu-item {{ request()->is('customer-employee*') ? 'active' : '' }}">
            <a href="/customer-employee" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div>Talent</div>
            </a>
        </li>
        @endcan
        
        {{-- <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-layout"></i>
            <div data-i18n="Layouts">Layouts</div>
            </a>
            <ul class="menu-sub">
            <li class="menu-item">
                <a href="layouts-without-menu.html" class="menu-link">
                <div data-i18n="Without menu">Without menu</div>
                </a>
            </li>
            </ul>
        </li> --}}


        {{-- <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Pages</span>
        </li> --}}
    </ul>
</aside>