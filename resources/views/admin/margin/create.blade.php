@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Tambah Margin Penjualan</h2>
        <p class="text-muted">
            Form penambahan persentase margin penjualan Maison Glow
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            Form Tambah Margin
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.margin.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Persentase Margin (%)
                    </label>

                    <input type="number"
                           name="persen"
                           class="form-control"
                           step="0.01"
                           min="0"
                           value="{{ old('persen') }}"
                           placeholder="Contoh: 12.5"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Status Margin
                    </label>

                    <select name="status" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="1"
                            {{ old('status') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0"
                            {{ old('status') == '0' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        User Pengelola
                    </label>

                    <select name="iduser" class="form-select" required>
                        <option value="">-- Pilih User --</option>

                        @foreach ($user as $item)
                            <option value="{{ $item->iduser }}"
                                {{ old('iduser') == $item->iduser ? 'selected' : '' }}>
                                {{ $item->username }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('admin.margin.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
