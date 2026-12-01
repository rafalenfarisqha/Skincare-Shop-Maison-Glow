@extends('layouts.app')

@section('title', 'Data Role | Maison Glow')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Data Role</h3>
        <p class="text-muted mb-0">
            Daftar role pengguna dan hak akses Maison Glow
        </p>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Daftar Role</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="100">Nomor Role</th>
                            <th>Nama Role</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($role as $item)
                            <tr>
                                <td>{{ $item->{'Nomor Role'} }}</td>
                                <td>{{ $item->{'Nama Role'} }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    Belum ada data role.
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
