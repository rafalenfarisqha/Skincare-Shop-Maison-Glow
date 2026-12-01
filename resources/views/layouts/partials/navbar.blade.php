@php
    $idrole = (int) session('idrole');

    $dashboardRoute = match ($idrole) {
        1 => 'admin.dashboard',
        2 => 'kasir.dashboard',
        5 => 'manajer.dashboard',
        default => 'login'
    };

    $namaRole = match ($idrole) {
        1 => 'Administrator',
        2 => 'Kasir',
        5 => 'Manajer',
        default => 'Pengguna'
    };
@endphp

<nav class="navbar navbar-expand-lg navbar-dark navbar-maison">
    <div class="container-fluid px-3 px-lg-4">

        {{-- nama aplikasi --}}
        <a class="navbar-brand fw-bold"
           href="{{ route($dashboardRoute) }}">
            MAISON GLOW
        </a>

        {{-- tombol responsif --}}
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMaison"
                aria-controls="navbarMaison"
                aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMaison">

            <div class="ms-auto d-flex flex-column flex-lg-row
                        align-items-lg-center gap-3 py-2 py-lg-0">

                {{-- identitas pengguna --}}
                <div class="text-white small">
                    <i class="bi bi-person-circle me-2"></i>

                    <span class="fw-semibold">
                        {{ session('username') }}
                    </span>

                    <span class="text-white-50 ms-2">
                        | {{ $namaRole }}
                    </span>
                </div>

                {{-- logout --}}
                <form action="{{ route('logout') }}"
                      method="POST"
                      class="m-0">
                    @csrf

                    <button type="submit"
                            class="btn btn-outline-light btn-sm px-3">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Logout
                    </button>
                </form>

            </div>
        </div>

    </div>
</nav>
