@extends('layouts.app')

@section('title', 'Data Pengadaan | Maison Glow')

@section('content')

<style>
    .pengadaan-page .pengadaan-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .pengadaan-page .pengadaan-card .card-header {
        background: #ffffff;
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .pengadaan-page .pengadaan-card .card-body {
        padding: 20px;
    }

    .pengadaan-page .table {
        font-size: 14px;
        color: #212529;
        vertical-align: middle;
    }

    .pengadaan-page .table thead th {
        background: #f8f9fa;
        color: #212529;
        font-weight: 700;
        padding: 12px 10px;
        white-space: nowrap;
    }

    .pengadaan-page .table tbody td {
        padding: 12px 10px;
        color: #212529;
    }

    .pengadaan-page .nilai-item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 5px;
        font-size: 13px;
    }

    .pengadaan-page .nilai-item span {
        color: #212529;
    }

    .pengadaan-page .nilai-item.total {
        border-top: 1px solid #dee2e6;
        padding-top: 7px;
        margin-top: 7px;
        font-weight: 700;
    }

    .pengadaan-page .nilai-item.total span {
        font-weight: 700;
        color: #212529;
    }

    .pengadaan-page .rincian-nilai {
        min-width: 185px;
    }

    .pengadaan-page .aksi-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .pengadaan-page .aksi-wrapper .btn {
        font-size: 14px;
        padding: 6px 12px;
        font-weight: 400;
    }

    .pengadaan-page .table th:last-child,
    .pengadaan-page .table td:last-child {
        min-width: 150px;
    }

    .pengadaan-page .vendor-name {
        min-width: 160px;
    }

    .pengadaan-page .badge-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .pengadaan-page .status-aktif {
        background: #d1e7dd;
        color: #146c43;
    }

    .pengadaan-page .status-nonaktif {
        background: #e9ecef;
        color: #495057;
    }
</style>

<div class="container-fluid pengadaan-page">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">

        <div>
            <h3 class="fw-bold mb-2">Data Pengadaan</h3>
            <p class="text-muted mb-0">
                Pengelolaan transaksi pengadaan barang Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.pengadaan.create') }}"
           class="btn btn-primary">
            + Tambah Pengadaan
        </a>

    </div>

    {{-- TABEL PENGADAAN --}}
    <div class="card pengadaan-card">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Daftar Pengadaan Barang
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="text-center">ID Pengadaan</th>
                            <th>Tanggal</th>
                            <th>Vendor</th>
                            <th>Petugas</th>
                            <th>Rincian Nilai</th>
                            <th class="text-center">Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pengadaan as $item)

                            <tr>

                                {{-- ID PENGADAAN --}}
                                <td class="text-center">
                                    {{ $item->idpengadaan }}
                                </td>

                                {{-- TANGGAL --}}
                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->timestamp)->format('d/m/Y H:i') }}
                                </td>

                                {{-- VENDOR --}}
                                <td class="vendor-name">
                                    <strong>{{ $item->nama_vendor }}</strong>
                                </td>

                                {{-- PETUGAS --}}
                                <td>
                                    {{ $item->username }}
                                </td>

                                {{-- RINCIAN NILAI --}}
                                <td>
                                    <div class="rincian-nilai">

                                        <div class="nilai-item">
                                            <span>Subtotal</span>
                                            <span>
                                                Rp {{ number_format($item->subtotal_nilai, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <div class="nilai-item">
                                            <span>PPN</span>
                                            <span>
                                                Rp {{ number_format($item->ppn, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <div class="nilai-item total">
                                            <span>Total</span>
                                            <span>
                                                Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                            </span>
                                        </div>

                                    </div>
                                </td>

                                {{-- STATUS PENGADAAN --}}
                                <td class="text-center">
                                    @if ($item->status_label === 'Aktif')
                                        <span class="badge-status status-aktif">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge-status status-nonaktif">
                                            {{ $item->status_label }}
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td>

                                    <div class="aksi-wrapper">

                                        <a href="{{ route('admin.pengadaan.edit', $item->idpengadaan) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.pengadaan.destroy', $item->idpengadaan) }}"
                                              method="POST"
                                              class="m-0"
                                              onsubmit="return confirm('Yakin ingin menghapus pengadaan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data pengadaan.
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
