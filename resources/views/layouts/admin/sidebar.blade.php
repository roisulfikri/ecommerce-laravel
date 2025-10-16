<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="#">Admin Dashboard</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="#">AD</a>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-header">Menu</li>

            <li class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i> <span>Dashboard</span>
                </a>
            </li>

            <li class="{{ Route::is('admin.product*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.product.index') }}">
                    <i class="fas fa-box"></i> <span>Produk</span>
                </a>
            </li>

            <li class="{{ Route::is('admin.history*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.history.index') }}">
                    <i class="fas fa-book"></i> <span>Riwayat Pembelian</span>
                </a>
            </li>

        </ul>
    </aside>
</div>
