@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold">Data Penerimaan Barang</h4>
            <p class="text-muted mb-0">
                Daftar transaksi penerimaan barang dari vendor
            </p>
        </div>

        {{-- Tombol tambah penerimaan --}}
        <a href="{{ route('admin.penerimaan.create') }}"
           class="btn btn-primary">
            + Tambah Penerimaan
        </a>
    </div>

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel penerimaan --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Penerimaan</th>
                            <th>Tanggal</th>
                            <th>Vendor</th>
                            <th>Petugas</th>
                            <th>Nama Barang</th>
                            <th>Jumlah Terima</th>
                            <th>Subtotal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($penerimaan as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->idpenerimaan }}
                                </td>

                                <td>
                                    {{ date('d-m-Y H:i', strtotime($item->created_at)) }}
                                </td>

                                <td>
                                    {{ $item->nama_vendor }}
                                </td>

                                <td>
                                    {{ $item->username }}
                                </td>

                                <td>
                                    {{ $item->nama_barang ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->jumlah_terima ?? 0 }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->sub_total_terima ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($item->status_penerimaan == 'P')
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            {{ $item->status_penerimaan }}
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    Belum ada data penerimaan barang.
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
