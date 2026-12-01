@extends('layouts.app')

@section('title', 'Detail Retur Barang')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">
                Detail Retur #{{ $retur->idretur }}
            </h3>

            <p class="text-muted mb-0">
                Rincian pengembalian barang kepada vendor Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.retur.index') }}"
           class="btn btn-outline-secondary px-4">
            Kembali
        </a>
    </div>

    {{-- INFORMASI RETUR --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Informasi Retur
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">
                    <p class="text-muted mb-1">ID Retur</p>
                    <p class="fw-semibold mb-0">
                        #{{ $retur->idretur }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">Tanggal Retur</p>
                    <p class="fw-semibold mb-0">
                        {{ \Carbon\Carbon::parse($retur->created_at)->format('d/m/Y H:i') }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">ID Penerimaan</p>
                    <p class="fw-semibold mb-0">
                        #{{ $retur->idpenerimaan }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">ID Pengadaan</p>
                    <p class="fw-semibold mb-0">
                        #{{ $retur->idpengadaan }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">Nama Vendor</p>
                    <p class="fw-semibold mb-0">
                        {{ $retur->nama_vendor }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">Petugas Admin</p>
                    <p class="fw-semibold mb-0">
                        {{ $retur->nama_petugas }}
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- DETAIL BARANG RETUR --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Barang yang Diretur
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered align-middle retur-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jumlah Retur</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal Retur</th>
                            <th>Alasan Retur</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($detail as $item)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->nama_barang }}
                                </td>

                                <td>
                                    {{ number_format($item->jumlah_retur, 0, ',', '.') }}
                                </td>

                                <td class="text-nowrap">
                                    Rp {{ number_format($item->harga_satuan_terima, 0, ',', '.') }}
                                </td>

                                <td class="fw-semibold text-nowrap">
                                    Rp {{ number_format($item->subtotal_retur, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->alasan }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    Tidak ada detail barang retur.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>
    </div>

    {{-- RINGKASAN RETUR --}}
    @php
        $totalJenis = count($detail);
        $totalJumlah = collect($detail)->sum('jumlah_retur');
        $totalNilai = collect($detail)->sum('subtotal_retur');
    @endphp

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Ringkasan Retur
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">
                    Jenis Barang Diretur
                </span>

                <span class="fw-semibold">
                    {{ number_format($totalJenis, 0, ',', '.') }}
                </span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">
                    Total Jumlah Retur
                </span>

                <span class="fw-semibold">
                    {{ number_format($totalJumlah, 0, ',', '.') }} pcs
                </span>
            </div>

            <hr class="my-3">

            <div class="d-flex justify-content-between align-items-center gap-3">
                <span class="fw-bold">
                    Total Nilai Barang Retur
                </span>

                <h4 class="fw-bold text-primary mb-0 text-nowrap">
                    Rp {{ number_format($totalNilai, 0, ',', '.') }}
                </h4>
            </div>

        </div>
    </div>

    <p class="small text-muted mt-3 mb-0">
        Nilai retur menunjukkan nilai barang yang dikembalikan
        berdasarkan harga penerimaan, bukan otomatis nilai uang
        yang telah dikembalikan oleh vendor.
    </p>

</div>

<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .retur-table {
        font-size: 14px;
    }

    .retur-table thead th {
        background-color: #f3f5f7;
        padding: 14px 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .retur-table tbody td {
        padding: 13px 12px;
    }
</style>

@endsection
