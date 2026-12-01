@extends('layouts.app')

@section('title', 'Dashboard Manajer | Maison Glow')

@section('content')

<style>
    /* HALAMAN DASHBOARD */
    .manager-dashboard {
        padding: 12px 0 30px;
    }

    .manager-heading h3 {
        font-size: 28px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 8px;
    }

    .manager-heading p {
        font-size: 16px;
        color: #6c757d;
        margin-bottom: 0;
    }

    .manager-date {
        font-size: 15px;
        color: #6c757d;
    }

    /* CARD */
    .manager-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        height: 100%;
        overflow: hidden;
    }

    /* STATISTIK */
    .manager-stat {
        padding: 24px;
        min-height: 145px;
    }

    .manager-stat-label {
        font-size: 16px;
        color: #6c757d;
        margin-bottom: 16px;
        font-weight: 400;
    }

    .manager-stat-value {
        font-size: 30px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 0;
        overflow-wrap: anywhere;
    }

    /* JUDUL BAGIAN */
    .manager-section-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .manager-section-header h5 {
        font-size: 20px;
        font-weight: 700;
        color: #212529;
        margin-bottom: 0;
    }

    .manager-section-header p {
        font-size: 15px;
        color: #6c757d;
        margin: 6px 0 0;
    }

    /* TABEL */
    .manager-table {
        font-size: 15px;
        margin-bottom: 0;
    }

    .manager-table thead th {
        background: #f3f5f7;
        color: #212529;
        font-size: 15px;
        font-weight: 700;
        padding: 14px 15px;
        white-space: nowrap;
        border-bottom: 1px solid #dee2e6;
    }

    .manager-table tbody td {
        padding: 14px 15px;
        color: #212529;
        vertical-align: middle;
    }

    .manager-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* STATUS STOK */
    .manager-stock-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 600;
    }

    .manager-stock-low {
        color: #842029;
        background: #f8d7da;
    }

    .manager-stock-safe {
        color: #0f5132;
        background: #d1e7dd;
    }

    /* GRAFIK */
    .manager-chart {
        padding: 24px;
    }

    .manager-chart-bars {
        min-height: 240px;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        gap: 12px;
        border-bottom: 1px solid #dee2e6;
        padding-top: 25px;
    }

    .manager-chart-item {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    .manager-chart-bar {
        background: #0d6efd;
        border-radius: 4px 4px 0 0;
        width: min(100%, 48px);
        min-height: 4px;
    }

    .manager-chart-label {
        font-size: 13px;
        color: #495057;
        white-space: nowrap;
    }

    .manager-chart-value {
        font-size: 13px;
        color: #212529;
        font-weight: 600;
        white-space: nowrap;
    }

    .manager-empty {
        text-align: center;
        color: #6c757d;
        font-size: 15px;
        padding: 35px 15px !important;
    }

    @media (max-width: 768px) {
        .manager-heading h3 {
            font-size: 25px;
        }

        .manager-stat {
            min-height: auto;
        }

        .manager-stat-value {
            font-size: 27px;
        }

        .manager-chart {
            padding: 15px;
        }

        .manager-chart-bars {
            gap: 6px;
        }

        .manager-chart-value,
        .manager-chart-label {
            font-size: 11px;
        }
    }
</style>

<div class="container-fluid manager-dashboard">

    {{-- JUDUL DASHBOARD --}}
    <div class="manager-heading d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3>Dashboard Manajer</h3>

            <p>
                Ringkasan kinerja bisnis Maison Glow
            </p>
        </div>

        <span class="manager-date">
            {{ now()->translatedFormat('d F Y') }}
        </span>

    </div>

    {{-- RINGKASAN STATISTIK --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL OMZET --}}
        <div class="col-md-6 col-xl-4">
            <div class="manager-card manager-stat">

                <p class="manager-stat-label">
                    Total Omzet Penjualan
                </p>

                <h3 class="manager-stat-value">
                    Rp {{ number_format($ringkasanPenjualan->total_omzet, 0, ',', '.') }}
                </h3>

            </div>
        </div>

        {{-- TOTAL TRANSAKSI --}}
        <div class="col-md-6 col-xl-4">
            <div class="manager-card manager-stat">

                <p class="manager-stat-label">
                    Transaksi Penjualan
                </p>

                <h3 class="manager-stat-value">
                    {{ number_format($ringkasanPenjualan->total_transaksi, 0, ',', '.') }}
                </h3>

            </div>
        </div>

        {{-- TOTAL PENGADAAN --}}
        <div class="col-md-6 col-xl-4">
            <div class="manager-card manager-stat">

                <p class="manager-stat-label">
                    Total Pengadaan
                </p>

                <h3 class="manager-stat-value">
                    {{ number_format($totalPengadaan, 0, ',', '.') }}
                </h3>

            </div>
        </div>

        {{-- TOTAL PENERIMAAN --}}
        <div class="col-md-6 col-xl-4">
            <div class="manager-card manager-stat">

                <p class="manager-stat-label">
                    Total Penerimaan
                </p>

                <h3 class="manager-stat-value">
                    {{ number_format($totalPenerimaan, 0, ',', '.') }}
                </h3>

            </div>
        </div>

        {{-- TOTAL RETUR --}}
        <div class="col-md-6 col-xl-4">
            <div class="manager-card manager-stat">

                <p class="manager-stat-label">
                    Total Retur Vendor
                </p>

                <h3 class="manager-stat-value">
                    {{ number_format($totalRetur, 0, ',', '.') }}
                </h3>

            </div>
        </div>

        {{-- STOK RENDAH --}}
        <div class="col-md-6 col-xl-4">
            <div class="manager-card manager-stat">

                <p class="manager-stat-label">
                    Stok Rendah
                </p>

                <h3 class="manager-stat-value text-danger">
                    {{ number_format($stokRendah, 0, ',', '.') }}
                </h3>

            </div>
        </div>

    </div>

    {{-- GRAFIK DAN PERSEDIAAN --}}
    <div class="row g-3 mb-4">

        {{-- TREN PENJUALAN --}}
        <div class="col-xl-7">
            <div class="manager-card">

                <div class="manager-section-header">
                    <div>
                        <h5>Tren Penjualan</h5>
                        <p>Penjualan selama 7 hari terakhir</p>
                    </div>
                </div>

                <div class="manager-chart">

                    @php
                        $maxPenjualan = max(
                            1,
                            count($penjualanHarian) > 0
                                ? max(array_map(
                                    fn($item) => (float) $item->total_penjualan,
                                    $penjualanHarian
                                ))
                                : 0
                        );
                    @endphp

                    @if (count($penjualanHarian) > 0)

                        <div class="manager-chart-bars">

                            @foreach ($penjualanHarian as $item)

                                @php
                                    $tinggiBar = (
                                        (float) $item->total_penjualan /
                                        $maxPenjualan
                                    ) * 170;
                                @endphp

                                <div class="manager-chart-item">

                                    <span class="manager-chart-value">
                                        {{ number_format($item->total_penjualan / 1000, 0, ',', '.') }}k
                                    </span>

                                    <div class="manager-chart-bar"
                                         style="height: {{ max(4, $tinggiBar) }}px">
                                    </div>

                                    <span class="manager-chart-label">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m') }}
                                    </span>

                                </div>

                            @endforeach

                        </div>

                        <p class="text-muted mt-3 mb-0"
                           style="font-size: 14px;">
                            Grafik menampilkan tanggal yang memiliki transaksi.
                        </p>

                    @else

                        <p class="manager-empty mb-0">
                            Belum ada transaksi penjualan dalam 7 hari terakhir.
                        </p>

                    @endif

                </div>

            </div>
        </div>

        {{-- STOK TERENDAH --}}
        <div class="col-xl-5">
            <div class="manager-card">

                <div class="manager-section-header">
                    <div>
                        <h5>Stok Barang Terendah</h5>
                        <p>5 barang dengan stok paling sedikit</p>
                    </div>
                </div>

                <div class="table-responsive">

                    <table class="table table-bordered manager-table">

                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th class="text-center">Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($stokBarang as $item)

                                <tr>
                                    <td class="fw-semibold">
                                        {{ $item->nama_barang }}
                                    </td>

                                    <td class="text-center">
                                        {{ number_format($item->stok, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if ($item->stok <= 5)

                                            <span class="manager-stock-badge manager-stock-low">
                                                Rendah
                                            </span>

                                        @else

                                            <span class="manager-stock-badge manager-stock-safe">
                                                Aman
                                            </span>

                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3"
                                        class="manager-empty">
                                        Belum ada data persediaan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>

    {{-- TRANSAKSI PENJUALAN TERBARU --}}
    <div class="manager-card mb-4">

        <div class="manager-section-header">
            <div>
                <h5>Transaksi Penjualan Terbaru</h5>
                <p>5 transaksi penjualan terakhir Maison Glow</p>
            </div>

            <a href="{{ route('manajer.laporan.index') }}"
               class="btn btn-primary btn-sm px-3">
                Lihat Laporan
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover manager-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Penjualan</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th class="text-end">Total Penjualan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($penjualanTerbaru as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                #{{ $item->idpenjualan }}
                            </td>

                            <td class="text-nowrap">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ $item->nama_petugas }}
                            </td>

                            <td class="fw-bold text-end text-nowrap">
                                Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="manager-empty">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
