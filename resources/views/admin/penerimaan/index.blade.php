@extends('layouts.app')

@section('title', 'Data Penerimaan | Maison Glow')

@section('content')

<style>
    .penerimaan-page .card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .penerimaan-page .card-header {
        background: #fff;
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .penerimaan-page .card-body {
        padding: 20px;
    }

    .penerimaan-page .table {
        font-size: 14px;
        vertical-align: middle;
    }

    .penerimaan-page .table thead th {
        background: #f8f9fa;
        color: #212529;
        font-weight: 600;
        white-space: nowrap;
    }

    .penerimaan-page .table td,
    .penerimaan-page .table th {
        padding: 12px 10px;
    }

    .penerimaan-page .detail-list {
        margin: 0;
        padding-left: 18px;
    }

    .penerimaan-page .detail-list li {
        margin-bottom: 5px;
    }

    .penerimaan-page .detail-list li:last-child {
        margin-bottom: 0;
    }

    .penerimaan-page .nilai {
        color: #212529;
        font-weight: 600;
        white-space: nowrap;
    }

    /* Tombol Edit disamakan dengan menu Pengadaan */
    .penerimaan-page .btn-edit {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
        min-width: 58px;
    }

    .penerimaan-page .btn-edit:hover {
        background-color: #ffca2c;
        border-color: #ffc720;
        color: #212529;
    }
</style>

<div class="container-fluid penerimaan-page">

    <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">

        <div>
            <h3 class="fw-bold mb-2">Data Penerimaan</h3>
            <p class="text-muted mb-0">
                Pengelolaan transaksi penerimaan barang Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.penerimaan.create') }}"
           class="btn btn-primary">
            + Tambah Penerimaan
        </a>

    </div>

    @php
        $daftarPenerimaan = collect($penerimaan)
            ->groupBy('idpenerimaan');
    @endphp

    <div class="card">

        <div class="card-header">
            <h5 class="fw-semibold mb-0">
                Daftar Penerimaan Barang
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle mb-0">

                    <thead>
                        <tr>
                            <th>ID Penerimaan</th>
                            <th>Tanggal</th>
                            <th>ID Pengadaan</th>
                            <th>Vendor</th>
                            <th>Petugas</th>
                            <th>Barang Diterima</th>
                            <th class="text-center">Jumlah</th>
                            <th>Total Nilai</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($daftarPenerimaan as $id => $details)

                            @php
                                $item = $details->first();

                                $totalJumlah = $details->sum('jumlah_terima');

                                $totalNilai = $details->sum(
                                    'sub_total_terima'
                                );
                            @endphp

                            <tr>

                                <td class="text-center fw-semibold">
                                    {{ $id }}
                                </td>

                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td class="text-center">
                                    {{ $item->idpengadaan }}
                                </td>

                                <td>
                                    {{ $item->nama_vendor }}
                                </td>

                                <td>
                                    {{ $item->username }}
                                </td>

                                <td>
                                    <ul class="detail-list">
                                        @foreach ($details as $detail)
                                            <li>
                                                {{ $detail->nama_barang }}

                                                <span class="text-muted">
                                                    ({{ $detail->jumlah_terima }})
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>

                                <td class="text-center">
                                    {{ number_format(
                                        $totalJumlah, 0, ',', '.'
                                    ) }}
                                </td>

                                <td class="nilai">
                                    Rp {{ number_format(
                                        $totalNilai, 0, ',', '.'
                                    ) }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.penerimaan.edit', $id) }}"
                                       class="btn btn-warning btn-sm btn-edit">
                                        Edit
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9"
                                    class="text-center text-muted py-4">
                                    Belum ada data penerimaan.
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
