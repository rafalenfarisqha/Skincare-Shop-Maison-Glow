@extends('layouts.app')

@section('title', 'Edit Pengadaan | Maison Glow')

@section('content')

<style>
    .edit-pengadaan .card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .edit-pengadaan .card-header {
        background: #ffffff;
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .edit-pengadaan .card-body {
        padding: 24px;
    }

    .edit-pengadaan .form-label {
        font-weight: 600;
    }

    .edit-pengadaan .ringkasan-item {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 10px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .edit-pengadaan .ringkasan-item:last-child {
        border-bottom: none;
    }

    .edit-pengadaan .ringkasan-total {
        font-weight: 700;
        font-size: 17px;
        color: #212529;
    }
</style>

<div class="container-fluid edit-pengadaan">

    <div class="mb-4">
        <h3 class="fw-bold mb-2">Edit Pengadaan</h3>
        <p class="text-muted mb-0">
            Perbarui informasi transaksi pengadaan barang Maison Glow
        </p>
    </div>

    <div class="card mb-4">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Form Edit Pengadaan
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.pengadaan.update', $pengadaan->idpengadaan) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            ID Pengadaan
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ $pengadaan->idpengadaan }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Petugas Pengadaan
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ $username }}"
                               readonly>
                    </div>

                    <div class="col-md-6">
                        <label for="idvendor" class="form-label">
                            Vendor
                        </label>

                        <select name="idvendor"
                                id="idvendor"
                                class="form-select @error('idvendor') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Vendor --</option>

                            @foreach ($vendor as $item)
                                <option value="{{ $item->idvendor }}"
                                    {{ old('idvendor', $pengadaan->idvendor) == $item->idvendor ? 'selected' : '' }}>
                                    {{ $item->nama_vendor }}
                                    {{ (int) $item->status === 0 ? '(Tidak Aktif)' : '' }}
                                </option>
                            @endforeach

                        </select>

                        @error('idvendor')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            Vendor yang tidak aktif hanya dapat dipertahankan
                            jika sebelumnya sudah digunakan.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">
                            Status Pengadaan
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>

                            <option value="1"
                                {{ old('status', $pengadaan->status) == '1' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0"
                                {{ old('status', $pengadaan->status) == '0' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4 flex-wrap">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.pengadaan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

    <div class="card">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Ringkasan Nilai Pengadaan
            </h5>
        </div>

        <div class="card-body">

            <div class="ringkasan-item">
                <span>Subtotal Pengadaan</span>
                <span>
                    Rp {{ number_format($ringkasan->subtotal_nilai, 0, ',', '.') }}
                </span>
            </div>

            <div class="ringkasan-item">
                <span>PPN</span>
                <span>
                    Rp {{ number_format($ringkasan->ppn, 0, ',', '.') }}
                </span>
            </div>

            <div class="ringkasan-item ringkasan-total">
                <span>Total Pengadaan</span>
                <span>
                    Rp {{ number_format($ringkasan->total_nilai, 0, ',', '.') }}
                </span>
            </div>

            <div class="alert alert-light border mt-3 mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Halaman ini digunakan untuk mengubah vendor dan status pengadaan.
                Detail barang serta nilai transaksi tidak diubah melalui form ini.
            </div>

        </div>
    </div>

</div>

@endsection
