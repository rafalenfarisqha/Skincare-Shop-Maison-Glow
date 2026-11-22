@extends('layouts.admin')

@section('title', 'Edit Vendor | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Edit Vendor</h3>
        <p class="text-muted">
            Perbarui informasi vendor Maison Glow
        </p>
    </div>

    <!-- FORM EDIT VENDOR -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Form Edit Vendor</h5>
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

            <form action="{{ route('admin.vendor.update', $vendor->{'Nomor Vendor'}) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- NAMA VENDOR -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Vendor
                    </label>

                    <input type="text"
                           name="nama_vendor"
                           class="form-control"
                           value="{{ old('nama_vendor', $vendor->{'Nama Vendor'}) }}"
                           maxlength="100"
                           required>
                </div>

                <!-- BADAN HUKUM -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Badan Hukum
                    </label>

                    <select name="badan_hukum"
                            class="form-select"
                            required>

                        <option value="P"
                            {{ old('badan_hukum', $vendor->{'Badan Hukum'}) == 'P' ? 'selected' : '' }}>
                            Perseroan Terbatas (PT)
                        </option>

                        <option value="C"
                            {{ old('badan_hukum', $vendor->{'Badan Hukum'}) == 'C' ? 'selected' : '' }}>
                            Commanditaire Vennootschap (CV)
                        </option>

                    </select>
                </div>

                <!-- STATUS -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Status Vendor
                    </label>

                    <select name="status"
                            class="form-select"
                            required>

                        <option value="1"
                            {{ old('status', $vendor->{'Status Vendor'} == 'Aktif' ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('status', $vendor->{'Status Vendor'} == 'Aktif' ? '1' : '0') == '0' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>
                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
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
