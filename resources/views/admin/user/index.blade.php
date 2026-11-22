@extends('layouts.admin')

@section('title', 'Data User | Maison Glow')

@section('content')

<!-- HEADER HALAMAN -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Data User</h3>
        <p class="text-muted mb-0">
            Pengelolaan pengguna sistem Maison Glow
        </p>
    </div>

    <div>
        <a href="{{ route('admin.user.create') }}"
           class="btn btn-primary">
            + Tambah User
        </a>
    </div>

</div>

<!-- NOTIFIKASI -->
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

<!-- TABEL USER -->
<div class="card shadow-sm border-0">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">
            Daftar Pengguna
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Nomor User</th>
                        <th>Username</th>
                        <th>Nama Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($user as $item)

                        <tr>

                            <td>
                                {{ $item->{'Nomor User'} }}
                            </td>

                            <td class="fw-semibold">
                                {{ $item->Username }}
                            </td>

                            <td>
                                {{ $item->{'Nama Role'} }}
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <!-- EDIT -->
                                    <a href="{{ route('admin.user.edit', $item->{'Nomor User'}) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <!-- HAPUS -->
                                    <form action="{{ route('admin.user.destroy', $item->{'Nomor User'}) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus user ini?')">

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
                            <td colspan="4"
                                class="text-center text-muted">
                                Belum ada data user.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection
