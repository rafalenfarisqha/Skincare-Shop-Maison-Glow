@extends('layouts.app')

@section('title', 'Tambah Barang | Maison Glow')

@section('content')

<style>
    .barang-create-page .create-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .barang-create-page .card-header {
        background: #fff;
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .barang-create-page .card-body {
        padding: 24px;
    }

    .barang-create-page .form-label {
        font-weight: 600;
        color: #212529;
    }

    .barang-create-page .form-control,
    .barang-create-page .form-select {
        font-size: 14px;
        padding: 10px 12px;
    }

    .barang-create-page .harga-info {
        background: #f8f9fa;
        color: #6c757d;
        cursor: not-allowed;
    }

    .barang-create-page .info-harga {
        font-size: 12px;
        color: #6c757d;
        margin-top: 6px;
    }
</style>

<div class="container-fluid barang-create-page">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Tambah Barang</h3>
        <p class="text-muted mb-0">
            Tambahkan produk baru ke dalam katalog Maison Glow
        </p>
    </div>

    <!-- FORM TAMBAH BARANG -->
    <div class="card create-card">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Form Tambah Barang
            </h5>
        </div>

        <div class="card-body">

            @include('layouts.partials.alerts')

            <form action="{{ route('admin.barang.store') }}"
                  method="POST">

                @csrf

                <!-- JENIS BARANG -->
                <div class="mb-3">

                    <label class="form-label">
                        Jenis Barang
                    </label>

                    <select name="jenis"
                            class="form-select"
                            required>

                        <option value="">-- Pilih Jenis Barang --</option>

                        <option value="F"
                            {{ old('jenis') == 'F' ? 'selected' : '' }}>
                            Facial Wash
                        </option>

                        <option value="T"
                            {{ old('jenis') == 'T' ? 'selected' : '' }}>
                            Toner
                        </option>

                        <option value="R"
                            {{ old('jenis') == 'R' ? 'selected' : '' }}>
                            Serum
                        </option>

                        <option value="M"
                            {{ old('jenis') == 'M' ? 'selected' : '' }}>
                            Moisturizer
                        </option>

                        <option value="S"
                            {{ old('jenis') == 'S' ? 'selected' : '' }}>
                            Sunscreen
                        </option>

                    </select>

                </div>

                <!-- NAMA BARANG -->
                <div class="mb-3">

                    <label class="form-label">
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

                <!-- SATUAN -->
                <div class="mb-3">

                    <label class="form-label">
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

                <!-- HARGA BELI -->
                <div class="mb-4">

                    <label for="harga" class="form-label">
                        Harga Beli
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">Rp</span>

                        <input type="number"
                            name="harga"
                            id="harga"
                            class="form-control @error('harga') is-invalid @enderror"
                            value="{{ old('harga') }}"
                            min="0"
                            step="1"
                            required>

                        @error('harga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="form-text">
                        Masukkan harga beli barang dari vendor.
                        Harga ini digunakan sebagai acuan transaksi pengadaan.
                    </div>

                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary">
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
