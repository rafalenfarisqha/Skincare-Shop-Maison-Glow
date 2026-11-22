@extends('layouts.admin')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Kartu Stok Barang</h3>
        <p class="text-muted mb-0">
            Riwayat pergerakan stok masuk dan keluar Maison Glow
        </p>
    </div>

    {{-- FILTER DATA --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">Filter Kartu Stok</h5>
        </div>

        <div class="card-body p-4">

            <form method="GET"
                  action="{{ route('admin.kartu-stok.index') }}">

                <div class="row g-3 align-items-end">

                    {{-- FILTER BARANG --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Nama Barang
                        </label>

                        <select name="idbarang" class="form-select">
                            <option value="">Semua Barang</option>

                            @foreach ($barang as $item)
                                <option value="{{ $item->idbarang }}"
                                    @selected((string) $idbarang === (string) $item->idbarang)>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- FILTER JENIS --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Jenis Transaksi
                        </label>

                        <select name="jenis" class="form-select">
                            <option value="">Semua Jenis</option>

                            <option value="Masuk"
                                @selected($jenis === 'Masuk')>
                                Masuk
                            </option>

                            <option value="Keluar"
                                @selected($jenis === 'Keluar')>
                                Keluar
                            </option>
                        </select>
                    </div>

                    {{-- FILTER SUMBER --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Sumber Transaksi
                        </label>

                        <select name="sumber" class="form-select">
                            <option value="">Semua Sumber</option>

                            <option value="Penerimaan"
                                @selected($sumber === 'Penerimaan')>
                                Penerimaan
                            </option>

                            <option value="Penjualan"
                                @selected($sumber === 'Penjualan')>
                                Penjualan
                            </option>

                            <option value="Retur ke Vendor"
                                @selected($sumber === 'Retur ke Vendor')>
                                Retur ke Vendor
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <a href="{{ route('admin.kartu-stok.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- TABEL KARTU STOK --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Riwayat Pergerakan Stok
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle kartu-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jenis Transaksi</th>
                            <th>Sumber Transaksi</th>
                            <th>Keterangan</th>
                            <th class="text-center">Masuk</th>
                            <th class="text-center">Keluar</th>
                            <th class="text-center">Stok Akhir</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kartuStok as $item)
                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y H:i') }}
                                </td>

                                <td class="fw-semibold">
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

                                <td class="text-nowrap">
                                    {{ $item->keterangan }}
                                </td>

                                <td class="text-center text-success fw-semibold">
                                    {{ $item->masuk > 0 ? '+' . $item->masuk : '0' }}
                                </td>

                                <td class="text-center text-danger fw-semibold">
                                    {{ $item->keluar > 0 ? '-' . $item->keluar : '0' }}
                                </td>

                                <td class="text-center fw-bold">
                                    {{ $item->stok_akhir }}
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9"
                                    class="text-center text-muted py-5">
                                    Belum ada data pergerakan stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3 text-muted small">
                Menampilkan {{ count($kartuStok) }} riwayat transaksi.
                Seluruh pencatatan stok dilakukan otomatis melalui Trigger database.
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

    .kartu-table {
        font-size: 14px;
    }

    .kartu-table thead th {
        background-color: #f3f5f7;
        font-weight: 700;
        white-space: nowrap;
        padding: 14px 12px;
        vertical-align: middle;
    }

    .kartu-table tbody td {
        padding: 13px 12px;
        vertical-align: middle;
    }

    .kartu-table .badge {
        font-size: 12px;
        font-weight: 500;
        padding: 7px 12px;
    }
</style>

@endsection
