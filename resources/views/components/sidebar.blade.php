<aside id="layout-menu" class="layout-menu menu-vertical menu">
    <div class="app-brand demo ps-5">
        <a href="{{ url('/') }}" class="app-brand-link">
            <span class="app-brand-logo demo my-4 rounded-3 p-1">
                <span class="text-primary">
                    <div class="avatar avatar d-flex justify-content-center align-items-center me-1 rounded-4 bg-gradient-tw text-white">
                        <i class="ti ti-shopping-cart icon-md"></i>
                    </div>
                </span>
            </span>
            <span class="app-brand-text demo menu-text fw-bold fs-5 ms-1 d-flex flex-column align-items-start justify-content-center">
                <small class="fs-7 text-primary">Aplikasi</small>
                {{ config('app.name') }}
            </span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="icon-base bx bx-chevron-left"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-header small text-uppercase my-0"><span class="menu-header-text">OVERVIEW</span></li>

        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons text-center icon-lg ti ti-dashboard"></i>
                <div class="text-truncate">Dashboard</div>
            </a>
        </li>

        @canany(['location.view', 'category.view', 'unit.view', 'product.view', 'customer.view', 'supplier.view'])
            <li class="menu-header small text-uppercase my-0"><span class="menu-header-text">DATA MANAGEMENT</span></li>
        @endcanany

        @can('location.view')
            <li class="menu-item {{ request()->routeIs('location.*') ? 'active' : '' }}">
                <a href="{{ route('location.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-flag-2"></i>
                    <div class="text-truncate">Lokasi</div>
                </a>
            </li>
        @endcan

        @can('category.view')
            <li class="menu-item {{ request()->routeIs('category.*') ? 'active' : '' }}">
                <a href="{{ route('category.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-folder"></i>
                    <div class="text-truncate">Kategori</div>
                </a>
            </li>
        @endcan

        @can('unit.view')
            <li class="menu-item {{ request()->routeIs('unit.*') ? 'active' : '' }}">
                <a href="{{ route('unit.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-scale"></i>
                    <div class="text-truncate">Satuan</div>
                </a>
            </li>
        @endcan

        @can('product.view')
            <li class="menu-item {{ request()->routeIs('product.*') ? 'active' : '' }}">
                <a href="{{ route('product.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-box"></i>
                    <div class="text-truncate">Produk</div>
                </a>
            </li>
        @endcan

        @can('customer.view')
            <li class="menu-item {{ request()->routeIs('customer.*') ? 'active' : '' }}">
                <a href="{{ route('customer.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-users-plus"></i>
                    <div class="text-truncate">Pelanggan</div>
                </a>
            </li>
        @endcan

        @can('supplier.view')
            <li class="menu-item {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                <a href="{{ route('supplier.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-building-store"></i>
                    <div class="text-truncate">Pemasok</div>
                </a>
            </li>
        @endcan

        @canany(['cashier.view', 'sale.view'])
            <li class="menu-header small text-uppercase my-0"><span class="menu-header-text">TRANSAKSI</span></li>
        @endcanany

        @can('cashier.view')
            <li class="menu-item">
                <a href="{{ route('cashier.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-cash-register"></i>
                    <div class="text-truncate">Kasir</div>
                </a>
            </li>
        @endcan

        @can('sale.view')
            <li class="menu-item {{ request()->routeIs('sale.*') ? 'active' : '' }}">
                <a href="{{ route('sale.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-shopping-cart-check"></i>
                    <div class="text-truncate">Penjualan</div>
                </a>
            </li>
        @endcan

        {{-- <li class="menu-item">
            <a href="#" class="menu-link">
                <i class="menu-icon tf-icons text-center icon-lg ti ti-restore"></i>
                <div class="text-truncate">Pengembalian</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link">
                <i class="menu-icon tf-icons text-center icon-lg ti ti-database-cog"></i>
                <div class="text-truncate">Adjustment</div>
            </a>
        </li> --}}

        {{-- <li class="menu-header small text-uppercase my-0"><span class="menu-header-text">LAPORAN</span></li> --}}

        {{-- <li class="menu-item">
            <a href="#" class="menu-link">
                <i class="menu-icon tf-icons text-center icon-lg ti ti-chart-arrows-vertical"></i>
                <div class="text-truncate">Penjualan</div>
            </a>
        </li> --}}

        {{-- <li class="menu-item">
            <a href="#" class="menu-link">
                <i class="menu-icon tf-icons text-center icon-lg ti ti-chart-histogram"></i>
                <div class="text-truncate">Keuntungan</div>
            </a>
        </li> --}}

        @canany(['user.view', 'role.view', 'permission.view'])
            <li class="menu-header small text-uppercase my-0"><span class="menu-header-text">USER MANAGEMENT</span></li>
        @endcanany

        @can('user.view')
            <li class="menu-item {{ request()->routeIs('user.*') ? 'active' : '' }}">
                <a href="{{ route('user.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-user"></i>
                    <div class="text-truncate">User</div>
                </a>
            </li>
        @endcan

        @canany(['role.view', 'permission.view'])
            <li class="menu-item {{ request()->routeIs('acl.*') ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-user-shield"></i>
                    <div class="text-truncate">Akses Group</div>
                </a>
                <ul class="menu-sub">
                    @can('permission.view')
                        <li class="menu-item {{ request()->routeIs('acl.permission.*') ? 'active' : '' }}">
                            <a href="{{ route('acl.permission.index') }}" class="menu-link">
                                <div class="text-truncate">Hak Akses</div>
                            </a>
                        </li>
                    @endcan
                    @can('role.view')
                        <li class="menu-item {{ request()->routeIs('acl.role.*') ? 'active' : '' }}">
                            <a href="{{ route('acl.role.index') }}" class="menu-link">
                                <div class="text-truncate">Group</div>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany

        @can('setting.view')
            <li class="menu-header small text-uppercase my-0"><span class="menu-header-text">GENERAL</span></li>

            <li class="menu-item {{ request()->routeIs('setting.*') ? 'active' : '' }}">
                <a href="{{ route('setting.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons text-center icon-lg ti ti-settings-2"></i>
                    <div class="text-truncate">Setting</div>
                </a>
            </li>
        @endcan
    </ul>
</aside>

<div class="menu-mobile-toggler d-xl-none rounded-1">
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
        <i class="bx bx-menu icon-base"></i>
        <i class="bx bx-chevron-right icon-base"></i>
    </a>
</div>
