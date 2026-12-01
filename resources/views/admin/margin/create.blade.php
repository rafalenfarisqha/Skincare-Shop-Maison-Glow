@extends('layouts.app')

@section('title', 'Tambah Margin Penjualan | Maison Glow')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Tambah Margin Penjualan</h3>
        <p class="text-muted mb-0">
            Tambahkan persentase margin penjualan Maison Glow
        </p>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Form Tambah Margin</h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.margin.store') }}"
                  method="POST">

                @csrf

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
                           value="{{ old('persen') }}"
                           placeholder="Contoh: 12.5"
                           required>

                    @error('persen')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Status Margin
                    </label>

                    <input type="text"
                           class="form-control"
                           value="Aktif"
                           disabled>

                    <div class="form-text">
                        Margin baru otomatis berstatus Aktif.
                        Nonaktifkan margin sebelumnya sebelum menambahkan margin baru.
                    </div>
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
                                {{ old('iduser') == $item->{'Nomor User'} ? 'selected' : '' }}>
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
                        Simpan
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
