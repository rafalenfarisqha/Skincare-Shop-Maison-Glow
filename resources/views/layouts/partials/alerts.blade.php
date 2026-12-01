{{-- notifikasi berhasil --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show"
         role="alert">

        <strong>Berhasil!</strong>
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Tutup">
        </button>
    </div>
@endif

{{-- notifikasi gagal --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show"
         role="alert">

        <strong>Gagal!</strong>
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Tutup">
        </button>
    </div>
@endif

{{-- notifikasi validasi --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show"
         role="alert">

        <strong>Periksa kembali data yang dimasukkan.</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Tutup">
        </button>
    </div>
@endif
