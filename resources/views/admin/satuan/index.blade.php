@extends('layouts.admin')

@section('title', 'Data Satuan | Maison Glow')

@section('content')

<!-- HEADER HALAMAN -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Data Satuan</h3>

        <p class="text-muted mb-0">
            Pengelolaan satuan produk Maison Glow
        </p>
    </div>

    <div>
        <a href="{{ route('admin.satuan.create') }}" class="btn btn-primary">
            + Tambah Satuan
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

<!-- TABEL SATUAN -->
<div class="card shadow-sm border-0">

    <div class="card-header bg-white py-3">

        <h5 class="mb-0 fw-bold">
            Daftar Satuan
        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>Nomor Satuan</th>
                        <th>Nama Satuan</th>
                        <th>Status Satuan</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($satuan as $item)

                    <tr>

                        <td>
                            {{ $item->{'Nomor Satuan'} }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item->{'Nama Satuan'} }}
                        </td>

                        <td>

                            @if ($item->{'Status Satuan'} == 'Aktif')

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
                            <!-- Tombol Edit -->
                            <a href="{{ route('admin.satuan.edit', $item->{'Nomor Satuan'}) }}"
                            class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('admin.satuan.destroy', $item->{'Nomor Satuan'}) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus satuan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4" class="text-center text-muted">
                            Belum ada data satuan.
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
