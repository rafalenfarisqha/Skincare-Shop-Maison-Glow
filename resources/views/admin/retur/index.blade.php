@extends('layouts.app')

@section('title', 'Data Retur Barang')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">Data Retur Barang</h3>
            <p class="text-muted mb-0">
                Kelola pengembalian barang kepada vendor Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.retur.create') }}"
           class="btn btn-primary px-4">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Retur
        </a>
    </div>

    {{-- DAFTAR RETUR --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Daftar Transaksi Retur
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle retur-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Retur</th>
                            <th>Tanggal Retur</th>
                            <th>ID Penerimaan</th>
                            <th>ID Pengadaan</th>
                            <th>Vendor</th>
                            <th>Petugas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($retur as $item)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td class="fw-semibold">
                                    #{{ $item->idretur }}
                                </td>

                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    #{{ $item->idpenerimaan }}
                                </td>

                                <td>
                                    #{{ $item->idpengadaan }}
                                </td>

                                <td>
                                    {{ $item->nama_vendor }}
                                </td>

                                <td>
                                    {{ $item->nama_petugas }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.retur.show', $item->idretur) }}"
                                       class="btn btn-primary btn-sm px-3">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-5">
                                    Belum ada transaksi retur barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <p class="small text-muted mt-3 mb-0">
                Halaman ini menampilkan riwayat pengembalian
                barang kepada vendor yang telah dicatat oleh Admin.
            </p>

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

    .retur-table {
        font-size: 14px;
    }

    .retur-table thead th {
        background-color: #f3f5f7;
        padding: 14px 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .retur-table tbody td {
        padding: 13px 12px;
    }
</style>

@endsection
