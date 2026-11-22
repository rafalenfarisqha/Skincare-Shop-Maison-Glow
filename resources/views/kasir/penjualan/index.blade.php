@extends('layouts.kasir')

@section('title', 'Riwayat Penjualan | Maison Glow')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">Riwayat Penjualan Saya</h3>
            <p class="text-muted mb-0">
                Daftar transaksi penjualan yang telah Anda catat di Maison Glow
            </p>
        </div>

        <a href="{{ route('kasir.penjualan.create') }}"
           class="btn btn-primary px-4 py-2">
            + Tambah Penjualan
        </a>
    </div>

    {{-- PESAN BERHASIL --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup">
            </button>
        </div>
    @endif

    {{-- DAFTAR TRANSAKSI --}}
    <div class="card border-0 shadow-sm penjualan-card">

        <div class="card-header bg-white py-3 px-4">
            <h5 class="fw-bold mb-0">
                Daftar Transaksi Penjualan
            </h5>
        </div>

        <div class="card-body p-3 p-md-4">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 penjualan-table">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">ID Penjualan</th>
                            <th>Tanggal</th>
                            <th>Petugas</th>
                            <th class="text-center">Margin</th>
                            <th>Rincian Nilai</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($penjualan as $item)
                            <tr>

                                {{-- NOMOR --}}
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- ID PENJUALAN --}}
                                <td class="text-center">
                                    <span class="fw-semibold">
                                        #{{ $item->idpenjualan }}
                                    </span>
                                </td>

                                {{-- TANGGAL --}}
                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                </td>

                                {{-- PETUGAS KASIR --}}
                                <td class="fw-semibold">
                                    {{ $item->nama_petugas }}
                                </td>

                                {{-- MARGIN --}}
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-3 py-2">
                                        {{ number_format($item->persen_margin, 2, ',', '.') }}%
                                    </span>
                                </td>

                                {{-- RINCIAN NILAI --}}
                                <td>
                                    <div class="rincian-nilai">

                                        {{-- SUBTOTAL --}}
                                        <div class="d-flex justify-content-between gap-3 mb-2">
                                            <span class="text-muted">
                                                Subtotal
                                            </span>
                                            <span>
                                                Rp {{ number_format($item->subtotal_nilai, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        {{-- PPN --}}
                                        <div class="d-flex justify-content-between gap-3 mb-2">
                                            <span class="text-muted">
                                                PPN
                                            </span>
                                            <span>
                                                Rp {{ number_format($item->ppn, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <hr class="my-2">

                                        {{-- TOTAL --}}
                                        <div class="d-flex justify-content-between gap-3 fw-bold">
                                            <span>Total</span>
                                            <span class="text-primary">
                                                Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                            </span>
                                        </div>

                                    </div>
                                </td>

                                {{-- TOMBOL DETAIL --}}
                                <td class="text-center">
                                    <a href="{{ route('kasir.penjualan.show', $item->idpenjualan) }}"
                                       class="btn btn-primary btn-sm px-3">
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">

                                        <p class="fw-semibold mb-1">
                                            Belum ada transaksi penjualan
                                        </p>

                                        <p class="mb-0">
                                            Klik Tambah Penjualan untuk
                                            membuat transaksi pertama.
                                        </p>

                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- INFORMASI JUMLAH TRANSAKSI --}}
            <div class="mt-3 text-muted small">
                Menampilkan {{ count($penjualan) }} transaksi penjualan.
            </div>

        </div>
    </div>

</div>

<style>
    .penjualan-card {
        border-radius: 12px;
        overflow: hidden;
    }

    .penjualan-table {
        font-size: 14px;
    }

    .penjualan-table thead th {
        background-color: #f3f5f7;
        color: #212529;
        font-weight: 700;
        padding: 15px 12px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .penjualan-table tbody td {
        padding: 16px 12px;
        vertical-align: middle;
    }

    .rincian-nilai {
        min-width: 190px;
        font-size: 13px;
    }

    .penjualan-table .btn {
        white-space: nowrap;
    }
</style>

@endsection