@extends('layouts.admin')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">Data Retur Barang</h3>
            <p class="text-muted mb-0">
                Pengelolaan pengembalian barang kepada vendor Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.retur.create') }}"
           class="btn btn-primary px-4 py-2">
            + Tambah Retur
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup"></button>
        </div>
    @endif

    {{-- DAFTAR RETUR --}}
    <div class="card border-0 shadow-sm retur-card">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Daftar Transaksi Retur
            </h5>
        </div>

        <div class="card-body p-3 p-md-4">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle retur-table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>ID Retur</th>
                            <th>Tanggal</th>
                            <th>ID Penerimaan</th>
                            <th>Vendor</th>
                            <th>Petugas</th>
                            <th>ID Pengadaan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($retur as $item)
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        #{{ $item->idretur }}
                                    </span>
                                </td>

                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    #{{ $item->idpenerimaan }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->nama_vendor }}
                                </td>

                                <td>
                                    {{ $item->nama_petugas }}
                                </td>

                                <td>
                                    #{{ $item->idpengadaan }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    Belum ada transaksi retur barang.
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
    .retur-card {
        border-radius: 12px;
        overflow: hidden;
    }

    .retur-table {
        font-size: 14px;
    }

    .retur-table thead th {
        background: #f3f5f7;
        color: #212529;
        font-weight: 700;
        padding: 15px 12px;
        white-space: nowrap;
        vertical-align: middle;
    }

    .retur-table tbody td {
        padding: 15px 12px;
        vertical-align: middle;
    }
</style>

@endsection
