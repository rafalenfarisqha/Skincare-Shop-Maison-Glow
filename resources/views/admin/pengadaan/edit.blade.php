@extends('layouts.admin')

@section('title', 'Edit Pengadaan | Maison Glow')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================== --}}
    {{-- JUDUL HALAMAN --}}
    {{-- ========================================== --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Edit Pengadaan Barang</h3>
        <p class="text-muted mb-0">
            Perbarui informasi transaksi pengadaan barang Maison Glow.
        </p>
    </div>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- ========================================== --}}
    {{-- INFORMASI PENGADAAN --}}
    {{-- ========================================== --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3 px-4">
            <h5 class="fw-bold mb-0">
                Informasi Pengadaan
            </h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.pengadaan.update', $pengadaan->idpengadaan) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- NOMOR PENGADAAN --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Nomor Pengadaan
                        </label>

                        <input type="text"
                               class="form-control bg-light"
                               value="#{{ $pengadaan->idpengadaan }}"
                               readonly>

                        <small class="text-muted">
                            Nomor transaksi tidak dapat diubah.
                        </small>
                    </div>

                    {{-- STATUS PENGADAAN --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Status Pengadaan
                        </label>

                        <select name="status"
                                class="form-select"
                                required>

                            <option value="1"
                                @selected(old('status', $pengadaan->status) == '1')>
                                Aktif
                            </option>

                            <option value="0"
                                @selected(old('status', $pengadaan->status) == '0')>
                                Tidak Aktif
                            </option>

                        </select>
                    </div>

                    {{-- VENDOR --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Vendor
                        </label>

                        <select name="idvendor"
                                class="form-select"
                                required>

                            <option value="">
                                -- Pilih Vendor --
                            </option>

                            @foreach ($vendor as $v)
                                <option value="{{ $v->idvendor }}"
                                    @selected(old('idvendor', $pengadaan->idvendor) == $v->idvendor)>

                                    {{ $v->nama_vendor }}

                                </option>
                            @endforeach

                        </select>

                        <small class="text-muted">
                            Pilih vendor yang sesuai dengan pengadaan.
                        </small>
                    </div>

                    {{-- PETUGAS OTOMATIS DARI SESSION --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Petugas Admin
                        </label>

                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $username }}"
                               readonly>

                        <small class="text-muted">
                            Otomatis sesuai akun Admin
                            yang sedang login.
                        </small>
                    </div>

                </div>

                <hr class="my-4">

                {{-- TOMBOL AKSI --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.pengadaan.index') }}"
                       class="btn btn-secondary px-4">
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

    {{-- ========================================== --}}
    {{-- RINGKASAN NILAI PENGADAAN --}}
    {{-- ========================================== --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3 px-4">
            <h5 class="fw-bold mb-0">
                Ringkasan Nilai Pengadaan
            </h5>
        </div>

        <div class="card-body p-4">

            <p class="text-muted mb-4">
                Ringkasan nilai berdasarkan detail barang
                yang tercatat pada transaksi pengadaan.
            </p>

            <div class="row justify-content-end">

                <div class="col-md-6">

                    {{-- SUBTOTAL --}}
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal Pengadaan</span>

                        <strong>
                            Rp {{ number_format($ringkasan->subtotal_nilai, 0, ',', '.') }}
                        </strong>
                    </div>

                    {{-- PPN --}}
                    <div class="d-flex justify-content-between mb-3">
                        <span>PPN</span>

                        <strong>
                            Rp {{ number_format($ringkasan->ppn, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr>

                    {{-- TOTAL PENGADAAN --}}
                    <div class="d-flex justify-content-between align-items-center">

                        <strong>Total Pengadaan</strong>

                        <h5 class="fw-bold text-primary mb-0">
                            Rp {{ number_format($ringkasan->total_nilai, 0, ',', '.') }}
                        </h5>

                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .form-control,
    .form-select {
        padding: 10px 12px;
        border-radius: 8px;
    }

    .form-control[readonly] {
        background-color: #f8f9fa;
        cursor: default;
    }

    .btn {
        border-radius: 8px;
    }
</style>

@endsection