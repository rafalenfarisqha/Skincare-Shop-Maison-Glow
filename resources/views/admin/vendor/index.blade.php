@extends('layouts.app')

@section('title', 'Data Vendor | Maison Glow')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3 class="fw-bold mb-0">Data Vendor</h3>

    <a href="{{ route('admin.vendor.create') }}"
       class="btn btn-primary">
        + Tambah Vendor
    </a>

</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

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

<div class="card shadow-sm border-0">

    <div class="card-header bg-white py-3 px-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <h5 class="mb-0 fw-bold">
                Daftar Vendor
            </h5>

            <form action="{{ route('admin.vendor.index') }}"
                  method="GET"
                  class="d-flex align-items-center gap-2 mb-0">

                <label for="status" class="mb-0">
                    Status:
                </label>

                <select name="status"
                        id="status"
                        class="form-select form-select-sm"
                        style="width: 180px;"
                        onchange="this.form.submit()">

                    <option value="semua"
                        {{ $status === 'semua' ? 'selected' : '' }}>
                        Semua Vendor
                    </option>

                    <option value="1"
                        {{ $status === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ $status === '0' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>

            </form>

        </div>

    </div>

    <div class="card-body p-4">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="text-center">Nomor Vendor</th>
                        <th>Nama Vendor</th>
                        <th>Badan Hukum</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($vendor as $item)

                        <tr>

                            <td class="text-center">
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

                            <td class="text-center">

                                @if($item->{'Status Vendor'} == 'Aktif')

                                    <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2">
                                        Aktif
                                    </span>

                                @else

                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2">
                                        Tidak Aktif
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.vendor.edit', $item->{'Nomor Vendor'}) }}"
                                       class="btn btn-warning btn-sm"
                                       style="min-width: 65px;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.vendor.destroy', $item->{'Nomor Vendor'}) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus vendor ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                style="min-width: 65px;">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="text-center text-muted py-4">

                                @if($status === '1')
                                    Tidak ada vendor aktif.
                                @elseif($status === '0')
                                    Tidak ada vendor tidak aktif.
                                @else
                                    Belum ada data vendor.
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
