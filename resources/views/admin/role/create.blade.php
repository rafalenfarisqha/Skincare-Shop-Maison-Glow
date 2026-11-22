@extends('layouts.admin')

@section('title', 'Tambah Role | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Tambah Role</h3>
        <p class="text-muted">
            Tambahkan hak akses pengguna baru ke Maison Glow
        </p>
    </div>

    <!-- FORM TAMBAH ROLE -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Form Tambah Role</h5>
        </div>

        <div class="card-body">

            <!-- PESAN VALIDASI -->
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

            <form action="{{ route('admin.role.store') }}"
                  method="POST">

                @csrf

                <!-- NAMA ROLE -->
                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Nama Role
                    </label>

                    <input type="text"
                           name="nama_role"
                           class="form-control"
                           placeholder="Masukkan nama role"
                           value="{{ old('nama_role') }}"
                           maxlength="100"
                           required>

                    <small class="text-muted">
                        Contoh: Admin, Kasir, Gudang, atau Customer.
                    </small>

                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary">
                        Simpan Role
                    </button>

                    <a href="{{ route('admin.role.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
