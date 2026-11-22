<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Kasir | Maison Glow')</title>

    {{-- Bootstrap 5.3.3 --}}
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

        @media (max-width: 767.98px) {
            .sidebar {
                min-height: auto;
                border-bottom: 1px solid #dee2e6;
            }
        }
    </style>
</head>

<body class="bg-light">

    {{-- ========================================== --}}
    {{-- NAVBAR KASIR --}}
    {{-- ========================================== --}}

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">

            {{-- NAMA APLIKASI --}}
            <a class="navbar-brand fw-bold"
               href="{{ route('kasir.dashboard') }}">
                MAISON GLOW
            </a>

            {{-- TOMBOL RESPONSIVE --}}
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarKasir"
                    aria-controls="navbarKasir"
                    aria-expanded="false"
                    aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse"
                 id="navbarKasir">

                {{-- INFORMASI AKUN DAN LOGOUT --}}
                <div class="ms-auto d-flex flex-column flex-lg-row
                            align-items-lg-center gap-3 py-2 py-lg-0">

                    {{-- USERNAME KASIR --}}
                    <div class="text-white user-info">
                        <span class="fw-semibold">
                            {{ session('username') }}
                        </span>

                        <span class="text-white-50 ms-2">
                            | Kasir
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
            {{-- SIDEBAR KASIR --}}
            {{-- ========================================== --}}

            <aside class="col-md-3 col-lg-2 bg-white border-end p-3 sidebar">

                {{-- MENU UTAMA --}}
                <h6 class="text-muted fw-bold mb-3 sidebar-title">
                    MENU UTAMA
                </h6>

                <ul class="nav nav-pills flex-column gap-1">

                    {{-- DASHBOARD --}}
                    <li class="nav-item">
                        <a href="{{ route('kasir.dashboard') }}"
                           class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : 'text-dark' }}">
                            Dashboard
                        </a>
                    </li>

                </ul>

                {{-- TRANSAKSI --}}
                <h6 class="text-muted fw-bold mt-4 mb-3 sidebar-title">
                    TRANSAKSI
                </h6>

                <ul class="nav nav-pills flex-column gap-1">

                    {{-- DAFTAR PENJUALAN --}}
                    <li class="nav-item">
                        <a href="{{ route('kasir.penjualan.index') }}"
                           class="nav-link {{ request()->routeIs('kasir.penjualan.index') ? 'active' : 'text-dark' }}">
                            Penjualan
                        </a>
                    </li>

                    {{-- TAMBAH PENJUALAN --}}
                    <li class="nav-item">
                        <a href="{{ route('kasir.penjualan.create') }}"
                           class="nav-link {{ request()->routeIs('kasir.penjualan.create') ? 'active' : 'text-dark' }}">
                            Tambah Penjualan
                        </a>
                    </li>

                </ul>

                {{-- INFORMASI AKUN --}}
                <div class="mt-4 pt-3 border-top">

                    <p class="text-muted small mb-1">
                        Login sebagai
                    </p>

                    <p class="fw-semibold mb-1">
                        {{ session('username') }}
                    </p>

                    <span class="badge bg-primary">
                        Kasir
                    </span>

                </div>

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