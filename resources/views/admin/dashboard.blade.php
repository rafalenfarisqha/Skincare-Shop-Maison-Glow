@extends('layouts.app')

@section('title', 'Dashboard Admin | Maison Glow')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL DASHBOARD --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">Dashboard Admin</h3>
            <p class="text-muted mb-0 dashboard-description">
                Ringkasan aktivitas dan operasional Maison Glow
            </p>
        </div>

        <span class="text-muted dashboard-date">
            {{ now()->translatedFormat('d F Y') }}
        </span>
    </div>

    {{-- RINGKASAN DASHBOARD --}}
    @php
        $cards = [
            [
                'judul' => 'Total Barang',
                'nilai' => number_format($totalBarang, 0, ',', '.')
            ],
            [
                'judul' => 'Total Vendor',
                'nilai' => number_format($totalVendor, 0, ',', '.')
            ],
            [
                'judul' => 'Total Pengadaan',
                'nilai' => number_format($totalPengadaan, 0, ',', '.')
            ],
            [
                'judul' => 'Total Penerimaan',
                'nilai' => number_format($totalPenerimaan, 0, ',', '.')
            ],
            [
                'judul' => 'Transaksi Penjualan',
                'nilai' => number_format($ringkasanPenjualan->total_transaksi, 0, ',', '.')
            ],
            [
                'judul' => 'Total Retur',
                'nilai' => number_format($totalRetur, 0, ',', '.')
            ]
        ];
    @endphp

    <div class="row g-3 mb-4">

        @foreach ($cards as $card)
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100 dashboard-card">

                    <div class="card-body p-4">

                        <p class="text-muted dashboard-stat-label">
                            {{ $card['judul'] }}
                        </p>

                        <h3 class="fw-bold dashboard-stat-value mb-0">
                            {{ $card['nilai'] }}
                        </h3>

                    </div>

                </div>
            </div>
        @endforeach

    </div>

    {{-- RINGKASAN PENJUALAN DAN STOK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm dashboard-card h-100">

                <div class="card-body p-4">

                    <p class="text-muted dashboard-stat-label">
                        Total Nilai Penjualan
                    </p>

                    <h3 class="fw-bold dashboard-stat-value text-primary mb-0">
                        Rp {{ number_format($ringkasanPenjualan->total_penjualan, 0, ',', '.') }}
                    </h3>

                </div>

            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm dashboard-card h-100">

                <div class="card-body p-4">

                    <p class="text-muted dashboard-stat-label">
                        Barang dengan Stok Rendah
                    </p>

                    <h3 class="fw-bold dashboard-stat-value text-danger mb-0">
                        {{ number_format($stokRendah, 0, ',', '.') }}
                        <span class="dashboard-unit">barang</span>
                    </h3>

                </div>

            </div>
        </div>

    </div>

    {{-- PENJUALAN TERBARU --}}
    <div class="card border-0 shadow-sm dashboard-card mb-4">

        <div class="card-header bg-white px-4 py-3
                    d-flex justify-content-between align-items-center flex-wrap gap-2">

            <h5 class="fw-bold mb-0 dashboard-section-title">
                Penjualan Terbaru
            </h5>

            <a href="{{ route('admin.penjualan.index') }}"
               class="btn btn-outline-primary btn-sm px-3">
                Lihat Semua
            </a>

        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle dashboard-table">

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
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    Belum ada transaksi penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>
    </div>

    {{-- INFORMASI STOK BARANG --}}
    <div class="card border-0 shadow-sm dashboard-card mb-4">

        <div class="card-header bg-white px-4 py-3
                    d-flex justify-content-between align-items-center flex-wrap gap-2">

            <h5 class="fw-bold mb-0 dashboard-section-title">
                Informasi Stok Barang
            </h5>

            <a href="{{ route('admin.kartu-stok.index') }}"
               class="btn btn-outline-primary btn-sm px-3">
                Lihat Kartu Stok
            </a>

        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle dashboard-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th class="text-center">Stok Tersedia</th>
                            <th class="text-center">Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($stokBarang as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $item->nama_barang }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($item->stok, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    @if ($item->stok <= 0)
                                        <span class="badge bg-danger">
                                            Habis
                                        </span>
                                    @elseif ($item->stok <= 5)
                                        <span class="badge bg-warning text-dark">
                                            Stok Rendah
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Tersedia
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="text-center text-muted py-4">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <p class="text-muted mt-3 mb-0 dashboard-note">
                Menampilkan maksimal 5 barang dengan stok paling sedikit.
            </p>

        </div>
    </div>

</div>

<style>
    .dashboard-card {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e9ecef !important;
    }

    .dashboard-card .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .dashboard-description,
    .dashboard-date {
        font-size: 16px;
    }

    .dashboard-stat-label {
        font-size: 16px;
        margin-bottom: 16px;
    }

    .dashboard-stat-value {
        font-size: 30px;
        color: #212529;
        overflow-wrap: anywhere;
    }

    .dashboard-unit {
        font-size: 16px;
        font-weight: 400;
        color: #6c757d;
    }

    .dashboard-section-title {
        font-size: 20px;
    }

    .dashboard-table {
        font-size: 15px;
    }

    .dashboard-table thead th {
        background-color: #f3f5f7;
        padding: 14px 12px;
        font-size: 15px;
        font-weight: 700;
        white-space: nowrap;
    }

    .dashboard-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
    }

    .dashboard-table .badge {
        font-size: 13px;
        padding: 6px 10px;
        font-weight: 600;
    }

    .dashboard-note {
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .dashboard-stat-value {
            font-size: 27px;
        }
    }
</style>

@endsection
