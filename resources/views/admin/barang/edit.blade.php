@extends('layouts.app')

@section('title', 'Edit Barang | Maison Glow')

@section('content')

<style>
    .barang-edit-page .edit-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .barang-edit-page .card-header {
        background: #fff;
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .barang-edit-page .card-body {
        padding: 24px;
    }

    .barang-edit-page .form-label {
        font-weight: 600;
    }

    .barang-edit-page .form-control,
    .barang-edit-page .form-select {
        font-size: 14px;
        padding: 10px 12px;
    }

    .barang-edit-page .info-harga {
        font-size: 12px;
        color: #6c757d;
        margin-top: 6px;
    }
</style>

<div class="container-fluid barang-edit-page">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Edit Barang</h3>
        <p class="text-muted mb-0">
            Perbarui informasi produk Maison Glow
        </p>
    </div>

    <!-- FORM EDIT BARANG -->
    <div class="card edit-card">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Form Edit Barang
            </h5>
        </div>

        <div class="card-body">

            @include('layouts.partials.alerts')

            <form action="{{ route('admin.barang.update', $barang->{'Nomor Barang'}) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- JENIS BARANG -->
                <div class="mb-3">

                    <label class="form-label">
                        Jenis Barang
                    </label>

                    <select name="jenis"
                            class="form-select @error('jenis') is-invalid @enderror"
                            required>

                        <option value="F"
                            {{ old('jenis', $barang->{'Jenis Barang'}) == 'F' ? 'selected' : '' }}>
                            Facial Wash
                        </option>

                        <option value="T"
                            {{ old('jenis', $barang->{'Jenis Barang'}) == 'T' ? 'selected' : '' }}>
                            Toner
                        </option>

                        <option value="R"
                            {{ old('jenis', $barang->{'Jenis Barang'}) == 'R' ? 'selected' : '' }}>
                            Serum
                        </option>

                        <option value="M"
                            {{ old('jenis', $barang->{'Jenis Barang'}) == 'M' ? 'selected' : '' }}>
                            Moisturizer
                        </option>

                        <option value="S"
                            {{ old('jenis', $barang->{'Jenis Barang'}) == 'S' ? 'selected' : '' }}>
                            Sunscreen
                        </option>

                    </select>

                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>


                <!-- NAMA BARANG -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Barang
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $barang->{'Nama Barang'}) }}"
                           maxlength="45"
                           required>

                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>


                <!-- SATUAN -->
                <div class="mb-3">

                    <label class="form-label">
                        Satuan
                    </label>

                    <select name="idsatuan"
                            class="form-select @error('idsatuan') is-invalid @enderror"
                            required>

                        @foreach ($satuan as $item)

                            <option
                                value="{{ $item->{'Nomor Satuan'} }}"
                                {{ old('idsatuan', $barang->{'Nomor Satuan'}) == $item->{'Nomor Satuan'} ? 'selected' : '' }}>

                                {{ $item->{'Nama Satuan'} }}

                            </option>

                        @endforeach

                    </select>

                    @error('idsatuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>


                <!-- HARGA BELI -->
                <div class="mb-3">

                    <label class="form-label" for="harga">
                        Harga Beli
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">Rp</span>

                        <input type="number"
                               name="harga"
                               id="harga"
                               class="form-control @error('harga') is-invalid @enderror"
                               value="{{ old('harga', $barang->harga_beli) }}"
                               min="0"
                               step="1"
                               required>

                        @error('harga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="info-harga">
                        Harga beli digunakan sebagai acuan harga satuan
                        pada transaksi pengadaan berikutnya.
                    </div>

                </div>


                <!-- STATUS -->
                <div class="mb-4">

                    <label class="form-label">
                        Status Barang
                    </label>

                    <select name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>

                        <option value="1"
                            {{ old('status', $barang->{'Status'}) == 1 ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('status', $barang->{'Status'}) == 0 ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>


                <!-- TOMBOL -->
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
