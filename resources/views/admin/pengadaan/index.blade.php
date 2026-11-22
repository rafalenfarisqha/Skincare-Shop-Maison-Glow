
@extends('layouts.admin')

@section('content')

<style>
    .pengadaan-page {
        padding: 10px 4px;
    }

    .pengadaan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .pengadaan-header h2 {
        font-weight: 700;
        color: #263238;
        margin-bottom: 5px;
    }

    .pengadaan-header p {
        color: #6c757d;
        margin: 0;
    }

    .pengadaan-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .pengadaan-card .card-header {
        background: #fff;
        padding: 18px 22px;
        border-bottom: 1px solid #e9ecef;
    }

    .pengadaan-card .card-header h5 {
        font-weight: 600;
        margin: 0;
    }

    .pengadaan-card .card-body {
        padding: 20px;
    }

    .table-pengadaan {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        vertical-align: middle;
    }

    .table-pengadaan thead th {
        background: #f4f6f8;
        color: ##263238;
        font-weight: 700;
        padding: 14px 12px;
        border: 1px solid #dee2e6;
        white-space: nowrap;
    }

    .table-pengadaan tbody td {
        padding: 14px 12px;
        border: 1px solid #e3e7eb;
        color: #343a40;
    }

    .table-pengadaan tbody tr:hover {
        background: #f8fafc;
    }

    .col-no {
        width: 45px;
        text-align: center;
    }

    .col-id {
        width: 90px;
        text-align: center;
    }

    .col-tanggal {
        min-width: 145px;
        white-space: nowrap;
    }

    .col-vendor {
        min-width: 180px;
    }

    .col-petugas {
        min-width: 115px;
        white-space: nowrap;
    }

    .col-nilai {
        min-width: 155px;
        white-space: nowrap;
    }

    .col-status {
        min-width: 95px;
        text-align: center;
    }

    .col-aksi {
        min-width: 145px;
        white-space: nowrap;
    }

    .nilai-item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 5px;
        font-size: 13px;
    }

    .nilai-item:last-child {
        margin-bottom: 0;
    }

    .nilai-item.total {
        border-top: 1px solid #dee2e6;
        padding-top: 7px;
        margin-top: 7px;
        font-weight: 700;
        color: #212529;
        font-size: 14px;
    }

    .badge-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-aktif {
        background: #d1e7dd;
        color: #146c43;
    }

    .status-nonaktif {
        background: #e9ecef;
        color: #495057;
    }

    .aksi-wrapper {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .aksi-wrapper .btn {
        font-size: 13px;
        padding: 6px 11px;
    }

    .btn-tambah {
        background: #0d6efd;
        color: white;
        border-radius: 7px;
        padding: 10px 18px;
        font-weight: 500;
        text-decoration: none;
    }

    .btn-tambah:hover {
        background: #0b5ed7;
        color: white;
    }

    .empty-data {
        padding: 35px !important;
        text-align: center;
        color: #6c757d !important;
    }

    @media (max-width: 768px) {
        .pengadaan-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="container-fluid pengadaan-page">

    {{-- Header --}}
    <div class="pengadaan-header">
        <div>
            <h2>Data Pengadaan</h2>
            <p>Pengelolaan transaksi pengadaan barang Maison Glow</p>
        </div>

        <a href="{{ route('admin.pengadaan.create') }}"
           class="btn-tambah">
            + Tambah Pengadaan
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel --}}
    <div class="card pengadaan-card">

        <div class="card-header">
            <h5>Daftar Pengadaan Barang</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table-pengadaan">

                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th class="col-id">ID Pengadaan</th>
                            <th class="col-tanggal">Tanggal</th>
                            <th class="col-vendor">Vendor</th>
                            <th class="col-petugas">Petugas</th>
                            <th class="col-nilai">Rincian Nilai</th>
                            <th class="col-status">Status</th>
                            <th class="col-aksi">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pengadaan as $item)

                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="text-center">
                                    #{{ $item->idpengadaan }}
                                </td>

                                <td class="col-tanggal">
                                    {{ \Carbon\Carbon::parse($item->timestamp)->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <strong>{{ $item->nama_vendor }}</strong>
                                </td>

                                <td>
                                    {{ $item->username }}
                                </td>

                                <td>
                                    <div class="nilai-item">
                                        <span class="text-muted">Subtotal</span>
                                        <span>
                                            {{ number_format($item->subtotal_nilai, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="nilai-item">
                                        <span class="text-muted">PPN</span>
                                        <span>
                                            {{ number_format($item->ppn, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="nilai-item total">
                                        <span>Total</span>
                                        <span>
                                            Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </td>

                                <td class="text-center">
                                    @if($item->status == '1')
                                        <span class="badge-status status-aktif">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge-status status-nonaktif">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="aksi-wrapper">

                                        <a href="{{ route('admin.pengadaan.edit', $item->idpengadaan) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.pengadaan.destroy', $item->idpengadaan) }}"
                                              method="POST"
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
                                <td colspan="8" class="empty-data">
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
