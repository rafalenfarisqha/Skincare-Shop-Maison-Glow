@extends('layouts.app')

@section('title', 'Edit Penerimaan | Maison Glow')

@section('content')

<style>
    .edit-penerimaan-page .card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .edit-penerimaan-page .card-header {
        background: #fff;
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .edit-penerimaan-page .card-body {
        padding: 20px;
    }

    .edit-penerimaan-page .info-label {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .edit-penerimaan-page .info-value {
        font-size: 15px;
        font-weight: 600;
        color: #212529;
    }

    .edit-penerimaan-page .table {
        font-size: 14px;
        vertical-align: middle;
    }

    .edit-penerimaan-page .table thead th {
        background: #f8f9fa;
        color: #212529;
        font-weight: 600;
        white-space: nowrap;
    }

    .edit-penerimaan-page .table td,
    .edit-penerimaan-page .table th {
        padding: 12px 10px;
    }

    .edit-penerimaan-page .form-control {
        font-size: 14px;
    }

    .edit-penerimaan-page .form-control:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.12);
    }

    .edit-penerimaan-page .btn-simpan {
        white-space: nowrap;
    }

    .edit-penerimaan-page .catatan {
        color: #6c757d;
        font-size: 14px;
        line-height: 1.6;
    }
</style>

<div class="container-fluid edit-penerimaan-page">

    <!-- Judul halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
        <div>
            <h3 class="fw-bold mb-2">
                Edit Penerimaan
            </h3>
            <p class="text-muted mb-0">
                Perbarui jumlah barang yang diterima Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.penerimaan.index') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    <!-- Informasi penerimaan -->
    <div class="card mb-4">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Informasi Penerimaan
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="info-label">
                        ID Penerimaan
                    </div>
                    <div class="info-value">
                        #{{ $penerimaan->idpenerimaan }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">
                        ID Pengadaan
                    </div>
                    <div class="info-value">
                        #{{ $penerimaan->idpengadaan }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">
                        Tanggal Penerimaan
                    </div>
                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($penerimaan->created_at)->format('d/m/Y H:i') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-label">
                        Vendor
                    </div>
                    <div class="info-value">
                        {{ $penerimaan->nama_vendor }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-label">
                        Petugas
                    </div>
                    <div class="info-value">
                        {{ $penerimaan->username }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Detail barang -->
    <div class="card">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Detail Barang Diterima
            </h5>
        </div>

        <div class="card-body">

            <p class="text-muted mb-3">
                Ubah jumlah penerimaan pada barang yang diperlukan.
                Nama barang dan harga satuan tidak dapat diubah.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Gagal menyimpan perubahan.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered align-middle mb-0">

                    <thead>
                        <tr>
                            <th style="width: 55px;" class="text-center">
                                No
                            </th>
                            <th>Nama Barang</th>
                            <th class="text-center">Jumlah Lama</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal Saat Ini</th>
                            <th style="width: 160px;">Jumlah Baru</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($detail as $index => $item)

                            <tr>
                                <td class="text-center">
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->nama_barang }}
                                    </div>

                                    <small class="text-muted">
                                        ID Barang: {{ $item->idbarang }}
                                    </small>
                                </td>

                                <td class="text-center">
                                    {{ number_format($item->jumlah_terima, 0, ',', '.') }}
                                </td>

                                <td class="text-nowrap">
                                    Rp {{ number_format($item->harga_satuan_terima, 0, ',', '.') }}
                                </td>

                                <td class="text-nowrap fw-semibold">
                                    Rp {{ number_format(
                                        $item->jumlah_terima * $item->harga_satuan_terima,
                                        0, ',', '.'
                                    ) }}
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        class="form-control"
                                        name="jumlah_terima"
                                        form="form-edit-{{ $item->iddetail_penerimaan }}"
                                        min="1"
                                        step="1"
                                        value="{{ old('iddetail_penerimaan') == $item->iddetail_penerimaan
                                            ? old('jumlah_terima', $item->jumlah_terima)
                                            : $item->jumlah_terima }}"
                                        required
                                    >
                                </td>

                                <td class="text-center">
                                    <form
                                        id="form-edit-{{ $item->iddetail_penerimaan }}"
                                        action="{{ route('admin.penerimaan.update', $penerimaan->idpenerimaan) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="hidden"
                                            name="iddetail_penerimaan"
                                            value="{{ $item->iddetail_penerimaan }}"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-primary btn-sm btn-simpan"
                                        >
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-4">
                                    Belum ada detail penerimaan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="catatan mt-4">
                <strong>Catatan:</strong>
                Setiap perubahan jumlah penerimaan akan divalidasi oleh
                Trigger BEFORE UPDATE dan dicatat sebagai koreksi pada
                Kartu Stok melalui Trigger AFTER UPDATE.
            </div>

        </div>
    </div>

</div>

@endsection
