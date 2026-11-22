@extends('layouts.admin')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL DASHBOARD --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">Dashboard Admin</h3>
            <p class="text-muted mb-0">
                Ringkasan aktivitas dan operasional Maison Glow
            </p>
        </div>

        <span class="text-muted">
            {{ now()->translatedFormat('d F Y') }}
        </span>
    </div>

    {{-- KARTU RINGKASAN --}}
    @php
        $cards = [
            [
                'judul' => 'Total Barang',
                'nilai' => number_format($totalBarang, 0, ',', '.'),
                'warna' => '#0d6efd',
                'ikon' => '📦'
            ],
            [
                'judul' => 'Total Vendor',
                'nilai' => number_format($totalVendor, 0, ',', '.'),
                'warna' => '#198754',
                'ikon' => '🏢'
            ],
            [
                'judul' => 'Total Pengadaan',
                'nilai' => number_format($totalPengadaan, 0, ',', '.'),
                'warna' => '#6f42c1',
                'ikon' => '🛒'
            ],
            [
                'judul' => 'Total Penerimaan',
                'nilai' => number_format($totalPenerimaan, 0, ',', '.'),
                'warna' => '#0d6efd',
                'ikon' => '📥'
            ],
            [
                'judul' => 'Total Transaksi Penjualan',
                'nilai' => number_format($ringkasanPenjualan->total_transaksi, 0, ',', '.'),
                'warna' => '#198754',
                'ikon' => '🧾'
            ],
            [
                'judul' => 'Total Retur',
                'nilai' => number_format($totalRetur, 0, ',', '.'),
                'warna' => '#dc3545',
                'ikon' => '↩️'
            ]
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($cards as $card)
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100 dashboard-card">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-2">
                                    {{ $card['judul'] }}
                                </p>

                                <h3 class="fw-bold mb-0">
                                    {{ $card['nilai'] }}
                                </h3>
                            </div>

                            <div class="dashboard-icon"
                                 style="background: {{ $card['warna'] }}15;">
                                {{ $card['ikon'] }}
                            </div>
                        </div>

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

                    <p class="text-muted mb-2">
                        Total Nilai Penjualan
                    </p>

                    <h2 class="fw-bold text-primary mb-2">
                        Rp {{ number_format($ringkasanPenjualan->total_penjualan, 0, ',', '.') }}
                    </h2>

                    <p class="text-muted small mb-0">
                        Akumulasi nilai transaksi penjualan yang tercatat
                    </p>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm dashboard-card h-100">
                <div class="card-body p-4">

                    <p class="text-muted mb-2">
                        Barang dengan Stok Rendah
                    </p>

                    <h2 class="fw-bold text-danger mb-2">
                        {{ number_format($stokRendah, 0, ',', '.') }}
                        <span class="fs-6 text-muted fw-normal">
                            barang
                        </span>
                    </h2>

                    <p class="text-muted small mb-0">
                        Barang dengan saldo stok 5 unit atau kurang
                    </p>

                </div>
            </div>
        </div>

    </div>

    {{-- TABEL PENJUALAN TERBARU --}}
    <div class="card border-0 shadow-sm dashboard-card mb-4">

        <div class="card-header bg-white px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">
                Penjualan Terbaru
            </h5>

            <a href="{{ route('admin.penjualan.index') }}"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua
            </a>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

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

                                <td>
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    {{ $item->nama_petugas }}
                                </td>

                                <td class="fw-semibold">
                                    Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.penjualan.show', $item->idpenjualan) }}"
                                       class="btn btn-primary btn-sm">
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

    {{-- TABEL INFORMASI STOK --}}
    <div class="card border-0 shadow-sm dashboard-card mb-4">

        <div class="card-header bg-white px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">
                Informasi Stok Barang
            </h5>

            <a href="{{ route('admin.kartu-stok.index') }}"
               class="btn btn-outline-primary btn-sm">
                Lihat Kartu Stok
            </a>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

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
                                    {{ $item->stok }}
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

            <p class="small text-muted mt-3 mb-0">
                Menampilkan maksimal 5 barang dengan stok paling sedikit.
            </p>

        </div>
    </div>

</div>

<style>
    .dashboard-card {
        border-radius: 12px;
        overflow: hidden;
    }

    .dashboard-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .table {
        font-size: 14px;
    }

    .table thead th {
        background-color: #f3f5f7;
        padding: 14px 12px;
        white-space: nowrap;
        font-weight: 700;
    }

    .table tbody td {
        padding: 13px 12px;
    }

    .table .badge {
        padding: 7px 11px;
        font-size: 12px;
        font-weight: 500;
    }
</style>

@endsection
