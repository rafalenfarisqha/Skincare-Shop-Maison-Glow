@extends('layouts.admin')

@section('title', 'Tambah Satuan | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Tambah Satuan</h3>
        <p class="text-muted">
            Tambahkan satuan baru untuk produk Maison Glow
        </p>
    </div>

    <!-- FORM TAMBAH SATUAN -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Form Tambah Satuan</h5>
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

            <form action="{{ route('admin.satuan.store') }}"
                  method="POST">

                @csrf

                <!-- Nama Satuan -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Nama Satuan
                    </label>

                    <input type="text"
                           name="nama_satuan"
                           class="form-control"
                           placeholder="Contoh: Pcs, Bottle, Jar"
                           value="{{ old('nama_satuan') }}"
                           maxlength="45"
                           required>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Simpan Satuan
                    </button>

                    <a href="{{ route('admin.satuan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
