@extends('layouts.admin')

@section('title', 'Data Margin Penjualan | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Margin Penjualan</h3>
            <p class="text-muted mb-0">
                Pengelolaan persentase margin penjualan Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.margin.create') }}"
           class="btn btn-primary">
            + Tambah Margin
        </a>
    </div>

    <!-- NOTIFIKASI -->
    <!-- Notifikasi jika berhasil menambahkannn margin baru -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Notifikasi jika gagal -->
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- DAFTAR MARGIN -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Daftar Margin Penjualan</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Nomor Margin</th>
                            <th>Persentase Margin</th>
                            <th>Status Margin</th>
                            <th>Nama User</th>
                            <th>Tanggal Dibuat</th>
                            <th>Tanggal Diperbarui</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($margin as $item)

                            <tr>
                                <td>{{ $item->{'Nomor Margin Penjualan'} }}</td>

                                <td>
                                    {{ number_format($item->{'Persentase Margin'}, 2, ',', '.') }}%
                                </td>

                                <td>
                                    @if ($item->{'Status Margin'} == 'Aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Aktif</span>
                                    @endif
                                </td>

                                <td>{{ $item->{'Nama User'} }}</td>

                                <td>{{ $item->{'Tanggal Dibuat'} }}</td>

                                <td>{{ $item->{'Tanggal Diperbarui'} }}</td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('admin.margin.edit', $item->{'Nomor Margin Penjualan'}) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.margin.destroy', $item->{'Nomor Margin Penjualan'}) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus margin ini?')">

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
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada data margin penjualan.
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
