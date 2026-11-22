@extends('layouts.admin')

@section('title', 'Data Barang | Maison Glow')

@section('content')

<!-- HEADER HALAMAN -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Data Barang</h3>
        <p class="text-muted mb-0">
            Pengelolaan produk Maison Glow
        </p>
    </div>

    <div>
        <a href="{{ route('admin.barang.create') }}"
            class="btn btn-primary">
            + Tambah Barang
        </a>
    </div>

</div>

<!-- NOTIFIKASI BERHASIL -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show"
         role="alert">

        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>

    </div>
@endif

<!-- TABEL BARANG -->
<div class="card shadow-sm border-0">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">
            Daftar Produk
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Nomor Barang</th>
                        <th>Jenis Barang</th>
                        <th>Nama Barang</th>
                        <th>Nama Satuan</th>
                        <th>Harga Barang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($barang as $item)

                    <tr>

                        <td>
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

                        <td>
                            Rp {{ number_format(
                                $item->{'Harga Barang'},
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        <td>
                            @if ($item->status_label == 'Aktif')

                                <span class="badge bg-success">
                                    Aktif
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Tidak Aktif
                                </span>

                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('admin.barang.edit', $item->{'Nomor Barang'}) }}"
                                class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.barang.destroy', $item->{'Nomor Barang'}) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada data barang.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
