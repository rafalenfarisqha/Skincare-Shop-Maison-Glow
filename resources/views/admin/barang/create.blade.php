@extends('layouts.admin')

@section('title', 'Tambah Barang | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Tambah Barang</h3>
        <p class="text-muted">
            Tambahkan produk baru ke dalam katalog Maison Glow
        </p>
    </div>

    <!-- FORM TAMBAH BARANG -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Form Tambah Barang</h5>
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

            <form action="{{ route('admin.barang.store') }}"
                  method="POST">

                @csrf

                <!-- Jenis Barang -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jenis Barang
                    </label>

                    <select name="jenis" class="form-select" required>
                        <option value="">-- Pilih Jenis Barang --</option>

                        <option value="F" {{ old('jenis') == 'F' ? 'selected' : '' }}>
                            Facial Wash
                        </option>

                        <option value="T" {{ old('jenis') == 'T' ? 'selected' : '' }}>
                            Toner
                        </option>

                        <option value="R" {{ old('jenis') == 'R' ? 'selected' : '' }}>
                            Serum
                        </option>

                        <option value="M" {{ old('jenis') == 'M' ? 'selected' : '' }}>
                            Moisturizer
                        </option>

                        <option value="S" {{ old('jenis') == 'S' ? 'selected' : '' }}>
                            Sunscreen
                        </option>
                    </select>
                </div>

                <!-- Nama Barang -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Barang
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama barang"
                           value="{{ old('nama') }}"
                           maxlength="45"
                           required>
                </div>

                <!-- Satuan -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Satuan
                    </label>

                    <select name="idsatuan"
                            class="form-select"
                            required>

                        <option value="">-- Pilih Satuan --</option>

                        @foreach ($satuan as $item)
                            <option
                                value="{{ $item->{'Nomor Satuan'} }}"
                                {{ old('idsatuan') == $item->{'Nomor Satuan'} ? 'selected' : '' }}>

                                {{ $item->{'Nama Satuan'} }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Harga -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Harga Barang
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">Rp</span>

                        <input type="number"
                               name="harga"
                               class="form-control"
                               placeholder="Masukkan harga barang"
                               value="{{ old('harga') }}"
                               min="0"
                               required>
                    </div>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Simpan Barang
                    </button>

                    <a href="{{ route('admin.barang.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
