@extends('layouts.admin')

@section('title', 'Edit Satuan | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Edit Satuan</h3>
        <p class="text-muted">
            Perbarui informasi satuan produk Maison Glow
        </p>
    </div>

    <!-- FORM EDIT SATUAN -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Form Edit Satuan</h5>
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

            <form action="{{ route('admin.satuan.update', $satuan->{'Nomor Satuan'}) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- Nama Satuan -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Satuan
                    </label>

                    <input type="text"
                           name="nama_satuan"
                           class="form-control"
                           value="{{ old('nama_satuan', $satuan->{'Nama Satuan'}) }}"
                           maxlength="45"
                           required>
                </div>

                <!-- Status Satuan -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Status Satuan
                    </label>

                    <select name="status" class="form-select" required>

                        <option value="1"
                            {{ old('status', $satuan->{'Status Satuan'} == 'Aktif' ? 1 : 0) == 1 ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('status', $satuan->{'Status Satuan'} == 'Aktif' ? 1 : 0) == 0 ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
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
