@extends('layouts.admin')

@section('title', 'Tambah User | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Tambah User</h3>
        <p class="text-muted">
            Tambahkan pengguna baru ke sistem Maison Glow
        </p>
    </div>

    <!-- FORM TAMBAH USER -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Form Tambah User</h5>
        </div>

        <div class="card-body">

            <!-- PESAN VALIDASI -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali input Anda:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.user.store') }}"
                  method="POST">

                @csrf

                <!-- USERNAME -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Username
                    </label>

                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Masukkan username"
                           value="{{ old('username') }}"
                           maxlength="45"
                           required>
                </div>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           minlength="8"
                           maxlength="100"
                           required>

                    <small class="text-muted">
                        Password minimal 8 karakter.
                    </small>
                </div>

                <!-- ROLE -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Role Pengguna
                    </label>

                    <select name="idrole"
                            class="form-select"
                            required>

                        <option value="">
                            -- Pilih Role --
                        </option>

                        @foreach ($role as $item)
                            <option
                                value="{{ $item->{'Nomor Role'} }}"
                                {{ old('idrole') == $item->{'Nomor Role'} ? 'selected' : '' }}>

                                {{ $item->{'Nama Role'} }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary">
                        Simpan User
                    </button>

                    <a href="{{ route('admin.user.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
