@extends('layouts.app')

@section('title', 'Kartu Stok')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Kartu Stok</h3>
        <p class="text-muted mb-0">
            Monitoring riwayat pergerakan stok barang Maison Glow
        </p>
    </div>

    {{-- FILTER KARTU STOK --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">Filter Kartu Stok</h5>
        </div>

        <div class="card-body p-4">

            <form method="GET"
                  action="{{ route('admin.kartu-stok.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label for="idbarang" class="form-label fw-semibold">
                            Nama Barang
                        </label>

                        <select name="idbarang"
                                id="idbarang"
                                class="form-select">

                            <option value="">Semua Barang</option>

                            @foreach ($barang as $item)
                                <option value="{{ $item->idbarang }}"
                                    {{ (string) $idbarang === (string) $item->idbarang ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="jenis" class="form-label fw-semibold">
                            Jenis Transaksi
                        </label>

                        <select name="jenis"
                                id="jenis"
                                class="form-select">

                            <option value="">Semua Jenis</option>

                            <option value="Masuk"
                                {{ $jenis === 'Masuk' ? 'selected' : '' }}>
                                Masuk
                            </option>

                            <option value="Keluar"
                                {{ $jenis === 'Keluar' ? 'selected' : '' }}>
                                Keluar
                            </option>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="sumber" class="form-label fw-semibold">
                            Sumber Transaksi
                        </label>

                        <select name="sumber"
                                id="sumber"
                                class="form-select">

                            <option value="">Semua Sumber</option>

                            <option value="Penerimaan"
                                {{ $sumber === 'Penerimaan' ? 'selected' : '' }}>
                                Penerimaan
                            </option>

                            <option value="Penjualan"
                                {{ $sumber === 'Penjualan' ? 'selected' : '' }}>
                                Penjualan
                            </option>

                            <option value="Retur ke Vendor"
                                {{ $sumber === 'Retur ke Vendor' ? 'selected' : '' }}>
                                Retur ke Vendor
                            </option>

                            <option value="Koreksi Penerimaan"
                                {{ $sumber === 'Koreksi Penerimaan' ? 'selected' : '' }}>
                                Koreksi Penerimaan
                            </option>

                        </select>
                    </div>

                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit"
                                    class="btn btn-primary flex-fill">
                                Filter
                            </button>

                            <a href="{{ route('admin.kartu-stok.index') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- RINGKASAN KARTU STOK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">
                        Jumlah Riwayat
                    </p>

                    <h3 class="fw-bold mb-0">
                        {{ number_format(count($kartuStok), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">
                        Total Stok Masuk
                    </p>

                    <h3 class="fw-bold text-success mb-0">
                        {{ number_format(collect($kartuStok)->sum('masuk'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">
                        Total Stok Keluar
                    </p>

                    <h3 class="fw-bold text-danger mb-0">
                        {{ number_format(collect($kartuStok)->sum('keluar'), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Riwayat Pergerakan Stok
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle stok-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Kartu Stok</th>
                            <th>Nama Barang</th>
                            <th>Jenis Transaksi</th>
                            <th>Sumber Transaksi</th>
                            <th>Stok Masuk</th>
                            <th>Stok Keluar</th>
                            <th>Stok Akhir</th>
                            <th>ID Transaksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($kartuStok as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    #{{ $item->idkartu_stok }}
                                </td>

                                <td>
                                    {{ $item->nama_barang }}
                                </td>

                                <td>
                                    @if ($item->jenis_transaksi === 'Masuk')
                                        <span class="badge bg-success">
                                            Masuk
                                        </span>
                                    @elseif ($item->jenis_transaksi === 'Keluar')
                                        <span class="badge bg-danger">
                                            Keluar
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $item->jenis_transaksi }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $item->sumber_transaksi }}
                                </td>

                                <td class="text-success fw-semibold">
                                    {{ number_format($item->masuk, 0, ',', '.') }}
                                </td>

                                <td class="text-danger fw-semibold">
                                    {{ number_format($item->keluar, 0, ',', '.') }}
                                </td>

                                <td class="fw-bold">
                                    {{ number_format($item->stok_akhir, 0, ',', '.') }}
                                </td>

                                <td>
                                    #{{ $item->idtransaksi }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9"
                                    class="text-center text-muted py-5">
                                    Tidak ada riwayat kartu stok
                                    yang sesuai dengan filter.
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

    .stok-table {
        font-size: 14px;
    }

    .stok-table thead th {
        background-color: #f3f5f7;
        padding: 14px 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .stok-table tbody td {
        padding: 13px 12px;
    }
</style>

@endsection
