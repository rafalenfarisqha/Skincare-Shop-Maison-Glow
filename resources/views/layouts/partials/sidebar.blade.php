<aside class="col-md-3 col-lg-2 sidebar p-3">

    {{-- menu utama --}}
    <h6 class="sidebar-title mb-3">
        MENU UTAMA
    </h6>

    <ul class="nav nav-pills flex-column gap-1">

        @if (session('idrole') == 1)

            {{-- dashboard admin --}}
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    Dashboard
                </a>
            </li>

        @elseif (session('idrole') == 2)

            {{-- dashboard kasir --}}
            <li class="nav-item">
                <a href="{{ route('kasir.dashboard') }}"
                   class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    Dashboard
                </a>
            </li>

        @elseif (session('idrole') == 5)

            {{-- dashboard manajer --}}
            <li class="nav-item">
                <a href="{{ route('manajer.dashboard') }}"
                   class="nav-link {{ request()->routeIs('manajer.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    Dashboard
                </a>
            </li>

        @endif

    </ul>

    {{-- menu admin --}}
    @if (session('idrole') == 1)

        <h6 class="sidebar-title mt-4 mb-3">
            MASTER DATA
        </h6>

        <ul class="nav nav-pills flex-column gap-1">

            <li class="nav-item">
                <a href="{{ route('admin.barang.index') }}"
                   class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    Data Barang
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.satuan.index') }}"
                   class="nav-link {{ request()->routeIs('admin.satuan.*') ? 'active' : '' }}">
                    <i class="bi bi-rulers"></i>
                    Data Satuan
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.vendor.index') }}"
                   class="nav-link {{ request()->routeIs('admin.vendor.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i>
                    Data Vendor
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.user.index') }}"
                   class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    Data User
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.role.index') }}"
                   class="nav-link {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock"></i>
                    Data Role
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.margin.index') }}"
                   class="nav-link {{ request()->routeIs('admin.margin.*') ? 'active' : '' }}">
                    <i class="bi bi-percent"></i>
                    Margin Penjualan
                </a>
            </li>

        </ul>

        <h6 class="sidebar-title mt-4 mb-3">
            TRANSAKSI
        </h6>

        <ul class="nav nav-pills flex-column gap-1">

            <li class="nav-item">
                <a href="{{ route('admin.pengadaan.index') }}"
                   class="nav-link {{ request()->routeIs('admin.pengadaan.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-plus"></i>
                    Pengadaan
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.penerimaan.index') }}"
                   class="nav-link {{ request()->routeIs('admin.penerimaan.*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-in-down"></i>
                    Penerimaan
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.penjualan.index') }}"
                   class="nav-link {{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    Penjualan
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.retur.index') }}"
                   class="nav-link {{ request()->routeIs('admin.retur.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-return-left"></i>
                    Retur Vendor
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.kartu-stok.index') }}"
                   class="nav-link {{ request()->routeIs('admin.kartu-stok.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-data"></i>
                    Kartu Stok
                </a>
            </li>

        </ul>

        <h6 class="sidebar-title mt-4 mb-3">
            LAPORAN
        </h6>

        <ul class="nav nav-pills flex-column gap-1">
            <li class="nav-item">
                <a href="{{ route('admin.laporan.index') }}"
                   class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i>
                    Laporan Bisnis
                </a>
            </li>
        </ul>

    @endif

    {{-- menu kasir --}}
    @if (session('idrole') == 2)

        <h6 class="sidebar-title mt-4 mb-3">
            TRANSAKSI
        </h6>

        <ul class="nav nav-pills flex-column gap-1">

            <li class="nav-item">
                <a href="{{ route('kasir.penjualan.create') }}"
                   class="nav-link {{ request()->routeIs('kasir.penjualan.create') ? 'active' : '' }}">
                    <i class="bi bi-cart-plus"></i>
                    Tambah Penjualan
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('kasir.penjualan.index') }}"
                   class="nav-link {{ request()->routeIs('kasir.penjualan.index', 'kasir.penjualan.show') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    Riwayat Penjualan
                </a>
            </li>

        </ul>

    @endif

    {{-- menu manajer --}}
    @if (session('idrole') == 5)

        <h6 class="sidebar-title mt-4 mb-3">
            MONITORING
        </h6>

        <ul class="nav nav-pills flex-column gap-1">

            <li class="nav-item">
                <a href="{{ route('manajer.laporan.index') }}"
                   class="nav-link {{ request()->routeIs('manajer.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line"></i>
                    Laporan Bisnis
                </a>
            </li>

        </ul>

        <div class="bg-light rounded-3 p-3 mt-4">
            <p class="fw-semibold small mb-2">
                <i class="bi bi-shield-check me-1"></i>
                Akses Manajer
            </p>

            <p class="text-muted small mb-0">
                Memantau penjualan, pengadaan,
                penerimaan, retur, dan persediaan barang.
            </p>
        </div>

    @endif

</aside>
