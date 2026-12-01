@extends('layouts.app')

@section('title', 'Edit User | Maison Glow')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Edit User</h3>
        <p class="text-muted mb-0">
            Perbarui informasi pengguna Maison Glow
        </p>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Form Edit User</h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.user.update', $user->{'Nomor User'}) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">
                        Username
                    </label>

                    <input type="text"
                           id="username"
                           name="username"
                           class="form-control @error('username') is-invalid @enderror"
                           placeholder="Masukkan username"
                           value="{{ old('username', $user->{'Username'}) }}"
                           maxlength="45"
                           required>

                    @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="idrole" class="form-label fw-semibold">
                        Role Pengguna
                    </label>

                    <select id="idrole"
                            name="idrole"
                            class="form-select @error('idrole') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Role --</option>

                        @foreach ($role as $item)
                            <option
                                value="{{ $item->{'Nomor Role'} }}"
                                {{ old('idrole', $user->{'Nomor Role'}) == $item->{'Nomor Role'} ? 'selected' : '' }}>

                                {{ $item->{'Nama Role'} }}

                            </option>
                        @endforeach

                    </select>

                    @error('idrole')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">
                        Password Baru
                        <span class="text-muted fw-normal">(opsional)</span>
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password baru"
                           minlength="8"
                           maxlength="100"
                           autocomplete="new-password">

                    <div class="form-text">
                        Kosongkan jika tidak ingin mengubah password.
                        Minimal 8 karakter.
                    </div>

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">
                        Konfirmasi Password Baru
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Masukkan ulang password baru"
                           minlength="8"
                           maxlength="100"
                           autocomplete="new-password">
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.user.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
