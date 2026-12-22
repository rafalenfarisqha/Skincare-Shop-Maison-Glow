@extends('layouts.app')

@section('title', 'Data Pengadaan | Maison Glow')

@section('content')

<style>
    .pengadaan-page .card {
        border: 0;
        border-radius: 10px;
        box-shadow: 0 2px 9px rgba(0,0,0,.06);
    }

    .pengadaan-page .card-header {
        background: #fff;
        border-bottom: 1px solid #e9ecef;
        padding: 18px 20px;
    }

    .pengadaan-page .card-body {
        padding: 20px;
    }

    .pengadaan-page .table {
        font-size: 13px;
        vertical-align: middle;
    }

    .pengadaan-page .table th {
        background: #f8f9fa;
        white-space: nowrap;
        font-weight: 600;
        padding: 13px 12px;
    }

    .pengadaan-page .table td {
        padding: 15px 12px;
    }

    .pengadaan-page .nilai {
        min-width: 175px;
    }

    .pengadaan-page .nilai-line {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 5px;
    }

    .pengadaan-page .nilai-line.total {
        border-top: 1px solid #ddd;
        margin-top: 8px;
        padding-top: 8px;
        font-weight: 700;
    }

    .pengadaan-page .progress {
        height: 7px;
    }

    .pengadaan-page .progres {
        min-width: 170px;
    }

    .pengadaan-page .badge {
        font-size: 11px;
        font-weight: 600;
        padding: 7px 9px;
    }

    .pengadaan-page .aksi {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        min-width: 175px;
    }

    .pengadaan-page .aksi .btn {
        font-size: 12px;
    }
</style>

<div class="container-fluid pengadaan-page">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">Data Pengadaan</h3>
            <p class="text-muted mb-0">
                Kelola transaksi dan pantau progres penerimaan barang Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.pengadaan.create') }}"
           class="btn btn-primary">
            + Tambah Pengadaan
        </a>
    </div>

    @include('layouts.partials.alerts')

    <div class="card">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Daftar Pengadaan Barang
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Pengadaan</th>
                            <th>Vendor &amp; Petugas</th>
                            <th>Rincian Nilai</th>
                            <th class="text-center">Status</th>
                            <th>Progres Penerimaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pengadaan as $item)

                            @php
                                $pesan = (int) $item->total_pesan;
                                $diterima = (int) $item->total_diterima;
                                $sisa = (int) $item->total_sisa;

                                $persentase = $pesan > 0
                                    ? min(100, round($diterima * 100 / $pesan, 1))
                                    : 0;
                            @endphp

                            <tr>
                                <td>
                                    <div class="fw-bold">
                                        #{{ $item->idpengadaan }}
                                    </div>

                                    <small class="text-muted text-nowrap">
                                        {{ \Carbon\Carbon::parse($item->timestamp)->format('d/m/Y H:i') }}
                                    </small>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->nama_vendor }}
                                    </div>

                                    <small class="text-muted">
                                        Petugas: {{ $item->username }}
                                    </small>
                                </td>

                                <td>
                                    <div class="nilai">

                                        <div class="nilai-line">
                                            <span>Subtotal</span>
                                            <span>
                                                Rp {{ number_format($item->subtotal_nilai, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <div class="nilai-line">
                                            <span>PPN</span>
                                            <span>
                                                Rp {{ number_format($item->ppn, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <div class="nilai-line total">
                                            <span>Total</span>
                                            <span>
                                                Rp {{ number_format($item->total_nilai, 0, ',', '.') }}
                                            </span>
                                        </div>

                                    </div>
                                </td>

                                <td class="text-center">
                                    @if ($item->status_label === 'Aktif')
                                        <span class="badge bg-success-subtle text-success-emphasis">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                            {{ $item->status_label }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="progres">

                                        @if ($item->progres === 'Selesai')
                                            <span class="badge bg-success">
                                                Selesai
                                            </span>
                                        @elseif ($item->progres === 'Diterima Sebagian')
                                            <span class="badge bg-warning text-dark">
                                                Diterima Sebagian
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Belum Diterima
                                            </span>
                                        @endif

                                        <div class="d-flex justify-content-between text-muted small mt-2 mb-1">
                                            <span>
                                                {{ number_format($diterima, 0, ',', '.') }}
                                                /
                                                {{ number_format($pesan, 0, ',', '.') }}
                                                diterima
                                            </span>
                                            <span>{{ $persentase }}%</span>
                                        </div>

                                        <div class="progress mb-2"
                                             role="progressbar"
                                             aria-valuenow="{{ $persentase }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">

                                            <div class="progress-bar bg-success"
                                                 style="width: {{ $persentase }}%">
                                            </div>
                                        </div>

                                        <small class="fw-semibold">
                                            Sisa:
                                            {{ number_format($sisa, 0, ',', '.') }}
                                            unit
                                        </small>

                                    </div>
                                </td>

                                <td>
                                    <div class="aksi">

                                        <a href="{{ route('admin.pengadaan.show', $item->idpengadaan) }}"
                                           class="btn btn-outline-primary btn-sm">
                                            Detail
                                        </a>

                                        @if ($diterima === 0)

                                            <a href="{{ route('admin.pengadaan.edit', $item->idpengadaan) }}"
                                               class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.pengadaan.destroy', $item->idpengadaan) }}"
                                                  method="POST"
                                                  class="m-0"
                                                  onsubmit="return confirm('Yakin ingin menghapus pengadaan ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>

                                            </form>

                                        @else

                                            <button type="button"
                                                    class="btn btn-warning btn-sm"
                                                    disabled
                                                    title="Sudah ada penerimaan">
                                                Edit
                                            </button>

                                            <button type="button"
                                                    class="btn btn-danger btn-sm"
                                                    disabled
                                                    title="Sudah ada penerimaan">
                                                Hapus
                                            </button>

                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    Belum ada data pengadaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

@endsection
