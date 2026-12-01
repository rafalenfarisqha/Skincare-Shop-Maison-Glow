@extends('layouts.app')

@section('title', 'Dashboard Kasir | Maison Glow')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL DASHBOARD --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">Dashboard Kasir</h3>
            <p class="text-muted mb-0 dashboard-description">
                Ringkasan transaksi penjualan Maison Glow
            </p>
        </div>

        <span class="text-muted dashboard-date">
            {{ now()->translatedFormat('d F Y') }}
        </span>
    </div>

    {{-- RINGKASAN PENJUALAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 kasir-card">
                <div class="card-body p-4">
                    <p class="text-muted kasir-stat-label">
                        Total Transaksi Saya
                    </p>

                    <h3 class="fw-bold kasir-stat-value mb-0">
                        {{ number_format($totalPenjualan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 kasir-card">
                <div class="card-body p-4">
                    <p class="text-muted kasir-stat-label">
                        Transaksi Hari Ini
                    </p>

                    <h3 class="fw-bold kasir-stat-value mb-0">
                        {{ number_format($penjualanHariIni->total_transaksi, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 kasir-card">
                <div class="card-body p-4">
                    <p class="text-muted kasir-stat-label">
                        Omzet Hari Ini
                    </p>

                    <h3 class="fw-bold kasir-stat-value text-primary mb-0">
                        Rp {{ number_format($penjualanHariIni->total_omzet, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- TOMBOL TAMBAH PENJUALAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <h5 class="fw-bold mb-0">
            Transaksi Penjualan
        </h5>

        <a href="{{ route('kasir.penjualan.create') }}"
           class="btn btn-primary px-4">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Penjualan
        </a>
    </div>

    {{-- RIWAYAT PENJUALAN TERBARU --}}
    <div class="card border-0 shadow-sm kasir-card mb-4">

        <div class="card-header bg-white px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">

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

                <table class="table table-bordered table-hover align-middle kasir-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Penjualan</th>
                            <th>Tanggal</th>
                            <th>Petugas Kasir</th>
                            <th>Total Penjualan</th>
                            <th class="text-center">Aksi</th>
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

                                <td class="fw-bold text-nowrap">
                                    Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('kasir.penjualan.show', $item->idpenjualan) }}"
                                       class="btn btn-primary btn-sm px-3">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-5">
                                    Belum ada transaksi penjualan
                                    yang tercatat atas nama Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <p class="text-muted mt-3 mb-0 dashboard-note">
                Menampilkan maksimal 5 transaksi terbaru
                berdasarkan akun Kasir yang sedang login.
            </p>

        </div>
    </div>

</div>

<style>
    .kasir-card {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e9ecef !important;
    }

    .kasir-card .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .dashboard-description,
    .dashboard-date {
        font-size: 16px;
    }

    .kasir-stat-label {
        font-size: 16px;
        margin-bottom: 16px;
    }

    .kasir-stat-value {
        font-size: 30px;
        color: #212529;
        overflow-wrap: anywhere;
    }

    .kasir-table {
        font-size: 15px;
    }

    .kasir-table thead th {
        background-color: #f3f5f7;
        padding: 14px 12px;
        font-size: 15px;
        font-weight: 700;
        white-space: nowrap;
    }

    .kasir-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
    }

    .dashboard-note {
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .kasir-stat-value {
            font-size: 27px;
        }
    }
</style>

@endsection
