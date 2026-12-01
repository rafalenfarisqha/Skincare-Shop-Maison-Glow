<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Maison Glow')</title>

    {{-- bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f6f7fb;
            color: #263348;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .navbar-maison {
            background: #212529;
            min-height: 64px;
        }

        .sidebar {
            min-height: calc(100vh - 64px);
            background: #ffffff;
            border-right: 1px solid #e5e9f0;
        }

        .sidebar-title {
            color: #7b8797;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            color: #42516a;
            font-size: 14px;
            border-radius: 9px;
            padding: 11px 14px;
            display: flex;
            align-items: center;
            gap: 11px;
            transition: background 0.2s;
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar .nav-link:hover {
            background: #edf3ff;
            color: #0d6efd;
        }

        .sidebar .nav-link.active {
            background: #0d6efd;
            color: #ffffff;
            font-weight: 600;
        }

        .main-content {
            min-height: calc(100vh - 64px);
            padding: 28px;
            min-width: 0;

            display: flex;
            flex-direction: column;
        }

        .alert {
            border-radius: 10px;
            font-size: 14px;
        }

        .maison-footer {
            color: #8995a5;
            font-size: 12px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
                border-right: 0;
                border-bottom: 1px solid #e5e9f0;
            }

            .main-content {
                padding: 20px 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- navbar --}}
    @include('layouts.partials.navbar')

    <div class="container-fluid">
        <div class="row">

            {{-- sidebar --}}
            @include('layouts.partials.sidebar')

            {{-- konten utama --}}
            <main class="col-md-9 col-lg-10 main-content">

                @include('layouts.partials.alerts')

                <div class="flex-grow-1">
                    @yield('content')
                </div>

                @include('layouts.partials.footer')

            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
