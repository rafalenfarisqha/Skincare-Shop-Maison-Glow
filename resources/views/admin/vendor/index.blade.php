@extends('layouts.admin')

@section('title', 'Data Vendor | Maison Glow')

@section('content')

<!-- HEADER HALAMAN -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Data Vendor</h3>
        <p class="text-muted mb-0">
            Pengelolaan data pemasok Maison Glow
        </p>
    </div>

    <div>
        <a href="{{ route('admin.vendor.create') }}"
           class="btn btn-primary">
            + Tambah Vendor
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

<!-- PESAN VALIDASI -->
@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali input Anda:</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- TABEL VENDOR -->
<div class="card shadow-sm border-0">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">
            Daftar Vendor
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Nomor Vendor</th>
                        <th>Nama Vendor</th>
                        <th>Badan Hukum</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($vendor as $item)

                    <tr>

                        <td>
                            {{ $item->{'Nomor Vendor'} }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item->{'Nama Vendor'} }}
                        </td>

                        <td>
                            @if($item->{'Badan Hukum'} == 'P')
                                PT
                            @elseif($item->{'Badan Hukum'} == 'C')
                                CV
                            @else
                                {{ $item->{'Badan Hukum'} }}
                            @endif
                        </td>

                        <td>
                            @if($item->{'Status Vendor'} == 'Aktif')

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

                                <!-- Tombol Edit -->
                                <a href="{{ route('admin.vendor.edit', $item->{'Nomor Vendor'}) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('admin.vendor.destroy', $item->{'Nomor Vendor'}) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus vendor ini?')">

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
                        <td colspan="5"
                            class="text-center text-muted">
                            Belum ada data vendor.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection
