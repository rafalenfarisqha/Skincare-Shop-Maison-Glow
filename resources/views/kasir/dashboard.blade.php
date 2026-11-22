@extends('layouts.kasir')

@section('title', 'Dashboard Kasir | Maison Glow')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================== --}}
    {{-- JUDUL DASHBOARD --}}
    {{-- ========================================== --}}
    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-2">
                Dashboard Kasir
            </h3>

            <p class="text-muted mb-0">
                Selamat datang,
                <strong>{{ $username }}</strong>!
                Berikut ringkasan transaksi penjualan Anda.
            </p>
        </div>

        <span class="text-muted">
            {{ now()->translatedFormat('d F Y') }}
        </span>

    </div>

    {{-- ========================================== --}}
    {{-- KARTU RINGKASAN PENJUALAN --}}
    {{-- ========================================== --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL TRANSAKSI --}}
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 kasir-card">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between
                                align-items-center">

                        <div>
                            <p class="text-muted mb-2">
                                Total Transaksi Saya
                            </p>

                            <h3 class="fw-bold mb-0">
                                {{ number_format($ringkasan->jumlah_transaksi, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="summary-icon bg-blue-soft">
                            🧾
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL PENJUALAN --}}
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 kasir-card">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between
                                align-items-center">

                        <div>
                            <p class="text-muted mb-2">
                                Total Nilai Penjualan Saya
                            </p>

                            <h3 class="fw-bold text-primary mb-0">
                                Rp {{ number_format($ringkasan->total_penjualan, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="summary-icon bg-green-soft">
                            💰
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- TRANSAKSI HARI INI --}}
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 kasir-card">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between
                                align-items-center">

                        <div>
                            <p class="text-muted mb-2">
                                Transaksi Hari Ini
                            </p>

                            <h3 class="fw-bold mb-0">
                                {{ number_format($hariIni->jumlah_transaksi, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="summary-icon bg-purple-soft">
                            📅
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- ========================================== --}}
    {{-- PENJUALAN HARI INI --}}
    {{-- ========================================== --}}
    <div class="card border-0 shadow-sm kasir-card mb-4">

        <div class="card-body p-4">

            <div class="row align-items-center g-3">

                <div class="col-md-8">
                    <p class="text-muted mb-2">
                        Total Nilai Penjualan Hari Ini
                    </p>

                    <h2 class="fw-bold text-primary mb-2">
                        Rp {{ number_format($hariIni->total_penjualan, 0, ',', '.') }}
                    </h2>

                    <p class="text-muted small mb-0">
                        Akumulasi nilai transaksi yang Anda
                        catat pada hari ini.
                    </p>
                </div>

                <div class="col-md-4 text-md-end">
                    <a href="{{ route('kasir.penjualan.create') }}"
                       class="btn btn-primary px-4 py-2">

                        + Tambah Penjualan
                    </a>
                </div>

            </div>

        </div>
    </div>

    {{-- ========================================== --}}
    {{-- RIWAYAT PENJUALAN TERBARU --}}
    {{-- ========================================== --}}
    <div class="card border-0 shadow-sm kasir-card mb-4">

        <div class="card-header bg-white px-4 py-3
                    d-flex justify-content-between
                    align-items-center flex-wrap gap-2">

            <h5 class="fw-bold mb-0">
                Penjualan Terbaru Saya
            </h5>

            <a href="{{ route('kasir.penjualan.index') }}"
               class="btn btn-outline-primary btn-sm px-3">

                Lihat Semua
            </a>

        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered
                              table-hover align-middle kasir-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Penjualan</th>
                            <th>Tanggal</th>
                            <th>Petugas Kasir</th>
                            <th>Subtotal</th>
                            <th>PPN</th>
                            <th>Total Penjualan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($penjualanTerbaru as $item)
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

                            </tr>

                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-5">

                                    Belum ada transaksi penjualan
                                    yang tercatat atas nama Anda.

                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <p class="small text-muted mt-3 mb-0">
                Menampilkan maksimal 5 transaksi terbaru
                berdasarkan akun Kasir yang sedang login.
            </p>

        </div>
    </div>

    {{-- ========================================== --}}
    {{-- AKSES CEPAT --}}
    {{-- ========================================== --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm kasir-card h-100">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        🛒 Transaksi Penjualan
                    </h5>

                    <p class="text-muted">
                        Tambahkan transaksi baru untuk
                        mencatat pembelian produk skincare
                        oleh pelanggan.
                    </p>

                    <a href="{{ route('kasir.penjualan.create') }}"
                       class="btn btn-primary px-4">

                        Tambah Penjualan
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm kasir-card h-100">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        📋 Riwayat Penjualan
                    </h5>

                    <p class="text-muted">
                        Lihat daftar transaksi penjualan
                        yang telah dicatat dalam sistem
                        Maison Glow.
                    </p>

                    <a href="{{ route('kasir.penjualan.index') }}"
                       class="btn btn-outline-primary px-4">

                        Lihat Riwayat
                    </a>

                </div>
            </div>
        </div>

    </div>

</div>

<style>
    .kasir-card {
        border-radius: 12px;
        overflow: hidden;
    }

    .kasir-card .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .summary-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .bg-blue-soft {
        background-color: #eaf2ff;
    }

    .bg-green-soft {
        background-color: #eaf7f0;
    }

    .bg-purple-soft {
        background-color: #f3efff;
    }

    .kasir-table {
        font-size: 14px;
    }

    .kasir-table thead th {
        background-color: #f3f5f7;
        padding: 14px 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .kasir-table tbody td {
        padding: 13px 12px;
        vertical-align: middle;
    }
</style>

@endsection