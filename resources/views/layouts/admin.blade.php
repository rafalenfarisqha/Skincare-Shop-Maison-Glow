<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin | Maison Glow')</title>

    {{-- Saya menggunakan bootstrap 5.3.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .sidebar {
            min-height: calc(100vh - 56px);
        }

        .sidebar .nav-link {
            border-radius: 8px;
            padding: 10px 14px;
            transition: background-color 0.2s;
        }

        .sidebar .nav-link:hover {
            background-color: #f0f4ff;
            color: #0d6efd !important;
        }

        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #ffffff !important;
        }

        .sidebar-title {
            font-size: 12px;
            letter-spacing: 0.8px;
        }

        .user-info {
            font-size: 14px;
        }

        .main-content {
            min-height: calc(100vh - 56px);
        }
    </style>
</head>

<body class="bg-light">

    {{-- navigasi bar adminn --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">

            {{-- Nama aplikasi saya Maison Glow--}}
            <a class="navbar-brand fw-bold"
               href="{{ route('admin.dashboard') }}">
                MAISON GLOW
            </a>

            {{-- tombol responsive --}}
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarAdmin"
                    aria-controls="navbarAdmin"
                    aria-expanded="false"
                    aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse"
                 id="navbarAdmin">

                <div class="ms-auto d-flex flex-column flex-lg-row
                            align-items-lg-center gap-3 py-2 py-lg-0">

                    {{-- INFORMASI USER LOGIN --}}
                    <div class="text-white user-info">
                        <span class="fw-semibold">
                            {{ session('username') }}
                        </span>

                        <span class="text-white-50 ms-2">
                            | Administrator
                        </span>
                    </div>

                    {{-- TOMBOL LOGOUT --}}
                    <form action="{{ route('logout') }}"
                          method="POST"
                          class="m-0">

                        @csrf

                        <button type="submit"
                                class="btn btn-outline-light btn-sm px-3">
                            Logout
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </nav>

    {{-- ========================================== --}}
    {{-- LAYOUT UTAMA --}}
    {{-- ========================================== --}}

    <div class="container-fluid">
        <div class="row">

            {{-- ========================================== --}}
            {{-- SIDEBAR ADMIN --}}
            {{-- ========================================== --}}

            <aside class="col-md-3 col-lg-2 bg-white border-end p-3 sidebar">

                {{-- MENU UTAMA --}}
                <h6 class="text-muted fw-bold mb-3 sidebar-title">
                    MENU UTAMA
                </h6>

                <ul class="nav nav-pills flex-column gap-1">

                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-dark' }}">
                            Dashboard
                        </a>
                    </li>

                </ul>

                {{-- MASTER DATA --}}
                <h6 class="text-muted fw-bold mt-4 mb-3 sidebar-title">
                    MASTER DATA
                </h6>

                <ul class="nav nav-pills flex-column gap-1">

                    {{-- DATA BARANG --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.barang.index') }}"
                           class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : 'text-dark' }}">
                            Data Barang
                        </a>
                    </li>

                    {{-- DATA SATUAN --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.satuan.index') }}"
                           class="nav-link {{ request()->routeIs('admin.satuan.*') ? 'active' : 'text-dark' }}">
                            Data Satuan
                        </a>
                    </li>

                    {{-- DATA VENDOR --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.vendor.index') }}"
                           class="nav-link {{ request()->routeIs('admin.vendor.*') ? 'active' : 'text-dark' }}">
                            Data Vendor
                        </a>
                    </li>

                    {{-- DATA USER --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.user.index') }}"
                           class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : 'text-dark' }}">
                            Data User
                        </a>
                    </li>

                    {{-- DATA ROLE --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.role.index') }}"
                           class="nav-link {{ request()->routeIs('admin.role.*') ? 'active' : 'text-dark' }}">
                            Data Role
                        </a>
                    </li>

                    {{-- MARGIN PENJUALAN --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.margin.index') }}"
                           class="nav-link {{ request()->routeIs('admin.margin.*') ? 'active' : 'text-dark' }}">
                            Margin Penjualan
                        </a>
                    </li>

                </ul>

                {{-- TRANSAKSI --}}
                <h6 class="text-muted fw-bold mt-4 mb-3 sidebar-title">
                    TRANSAKSI
                </h6>

                <ul class="nav nav-pills flex-column gap-1">

                    {{-- PENGADAAN --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.pengadaan.index') }}"
                           class="nav-link {{ request()->routeIs('admin.pengadaan.*') ? 'active' : 'text-dark' }}">
                            Pengadaan
                        </a>
                    </li>

                    {{-- PENERIMAAN --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.penerimaan.index') }}"
                           class="nav-link {{ request()->routeIs('admin.penerimaan.*') ? 'active' : 'text-dark' }}">
                            Penerimaan
                        </a>
                    </li>

                    {{-- PENJUALAN ADMIN (MONITORING) --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.penjualan.index') }}"
                           class="nav-link {{ request()->routeIs('admin.penjualan.*') ? 'active' : 'text-dark' }}">
                            Penjualan
                        </a>
                    </li>

                    {{-- RETUR --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.retur.index') }}"
                           class="nav-link {{ request()->routeIs('admin.retur.*') ? 'active' : 'text-dark' }}">
                            Retur
                        </a>
                    </li>

                    {{-- KARTU STOK --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.kartu-stok.index') }}"
                           class="nav-link {{ request()->routeIs('admin.kartu-stok.*') ? 'active' : 'text-dark' }}">
                            Kartu Stok
                        </a>
                    </li>

                </ul>

            </aside>

            {{-- ========================================== --}}
            {{-- KONTEN HALAMAN --}}
            {{-- ========================================== --}}

            <main class="col-md-9 col-lg-10 p-4 main-content">

                @yield('content')

            </main>

        </div>
    </div>

    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>