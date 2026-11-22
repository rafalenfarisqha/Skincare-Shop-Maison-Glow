@extends('layouts.kasir')

@section('title', 'Detail Penjualan | Maison Glow')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================== --}}
    {{-- JUDUL HALAMAN --}}
    {{-- ========================================== --}}
    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-2">
                Detail Penjualan #{{ $penjualan->idpenjualan }}
            </h3>

            <p class="text-muted mb-0">
                Rincian transaksi penjualan Maison Glow
            </p>
        </div>

        <a href="{{ route('kasir.penjualan.index') }}"
           class="btn btn-outline-secondary px-4">
            Kembali
        </a>

    </div>

    {{-- ========================================== --}}
    {{-- INFORMASI PENJUALAN --}}
    {{-- ========================================== --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Informasi Transaksi
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-6">
                    <p class="text-muted mb-1">
                        Nomor Penjualan
                    </p>

                    <p class="fw-semibold mb-0">
                        #{{ $penjualan->idpenjualan }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">
                        Tanggal Transaksi
                    </p>

                    <p class="fw-semibold mb-0">
                        {{ \Carbon\Carbon::parse($penjualan->created_at)->format('d/m/Y H:i') }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">
                        Petugas Kasir
                    </p>

                    <p class="fw-semibold mb-0">
                        {{ $penjualan->nama_petugas }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-muted mb-1">
                        Margin Penjualan
                    </p>

                    <p class="fw-semibold mb-0">
                        {{ number_format($penjualan->persen_margin, 2, ',', '.') }}%
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- ========================================== --}}
    {{-- DETAIL BARANG YANG TERJUAL --}}
    {{-- ========================================== --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Daftar Barang Terjual
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered
                              table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga Satuan</th>
                            <th class="text-center">Jumlah</th>
                            <th>Subtotal</th>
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

                                <td class="text-nowrap">
                                    Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    {{ $item->jumlah }}
                                </td>

                                <td class="fw-semibold text-nowrap">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    Tidak ada detail barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- RINGKASAN PENJUALAN --}}
    {{-- ========================================== --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Ringkasan Pembayaran
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="row justify-content-end">

                <div class="col-md-5">

                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal Penjualan</span>

                        <strong>
                            Rp {{ number_format($penjualan->subtotal_nilai, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>PPN</span>

                        <strong>
                            Rp {{ number_format($penjualan->ppn, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between
                                align-items-center">

                        <strong>Total Pembayaran</strong>

                        <h4 class="fw-bold text-primary mb-0">
                            Rp {{ number_format($penjualan->total_nilai, 0, ',', '.') }}
                        </h4>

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

    .table {
        font-size: 14px;
    }

    .table thead th {
        background-color: #f3f5f7;
        font-weight: 700;
        padding: 14px 12px;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 13px 12px;
        vertical-align: middle;
    }
</style>

@endsection