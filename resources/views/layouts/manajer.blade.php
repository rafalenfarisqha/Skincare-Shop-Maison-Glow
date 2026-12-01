<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Manajer | Maison Glow')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --navy: #263348;
            --sidebar-width: 250px;
            --background: #f5f7fb;
            --primary: #4469d7;
        }

        body {
            background: var(--background);
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #334155;
            margin: 0;
        }

        .top-navbar {
            height: 65px;
            background: var(--navy);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
            display: flex;
            align-items: center;
            padding: 0 25px;
            box-shadow: 0 2px 12px rgba(20, 34, 54, 0.12);
        }

        .navbar-brand-custom {
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: 0.2px;
        }

        .navbar-brand-custom:hover {
            color: #ffffff;
        }

        .navbar-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .navbar-profile-icon {
            width: 37px;
            height: 37px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .navbar-profile-name {
            font-size: 13px;
            font-weight: 600;
            margin: 0;
        }

        .navbar-profile-role {
            color: #c5cfdd;
            font-size: 11px;
            margin: 0;
        }

        .logout-btn {
            color: #e5eaf2;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12px;
            transition: 0.2s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 65px;
            bottom: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid #e8edf3;
            padding: 25px 16px;
            overflow-y: auto;
            z-index: 1040;
        }

        .sidebar-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #9aa6b6;
            padding: 0 15px;
            margin: 0 0 15px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            margin-bottom: 5px;
            color: #68768b;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidebar-link i {
            font-size: 17px;
            width: 21px;
            text-align: center;
        }

        .sidebar-link:hover {
            color: var(--primary);
            background: #f2f5ff;
        }

        .sidebar-link.active {
            color: var(--primary);
            background: #eaf0ff;
            font-weight: 700;
        }

        .sidebar-divider {
            border-top: 1px solid #eef1f5;
            margin: 22px 8px;
        }

        .sidebar-information {
            padding: 15px;
            border-radius: 10px;
            background: #f6f8fc;
            margin-top: 15px;
        }

        .sidebar-information h6 {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
            color: #42516a;
        }

        .sidebar-information p {
            color: #8995a5;
            font-size: 11px;
            line-height: 1.7;
            margin: 0;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 90px 28px 30px;
            min-height: 100vh;
        }

        .mobile-toggle {
            display: none;
            background: transparent;
            border: 0;
            color: #ffffff;
            font-size: 23px;
            margin-right: 12px;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 991px) {
            .mobile-toggle {
                display: inline-block;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                box-shadow: 5px 0 20px rgba(0, 0, 0, 0.07);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 65px 0 0;
                background: rgba(15, 23, 42, 0.35);
                z-index: 1030;
            }

            .main-content {
                margin-left: 0;
                padding: 88px 18px 24px;
            }

            .navbar-profile-name,
            .navbar-profile-role {
                display: none;
            }
        }

        @media (max-width: 575px) {
            .top-navbar {
                padding: 0 15px;
            }

            .navbar-brand-custom {
                font-size: 17px;
            }

            .navbar-profile {
                gap: 8px;
            }

            .navbar-profile-icon {
                display: none;
            }

            .logout-btn {
                padding: 8px 10px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- navbar --}}
    <header class="top-navbar">

        <button
            type="button"
            class="mobile-toggle"
            id="sidebarToggle"
            aria-label="Buka menu navigasi"
            aria-controls="managerSidebar"
            aria-expanded="false"
        >
            <i class="bi bi-list"></i>
        </button>

        <a href="{{ route('manajer.dashboard') }}"
           class="navbar-brand-custom">
            <i class="bi bi-stars me-2"></i>Maison Glow
        </a>

        <div class="navbar-profile">

            <div class="navbar-profile-icon">
                <i class="bi bi-person"></i>
            </div>

            <div>
                <p class="navbar-profile-name">
                    {{ session('username') }}
                </p>

                <p class="navbar-profile-role">
                    Manajer
                </p>
            </div>

            <form action="{{ route('logout') }}"
                  method="POST"
                  class="ms-2">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    <span>Logout</span>
                </button>
            </form>

        </div>
    </header>

    {{-- sidebar --}}
    <aside class="sidebar" id="managerSidebar">

        <p class="sidebar-label">
            MENU UTAMA
        </p>

        <nav aria-label="Navigasi manajer">

            <a href="{{ route('manajer.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('manajer.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('manajer.laporan.index') }}"
               class="sidebar-link {{ request()->routeIs('manajer.laporan.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Laporan Bisnis</span>
            </a>

        </nav>

        <div class="sidebar-divider"></div>

        <p class="sidebar-label">
            INFORMASI
        </p>

        <div class="sidebar-information">
            <h6>
                <i class="bi bi-shield-check me-1"></i>
                Akses Manajer
            </h6>

            <p>
                Anda memiliki akses untuk memantau
                kinerja penjualan, pengadaan, penerimaan,
                retur, dan persediaan barang.
            </p>
        </div>

    </aside>

    {{-- overlay sidebar untuk perangkat mobile --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- konten utama --}}
    <main class="main-content">

        {{-- notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show"
                 role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Tutup">
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show"
                 role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Tutup">
                </button>
            </div>
        @endif

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('managerSidebar');
            const toggle = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');

            function closeSidebar() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                toggle.setAttribute('aria-expanded', 'false');
            }

            toggle.addEventListener('click', function () {
                const isOpen = sidebar.classList.toggle('show');

                overlay.classList.toggle('show', isOpen);
                toggle.setAttribute('aria-expanded', String(isOpen));
            });

            overlay.addEventListener('click', closeSidebar);

            window.addEventListener('resize', function () {
                if (window.innerWidth > 991) {
                    closeSidebar();
                }
            });
        });
    </script>

    @stack('scripts')

</body>
</html>
