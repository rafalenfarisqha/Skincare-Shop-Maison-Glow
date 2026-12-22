@extends('layouts.app')

@section('title', 'Detail Pengadaan | Maison Glow')

@section('content')

<style>
    .detail-pengadaan .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .detail-pengadaan .card-header {
        background: #fff;
        padding: 18px 20px;
        border-bottom: 1px solid #e9ecef;
    }

    .detail-pengadaan .card-body {
        padding: 20px;
    }

    .detail-pengadaan .info-box {
        background: #f8f9fa;
        border: 1px solid #edf0f2;
        border-radius: 8px;
        padding: 18px;
        height: 100%;
    }

    .detail-pengadaan .info-box .angka {
        font-size: 26px;
        font-weight: 700;
        margin-top: 6px;
    }

    .detail-pengadaan .table {
        font-size: 14px;
        vertical-align: middle;
    }

    .detail-pengadaan .table thead th {
        background: #f8f9fa;
        font-weight: 600;
        white-space: nowrap;
        padding: 12px;
    }

    .detail-pengadaan .table tbody td {
        padding: 12px;
    }

    .detail-pengadaan .progress {
        height: 9px;
        border-radius: 10px;
    }

    .detail-pengadaan .badge {
        padding: 7px 11px;
        font-size: 12px;
    }

    .detail-pengadaan .nilai-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 10px;
    }

    .detail-pengadaan .nilai-total {
        border-top: 1px solid #dee2e6;
        padding-top: 12px;
        font-weight: 700;
    }
</style>

<div class="container-fluid detail-pengadaan">

    <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">

        <div>
            <h3 class="fw-bold mb-2">
                Detail Pengadaan #{{ $pengadaan->idpengadaan }}
            </h3>

            <p class="text-muted mb-0">
                Informasi transaksi dan progres penerimaan barang
            </p>
        </div>

        <a href="{{ route('admin.pengadaan.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

    </div>

    <div class="card mb-4">

        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <h5 class="fw-semibold mb-0">
                    Informasi Pengadaan
                </h5>

                @if ($pengadaan->status_label === 'Aktif')
                    <span class="badge bg-success">
                        Aktif
                    </span>
                @else
                    <span class="badge bg-secondary">
                        Tidak Aktif
                    </span>
                @endif

            </div>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="mb-3">
                        <div class="text-muted small mb-1">
                            ID Pengadaan
                        </div>
                        <div class="fw-semibold">
                            #{{ $pengadaan->idpengadaan }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">
                            Tanggal Pengadaan
                        </div>
                        <div class="fw-semibold">
                            {{ \Carbon\Carbon::parse($pengadaan->timestamp)->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-muted small mb-1">
                            Vendor
                        </div>
                        <div class="fw-semibold">
                            {{ $pengadaan->nama_vendor }}
                        </div>
                    </div>

                    <div>
                        <div class="text-muted small mb-1">
                            Petugas
                        </div>
                        <div class="fw-semibold">
                            {{ $pengadaan->username }}
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-3">

                        <h6 class="fw-semibold mb-3">
                            Rincian Nilai Pengadaan
                        </h6>

                        <div class="nilai-row">
                            <span class="text-muted">Subtotal</span>
                            <span>
                                Rp {{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="nilai-row">
                            <span class="text-muted">PPN</span>
                            <span>
                                Rp {{ number_format($pengadaan->ppn, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="nilai-row nilai-total mb-0">
                            <span>Total</span>
                            <span>
                                Rp {{ number_format($pengadaan->total_nilai, 0, ',', '.') }}
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <div class="card mb-4">

        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <h5 class="fw-semibold mb-0">
                    Progres Penerimaan
                </h5>

                @if ($progres === 'Selesai')
                    <span class="badge bg-success">
                        Selesai
                    </span>
                @elseif ($progres === 'Diterima Sebagian')
                    <span class="badge bg-warning text-dark">
                        Diterima Sebagian
                    </span>
                @else
                    <span class="badge bg-secondary">
                        Belum Diterima
                    </span>
                @endif

            </div>
        </div>

        <div class="card-body">

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="info-box">
                        <div class="text-muted small">
                            Total Barang Dipesan
                        </div>

                        <div class="angka">
                            {{ number_format($totalPesan, 0, ',', '.') }}
                        </div>

                        <div class="text-muted small">
                            unit
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box">
                        <div class="text-muted small">
                            Total Barang Diterima
                        </div>

                        <div class="angka text-success">
                            {{ number_format($totalDiterima, 0, ',', '.') }}
                        </div>

                        <div class="text-muted small">
                            unit
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-box">
                        <div class="text-muted small">
                            Sisa Belum Diterima
                        </div>

                        <div class="angka text-warning">
                            {{ number_format($totalSisa, 0, ',', '.') }}
                        </div>

                        <div class="text-muted small">
                            unit
                        </div>
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">
                    Progres Keseluruhan
                </span>

                <span class="fw-semibold">
                    {{ number_format($persentase, 1, ',', '.') }}%
                </span>
            </div>

            <div class="progress">
                <div class="progress-bar bg-success"
                     role="progressbar"
                     style="width: {{ $persentase }}%"
                     aria-valuenow="{{ $persentase }}"
                     aria-valuemin="0"
                     aria-valuemax="100">
                </div>
            </div>

            <div class="text-muted small mt-2">
                {{ number_format($totalDiterima, 0, ',', '.') }}
                dari
                {{ number_format($totalPesan, 0, ',', '.') }}
                unit barang telah diterima.
            </div>

        </div>
    </div>

    <div class="card mb-4">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Rincian Barang Pengadaan
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th class="text-center">Dipesan</th>
                            <th class="text-center">Diterima</th>
                            <th class="text-center">Sisa</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($detail as $item)

                            <tr>

                                <td class="fw-semibold">
                                    {{ $item->nama_barang }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($item->jumlah_pesan, 0, ',', '.') }}
                                </td>

                                <td class="text-center text-success fw-semibold">
                                    {{ number_format($item->jumlah_sudah_terima, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    @if ($item->sisa_terima > 0)
                                        <span class="badge bg-warning text-dark">
                                            {{ number_format($item->sisa_terima, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            0
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td class="text-end fw-semibold">
                                    Rp {{ number_format($item->sub_total, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    Belum ada rincian barang pengadaan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

    <div class="card mb-4">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Riwayat Penerimaan Barang
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle mb-0">

                    <thead>
                        <tr>
                            <th>ID Penerimaan</th>
                            <th>Tanggal</th>
                            <th>Petugas</th>
                            <th>Barang Diterima</th>
                            <th class="text-center">Total Unit</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($riwayat as $item)

                            <tr>

                                <td class="fw-semibold">
                                    #{{ $item['idpenerimaan'] }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    {{ $item['petugas'] }}
                                </td>

                                <td>
                                    @foreach ($item['barang'] as $barang)
                                        <div class="mb-1">
                                            {{ $barang['nama'] }}
                                            <span class="text-muted">
                                                ({{ number_format($barang['jumlah'], 0, ',', '.') }} unit)
                                            </span>
                                        </div>
                                    @endforeach
                                </td>

                                <td class="text-center fw-semibold">
                                    {{ number_format($item['jumlah'], 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    Belum ada transaksi penerimaan untuk pengadaan ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
