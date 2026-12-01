@extends('layouts.app')

@section('title', 'Laporan Bisnis')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Laporan Bisnis</h3>
        <p class="text-muted mb-0">
            Monitoring kinerja penjualan, pengadaan,
            retur, dan persediaan Maison Glow
        </p>
    </div>

    {{-- FILTER PERIODE --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">Filter Periode Laporan</h5>
        </div>

        <div class="card-body p-4">

            <form method="GET"
                  action="{{ (int) session('idrole') === 5
                      ? route('manajer.laporan.index')
                      : route('admin.laporan.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label for="tanggal_awal"
                               class="form-label fw-semibold">
                            Tanggal Awal
                        </label>

                        <input type="date"
                               name="tanggal_awal"
                               id="tanggal_awal"
                               class="form-control @error('tanggal_awal') is-invalid @enderror"
                               value="{{ old('tanggal_awal', $tanggalAwal) }}"
                               required>

                        @error('tanggal_awal')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="tanggal_akhir"
                               class="form-label fw-semibold">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="tanggal_akhir"
                               id="tanggal_akhir"
                               class="form-control @error('tanggal_akhir') is-invalid @enderror"
                               value="{{ old('tanggal_akhir', $tanggalAkhir) }}"
                               required>

                        @error('tanggal_akhir')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-2">
                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary flex-fill">
                                Filter
                            </button>

                            <a href="{{ (int) session('idrole') === 5
                                ? route('manajer.laporan.index')
                                : route('admin.laporan.index') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>

                        </div>
                    </div>

                </div>

            </form>

            <p class="text-muted small mt-3 mb-0">
                Periode:
                {{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }}
                sampai
                {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}
            </p>

        </div>
    </div>

    {{-- RINGKASAN PENJUALAN --}}
    <div class="mb-3">
        <h5 class="fw-bold">Ringkasan Penjualan</h5>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">
                        Jumlah Transaksi
                    </p>

                    <h3 class="fw-bold mb-0">
                        {{ number_format($ringkasanPenjualan->total_transaksi, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Subtotal Penjualan</p>

                    <h4 class="fw-bold mb-0">
                        Rp {{ number_format($ringkasanPenjualan->subtotal, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Total PPN</p>

                    <h4 class="fw-bold mb-0">
                        Rp {{ number_format($ringkasanPenjualan->total_ppn, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Total Omzet</p>

                    <h4 class="fw-bold text-primary mb-0">
                        Rp {{ number_format($ringkasanPenjualan->total_omzet, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    {{-- GRAFIK PENJUALAN HARIAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Grafik Penjualan Harian
            </h5>
        </div>

        <div class="card-body p-4">

            @if (count($penjualanHarian) > 0)

                <div style="height: 320px;">
                    <canvas id="grafikPenjualan"></canvas>
                </div>

            @else

                <div class="text-center text-muted py-5">
                    Belum ada data penjualan pada periode ini.
                </div>

            @endif

        </div>
    </div>

    {{-- PRODUK TERLARIS --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                5 Produk Terlaris
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle laporan-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Total Terjual</th>
                            <th>Nilai Penjualan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($produkTerlaris as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $item->nama_barang }}
                                </td>

                                <td>
                                    {{ number_format($item->total_terjual, 0, ',', '.') }}
                                </td>

                                <td class="fw-semibold text-nowrap">
                                    Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="text-center text-muted py-4">
                                    Belum ada produk terjual pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>
    </div>

    {{-- DAFTAR PENJUALAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Laporan Transaksi Penjualan
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle laporan-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Penjualan</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Subtotal</th>
                            <th>PPN</th>
                            <th>Total Penjualan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporanPenjualan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    #{{ $item->idpenjualan }}
                                </td>

                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td>{{ $item->nama_petugas }}</td>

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

    {{-- RINGKASAN OPERASIONAL --}}
    <div class="mb-3">
        <h5 class="fw-bold">Ringkasan Operasional</h5>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Jumlah Pengadaan</p>

                    <h3 class="fw-bold mb-0">
                        {{ number_format($ringkasanPengadaan->total_pengadaan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Nilai Pengadaan</p>

                    <h4 class="fw-bold mb-0">
                        Rp {{ number_format($ringkasanPengadaan->nilai_pengadaan, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Jumlah Penerimaan</p>

                    <h3 class="fw-bold mb-0">
                        {{ number_format($totalPenerimaan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">Jumlah Retur</p>

                    <h3 class="fw-bold mb-0">
                        {{ number_format($totalRetur, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- LAPORAN PENGADAAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Laporan Pengadaan Barang
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle laporan-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Pengadaan</th>
                            <th>Tanggal</th>
                            <th>Vendor</th>
                            <th>Petugas</th>
                            <th>Subtotal</th>
                            <th>PPN</th>
                            <th>Total Pengadaan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporanPengadaan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    #{{ $item->idpengadaan }}
                                </td>

                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->timestamp)->format('d/m/Y H:i') }}
                                </td>

                                <td>{{ $item->nama_vendor }}</td>
                                <td>{{ $item->username }}</td>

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
                                <td colspan="8"
                                    class="text-center text-muted py-4">
                                    Belum ada transaksi pengadaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>
    </div>

    {{-- LAPORAN RETUR --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Laporan Retur ke Vendor
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle laporan-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Retur</th>
                            <th>Tanggal</th>
                            <th>ID Penerimaan</th>
                            <th>ID Pengadaan</th>
                            <th>Vendor</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporanRetur as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    #{{ $item->idretur }}
                                </td>

                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td>#{{ $item->idpenerimaan }}</td>
                                <td>#{{ $item->idpengadaan }}</td>
                                <td>{{ $item->nama_vendor }}</td>
                                <td>{{ $item->nama_petugas }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-4">
                                    Belum ada transaksi retur.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>
    </div>

    {{-- PERSEDIAAN --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">
            Persediaan Barang Saat Ini
        </h5>

        <span class="badge bg-warning text-dark">
            {{ number_format($stokRendah, 0, ',', '.') }} Barang Stok Rendah
        </span>
    </div>

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Daftar Stok Barang Aktif
            </h5>
        </div>

        <div class="card-body p-4">

            <p class="text-muted small mb-3">
                Data persediaan menunjukkan stok terkini,
                bukan stok historis pada periode laporan.
            </p>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle laporan-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Barang</th>
                            <th>Nama Barang</th>
                            <th>Stok Tersedia</th>
                            <th>Status Stok</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($stokBarang as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    #{{ $item->idbarang }}
                                </td>

                                <td>{{ $item->nama_barang }}</td>

                                <td class="fw-semibold">
                                    {{ number_format($item->stok, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($item->stok <= 5)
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
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    Belum ada data persediaan barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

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

    .laporan-table {
        font-size: 14px;
    }

    .laporan-table thead th {
        background-color: #f3f5f7;
        padding: 14px 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .laporan-table tbody td {
        padding: 13px 12px;
    }

    .laporan-table td,
    .laporan-table th {
        vertical-align: middle;
    }
</style>

@if (count($penjualanHarian) > 0)

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        return;
    }

    const dataHarian = @json($penjualanHarian);

    const labels = dataHarian.map(item => {
        const bagian = item.tanggal.split('-');
        return bagian[2] + '/' + bagian[1] + '/' + bagian[0];
    });

    const nilai = dataHarian.map(item =>
        Number(item.total_penjualan)
    );

    const canvas = document.getElementById('grafikPenjualan');

    if (!canvas) return;

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Penjualan (Rp)',
                data: nilai,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' +
                                Number(context.parsed.y)
                                    .toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' +
                                Number(value).toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

});
</script>

@endif

@endsection
