@extends('layouts.app')

@section('title', 'Data Barang | Maison Glow')

@section('content')

<style>
    .barang-page .barang-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .barang-page .barang-card .card-header {
        background: #fff;
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .barang-page .barang-card .card-body {
        padding: 20px;
    }

    .barang-page .table {
        font-size: 14px;
        vertical-align: middle;
        color: #212529;
    }

    .barang-page .table thead th {
        background: #f8f9fa;
        font-weight: 600;
        white-space: nowrap;
        padding: 12px 10px;
    }

    .barang-page .table tbody td {
        padding: 12px 10px;
    }

    .barang-page .harga {
        font-weight: 600;
        white-space: nowrap;
    }

    .barang-page .aksi-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
    }

    .barang-page .aksi-wrapper .btn {
        min-width: 65px;
    }

    .barang-page .badge-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .barang-page .status-aktif {
        background: #d1e7dd;
        color: #146c43;
    }

    .barang-page .status-nonaktif {
        background: #e9ecef;
        color: #495057;
    }

    .barang-page .filter-status {
        min-width: 175px;
        border-radius: 6px;
    }
</style>

<div class="container-fluid barang-page">

    <!-- HEADER HALAMAN -->
    <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">

        <div>
            <h3 class="fw-bold mb-2">Data Barang</h3>
            <p class="text-muted mb-0">
                Pengelolaan produk Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.barang.create') }}"
           class="btn btn-primary">
            + Tambah Barang
        </a>

    </div>

    <!-- NOTIFIKASI -->
    @include('layouts.partials.alerts')

    <!-- TABEL BARANG -->
    <div class="card barang-card">

        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h5 class="fw-semibold mb-1">
                        Daftar Produk
                    </h5>
                </div>

                <!-- FILTER STATUS -->
                <form method="GET"
                      action="{{ route('admin.barang.index') }}"
                      class="d-flex align-items-center gap-2">

                    <label for="status"
                           class="form-label mb-0 text-nowrap">
                        Status:
                    </label>

                    <select name="status"
                            id="status"
                            class="form-select form-select-sm filter-status"
                            onchange="this.form.submit()">

                        <option value="semua"
                            {{ ($status ?? 'semua') === 'semua' ? 'selected' : '' }}>
                            Semua Barang
                        </option>

                        <option value="1"
                            {{ ($status ?? 'semua') === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ ($status ?? 'semua') === '0' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>

                </form>

            </div>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="text-center">Nomor Barang</th>
                            <th>Jenis Barang</th>
                            <th>Nama Barang</th>
                            <th>Nama Satuan</th>
                            <th>Harga Beli</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($barang as $item)

                            <tr>

                                <td class="text-center">
                                    {{ $item->{'Nomor Barang'} }}
                                </td>

                                <td>
                                    {{ $item->jenis_label }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->{'Nama Barang'} }}
                                </td>

                                <td>
                                    {{ $item->{'Nama Satuan'} ?? '-' }}
                                </td>

                                <td class="harga">
                                    @if ($item->{'Harga Beli'} !== null)

                                        Rp {{ number_format(
                                            $item->{'Harga Beli'},
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    @else

                                        <span class="text-muted fw-normal">
                                            Belum tersedia
                                        </span>

                                    @endif
                                </td>

                                <td class="text-center">

                                    @if ($item->status_label === 'Aktif')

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

                                        <a href="{{ route('admin.barang.edit', $item->{'Nomor Barang'}) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.barang.destroy', $item->{'Nomor Barang'}) }}"
                                              method="POST"
                                              class="m-0"
                                              onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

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
                                <td colspan="7"
                                    class="text-center text-muted py-4">
                                    Tidak ada data barang
                                    untuk filter yang dipilih.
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
