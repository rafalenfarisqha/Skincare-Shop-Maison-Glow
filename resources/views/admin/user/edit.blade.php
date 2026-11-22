@extends('layouts.admin')

@section('title', 'Edit User | Maison Glow')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Edit User</h3>
        <p class="text-muted">
            Perbarui informasi pengguna Maison Glow
        </p>
    </div>

    <!-- FORM EDIT USER -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Form Edit User</h5>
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

            <form action="{{ route('admin.user.update', $user->iduser) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- USERNAME -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Username
                    </label>

                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Masukkan username"
                           value="{{ old('username', $user->username) }}"
                           maxlength="45"
                           required>
                </div>

                <!-- ROLE -->
                <div class="mb-3">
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
                                {{ old('idrole', $user->idrole) == $item->{'Nomor Role'} ? 'selected' : '' }}>

                                {{ $item->{'Nama Role'} }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- PASSWORD BARU -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Password Baru
                    </label>

                    <input type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password baru (opsional)"
                        minlength="8">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengubah password.
                        Minimal 8 karakter.
                    </small>
                </div>

                <!-- KONFIRMASI PASSWORD -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Konfirmasi Password Baru
                    </label>

                    <input type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Masukkan ulang password baru">
                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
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
