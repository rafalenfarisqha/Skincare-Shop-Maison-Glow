@extends('layouts.app')

@section('title', 'Edit Margin Penjualan | Maison Glow')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Edit Margin Penjualan</h3>
        <p class="text-muted mb-0">
            Perbarui persentase dan status margin penjualan Maison Glow
        </p>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Form Edit Margin</h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.margin.update', $margin->{'Nomor Margin Penjualan'}) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="persen" class="form-label fw-semibold">
                        Persentase Margin (%)
                    </label>

                    <input type="number"
                           id="persen"
                           name="persen"
                           class="form-control @error('persen') is-invalid @enderror"
                           step="0.01"
                           min="0"
                           max="100"
                           value="{{ old('persen', $margin->{'Persentase Margin'}) }}"
                           required>

                    @error('persen')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">
                        Status Margin
                    </label>

                    <select id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required>

                        <option value="1"
                            {{ old('status', $margin->{'Status Margin'}) == 'Aktif' || old('status', $margin->{'Status Margin'}) == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('status', $margin->{'Status Margin'}) == 'Tidak Aktif' || old('status', $margin->{'Status Margin'}) == '0' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>

                    @error('status')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="iduser" class="form-label fw-semibold">
                        User Pengelola
                    </label>

                    <select id="iduser"
                            name="iduser"
                            class="form-select @error('iduser') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih User --</option>

                        @foreach ($user as $item)
                            <option value="{{ $item->{'Nomor User'} }}"
                                {{ old('iduser', $margin->{'Nomor User'}) == $item->{'Nomor User'} ? 'selected' : '' }}>
                                {{ $item->{'Username'} }}
                            </option>
                        @endforeach

                    </select>

                    @error('iduser')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.margin.index') }}"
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
