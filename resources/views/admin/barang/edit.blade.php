@extends('layouts.admin')

@section('title', 'Edit Barang | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Edit Barang</h3>
        <p class="text-muted">
            Perbarui informasi produk Maison Glow
        </p>
    </div>

    <!-- FORM EDIT BARANG -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Form Edit Barang</h5>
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

            <form action="{{ route('admin.barang.update', $barang->{'Nomor Barang'}) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- Jenis Barang -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jenis Barang
                    </label>

                    <select name="jenis" class="form-select" required>

                        <option value="F" {{ old('jenis', $barang->{'Jenis Barang'}) == 'F' ? 'selected' : '' }}>
                            Facial Wash
                        </option>

                        <option value="T" {{ old('jenis', $barang->{'Jenis Barang'}) == 'T' ? 'selected' : '' }}>
                            Toner
                        </option>

                        <option value="R" {{ old('jenis', $barang->{'Jenis Barang'}) == 'R' ? 'selected' : '' }}>
                            Serum
                        </option>

                        <option value="M" {{ old('jenis', $barang->{'Jenis Barang'}) == 'M' ? 'selected' : '' }}>
                            Moisturizer
                        </option>

                        <option value="S" {{ old('jenis', $barang->{'Jenis Barang'}) == 'S' ? 'selected' : '' }}>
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
                           value="{{ old('nama', $barang->{'Nama Barang'}) }}"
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

                        @foreach ($satuan as $item)

                            <option
                                value="{{ $item->{'Nomor Satuan'} }}"
                                {{ old('idsatuan', $barang->{'Nomor Satuan'}) == $item->{'Nomor Satuan'} ? 'selected' : '' }}>

                                {{ $item->{'Nama Satuan'} }}

                            </option>

                        @endforeach

                    </select>
                </div>

                <!-- Harga Barang -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Harga Barang
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">Rp</span>

                        <input type="number"
                               name="harga"
                               class="form-control"
                               value="{{ old('harga', $barang->{'Harga Barang'}) }}"
                               min="0"
                               required>
                    </div>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Status Barang
                    </label>

                    <select name="status" class="form-select" required>

                        <option value="1"
                            {{ old('status', $barang->{'Status'}) == 1 ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('status', $barang->{'Status'}) == 0 ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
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
