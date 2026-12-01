@extends('layouts.app')

@section('title', 'Data Penjualan')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Data Penjualan</h3>
        <p class="text-muted mb-0">
            Monitoring seluruh transaksi penjualan Maison Glow
        </p>
    </div>

    {{-- RINGKASAN PENJUALAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">
                        Jumlah Transaksi
                    </p>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($ringkasan->jumlah_transaksi, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">
                        Total PPN
                    </p>
                    <h3 class="fw-bold mb-0">
                        Rp {{ number_format($ringkasan->total_ppn, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">
                        Total Penjualan
                    </p>
                    <h3 class="fw-bold text-primary mb-0">
                        Rp {{ number_format($ringkasan->total_penjualan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL PENJUALAN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Daftar Transaksi Penjualan
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle penjualan-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Penjualan</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Subtotal</th>
                            <th>PPN</th>
                            <th>Total Penjualan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($penjualan as $item)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td class="fw-semibold">
                                    #{{ $item->idpenjualan }}
                                </td>

                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    {{ $item->nama_petugas }}
                                </td>

                                <td class="text-nowrap">
                                    Rp {{ number_format($item->subtotal_nilai, 0, ',', '.') }}
                                </td>

                                <td class="text-nowrap">
                                    Rp {{ number_format($item->ppn, 0, ',', '.') }}
                                </td>

                                <td class="fw-bold text-nowrap">
                                    Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.penjualan.show', $item->idpenjualan) }}"
                                       class="btn btn-primary btn-sm px-3">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-5">
                                    Belum ada transaksi penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <p class="small text-muted mt-3 mb-0">
                Halaman ini digunakan untuk memantau transaksi
                penjualan yang telah dicatat oleh Kasir.
            </p>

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

    .penjualan-table {
        font-size: 14px;
    }

    .penjualan-table thead th {
        background: #f3f5f7;
        padding: 14px 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .penjualan-table tbody td {
        padding: 13px 12px;
    }
</style>

@endsection
