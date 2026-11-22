@extends('layouts.admin')

@section('title', 'Tambah Vendor | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Tambah Vendor</h3>
        <p class="text-muted">
            Tambahkan pemasok baru untuk Maison Glow
        </p>
    </div>

    <!-- FORM TAMBAH VENDOR -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Form Tambah Vendor</h5>
        </div>

        <div class="card-body">

            <!-- Pesan Validasi -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali input Anda:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.vendor.store') }}"
                  method="POST">

                @csrf

                <!-- Nama Vendor -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Vendor
                    </label>

                    <input type="text"
                           name="nama_vendor"
                           class="form-control"
                           placeholder="Masukkan nama vendor"
                           value="{{ old('nama_vendor') }}"
                           maxlength="100"
                           required>
                </div>

                <!-- Badan Hukum -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Badan Hukum
                    </label>

                    <select name="badan_hukum"
                            class="form-select"
                            required>

                        <option value="">-- Pilih Badan Hukum --</option>

                        <option value="P"
                            {{ old('badan_hukum') == 'P' ? 'selected' : '' }}>
                            Perseroan Terbatas (PT)
                        </option>

                        <option value="C"
                            {{ old('badan_hukum') == 'C' ? 'selected' : '' }}>
                            Commanditaire Vennootschap (CV)
                        </option>

                    </select>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Simpan Vendor
                    </button>

                    <a href="{{ route('admin.vendor.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
