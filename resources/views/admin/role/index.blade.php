@extends('layouts.admin')

@section('title', 'Data Role | Maison Glow')

@section('content')

<!-- HEADER HALAMAN -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Data Role</h3>
        <p class="text-muted mb-0">
            Pengelolaan hak akses pengguna Maison Glow
        </p>
    </div>

    <div>
        <a href="{{ route('admin.role.create') }}"
           class="btn btn-primary">
            + Tambah Role
        </a>
    </div>

</div>

<!-- PESAN NOTIFIKASI -->
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- PESAN VALIDASI -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- TABEL ROLE -->
<div class="card shadow-sm border-0">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">
            Daftar Role Pengguna
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Nomor Role</th>
                        <th>Nama Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($role as $item)

                        <tr>

                            <td>
                                {{ $item->{'Nomor Role'} }}
                            </td>

                            <td class="fw-semibold">
                                {{ $item->{'Nama Role'} }}
                            </td>

                            <td>

                                <!-- TOMBOL EDIT -->
                                <a href="{{ route('admin.role.edit', $item->{'Nomor Role'}) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- TOMBOL HAPUS -->
                                <form action="{{ route('admin.role.destroy', $item->{'Nomor Role'}) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus role ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3"
                                class="text-center text-muted">
                                Belum ada data role.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
