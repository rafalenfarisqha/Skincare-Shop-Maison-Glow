@extends('layouts.app')

@section('title', 'Tambah Pengadaan | Maison Glow')

@section('content')

<style>
    .form-pengadaan .card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .form-pengadaan .card-header {
        background: #fff;
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .form-pengadaan .card-body {
        padding: 24px;
    }

    .form-pengadaan .form-label {
        font-weight: 600;
    }

    .form-pengadaan .table {
        font-size: 14px;
        vertical-align: middle;
    }

    .form-pengadaan .table thead th {
        background: #f8f9fa;
        font-weight: 600;
        white-space: nowrap;
    }

    .form-pengadaan .table td,
    .form-pengadaan .table th {
        padding: 12px;
    }

    .form-pengadaan .ringkasan {
        width: 100%;
    }

    .form-pengadaan .ringkasan-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 10px 0;
        font-size: 16px;
    }

    .form-pengadaan .ringkasan-item span:last-child {
        font-weight: 600;
        white-space: nowrap;
    }

    .form-pengadaan .ringkasan-total {
        border-top: 1px solid #dee2e6;
        margin-top: 5px;
        padding-top: 15px;
        font-size: 18px;
        font-weight: 700;
    }

    .form-pengadaan .ringkasan-total span:last-child {
        color: #0d6efd;
        font-weight: 700;
    }

    .form-pengadaan .input-harga {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    .form-pengadaan .section-title {
        font-weight: 600;
        font-size: 16px;
    }
</style>

<div class="container-fluid form-pengadaan">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Tambah Pengadaan</h3>
        <p class="text-muted mb-0">
            Tambahkan transaksi pengadaan barang Maison Glow
        </p>
    </div>

    <form action="{{ route('admin.pengadaan.store') }}"
          method="POST"
          id="formPengadaan">

        @csrf

        {{-- INFORMASI PENGADAAN --}}
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="fw-semibold mb-0">
                    Informasi Pengadaan
                </h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label for="idvendor" class="form-label">
                            Vendor
                        </label>

                        <select name="idvendor"
                                id="idvendor"
                                class="form-select @error('idvendor') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Vendor --</option>

                            @foreach ($vendor as $item)
                                <option value="{{ $item->idvendor }}"
                                    {{ old('idvendor') == $item->idvendor ? 'selected' : '' }}>
                                    {{ $item->nama_vendor }}
                                </option>
                            @endforeach

                        </select>

                        @error('idvendor')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Petugas Pengadaan
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ $username }}"
                               readonly>

                        <div class="form-text">
                            Petugas mengikuti akun Admin yang sedang login.
                        </div>

                    </div>

                </div>

            </div>
        </div>


        {{-- DETAIL BARANG PENGADAAN --}}
        <div class="card mb-4">

            <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">

                <h5 class="fw-semibold mb-0">
                    Detail Barang Pengadaan
                </h5>

                <button type="button"
                        class="btn btn-primary btn-sm"
                        id="tambahBarang">

                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Barang

                </button>

            </div>

            <div class="card-body">

                @error('detail_barang')
                    <div class="alert alert-danger">
                        {{ $message }}
                    </div>
                @enderror

                <div class="table-responsive">

                    <table class="table table-bordered align-middle mb-0"
                           id="tabelBarang">

                        <thead>
                            <tr>
                                <th style="min-width: 230px;">
                                    Nama Barang
                                </th>

                                <th style="min-width: 125px;">
                                    Jumlah
                                </th>

                                <th style="min-width: 160px;">
                                    Harga Satuan (Rp)
                                </th>

                                <th style="min-width: 160px;">
                                    Subtotal (Rp)
                                </th>

                                <th class="text-center" style="width: 75px;">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody id="detailBarang">

                            @foreach (
                                old('detail_barang', [
                                    ['idbarang' => '', 'jumlah' => 1]
                                ]) as $i => $detail
                            )

                                <tr class="baris-barang">

                                    {{-- PILIH BARANG --}}
                                    <td>

                                        <select name="detail_barang[{{ $i }}][idbarang]"
                                                class="form-select pilih-barang"
                                                required>

                                            <option value="">
                                                -- Pilih Barang --
                                            </option>

                                            @foreach ($barang as $item)

                                                <option
                                                    value="{{ $item->idbarang }}"
                                                    data-harga="{{ $item->harga_beli }}"
                                                    {{ (string) ($detail['idbarang'] ?? '') === (string) $item->idbarang ? 'selected' : '' }}>

                                                    {{ $item->nama_barang }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </td>


                                    {{-- JUMLAH --}}
                                    <td>

                                        <input type="number"
                                               name="detail_barang[{{ $i }}][jumlah]"
                                               class="form-control input-jumlah"
                                               min="1"
                                               step="1"
                                               value="{{ $detail['jumlah'] ?? 1 }}"
                                               required>

                                    </td>


                                    {{-- HARGA SATUAN OTOMATIS --}}
                                    <td>

                                        <input type="number"
                                               class="form-control input-harga"
                                               min="0"
                                               step="1"
                                               value=""
                                               placeholder="Otomatis"
                                               readonly>

                                    </td>


                                    {{-- SUBTOTAL --}}
                                    <td>

                                        <input type="text"
                                               class="form-control subtotal-barang"
                                               value="Rp 0"
                                               readonly>

                                    </td>


                                    {{-- HAPUS --}}
                                    <td class="text-center">

                                        <button type="button"
                                                class="btn btn-danger btn-sm hapus-barang"
                                                title="Hapus barang">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="form-text mt-3">
                    Harga satuan mengikuti harga beli pada master barang
                    dan tidak dapat diubah melalui form pengadaan.
                </div>

            </div>
        </div>


        {{-- RINGKASAN PENGADAAN --}}
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="fw-semibold mb-0">
                    Ringkasan Pengadaan
                </h5>
            </div>

            <div class="card-body">

                <div class="ringkasan">

                    <div class="ringkasan-item">
                        <span>Subtotal</span>
                        <span id="subtotalSemua">Rp 0</span>
                    </div>

                    <div class="ringkasan-item">
                        <span>
                            PPN ({{ config('maison.ppn_rate', 11) }}%)
                        </span>
                        <span id="ppnSemua">Rp 0</span>
                    </div>

                    <div class="ringkasan-item ringkasan-total">
                        <span>Total Pengadaan</span>
                        <span id="totalSemua">Rp 0</span>
                    </div>

                </div>

            </div>
        </div>


        {{-- TOMBOL AKSI --}}
        <div class="d-flex gap-2 flex-wrap">

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-circle me-1"></i>
                Simpan Pengadaan

            </button>

            <a href="{{ route('admin.pengadaan.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </form>

</div>


{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tbody = document.getElementById('detailBarang');
    const tombolTambah = document.getElementById('tambahBarang');

    const ppnRate = @json(
        (float) config('maison.ppn_rate', 11)
    );


    // Format rupiah
    function rupiah(nilai) {

        return 'Rp ' + Math.round(nilai)
            .toLocaleString('id-ID');

    }


    // Mengambil harga berdasarkan barang yang dipilih
    function isiHarga(baris) {

        const pilihBarang =
            baris.querySelector('.pilih-barang');

        const inputHarga =
            baris.querySelector('.input-harga');

        const opsi = pilihBarang.selectedOptions[0];

        if (opsi && opsi.value !== '') {

            inputHarga.value = opsi.dataset.harga || 0;

        } else {

            inputHarga.value = '';

        }

    }


    // Menghitung subtotal dan total pengadaan
    function hitungTotal() {

        let subtotalSemua = 0;

        tbody.querySelectorAll('.baris-barang')
            .forEach(function (baris) {

                const jumlah = Number(
                    baris.querySelector('.input-jumlah').value
                ) || 0;

                const harga = Number(
                    baris.querySelector('.input-harga').value
                ) || 0;

                const subtotal = jumlah * harga;

                baris.querySelector('.subtotal-barang').value =
                    rupiah(subtotal);

                subtotalSemua += subtotal;

            });

        const ppn = Math.round(
            subtotalSemua * ppnRate / 100
        );

        const total = subtotalSemua + ppn;

        document.getElementById('subtotalSemua').textContent =
            rupiah(subtotalSemua);

        document.getElementById('ppnSemua').textContent =
            rupiah(ppn);

        document.getElementById('totalSemua').textContent =
            rupiah(total);

    }


    // Menyusun ulang indeks input
    function perbaruiIndeks() {

        tbody.querySelectorAll('.baris-barang')
            .forEach(function (baris, index) {

                baris.querySelector('.pilih-barang').name =
                    `detail_barang[${index}][idbarang]`;

                baris.querySelector('.input-jumlah').name =
                    `detail_barang[${index}][jumlah]`;

            });

    }


    // Memperbarui harga ketika barang dipilih
    tbody.addEventListener('change', function (event) {

        if (
            event.target.classList.contains('pilih-barang')
        ) {

            const baris = event.target.closest('.baris-barang');

            isiHarga(baris);

            hitungTotal();

        }

    });


    // Menambah baris barang
    tombolTambah.addEventListener('click', function () {

        const barisPertama =
            tbody.querySelector('.baris-barang');

        const barisBaru = barisPertama.cloneNode(true);

        barisBaru.querySelector('.pilih-barang').value = '';

        barisBaru.querySelector('.input-jumlah').value = 1;

        barisBaru.querySelector('.input-harga').value = '';

        barisBaru.querySelector('.subtotal-barang').value = 'Rp 0';

        tbody.appendChild(barisBaru);

        perbaruiIndeks();

        hitungTotal();

    });


    // Menghapus baris barang
    tbody.addEventListener('click', function (event) {

        const tombolHapus =
            event.target.closest('.hapus-barang');

        if (!tombolHapus) {
            return;
        }

        const jumlahBaris =
            tbody.querySelectorAll('.baris-barang').length;

        if (jumlahBaris <= 1) {

            alert(
                'Pengadaan minimal harus memiliki satu barang.'
            );

            return;

        }

        tombolHapus.closest('.baris-barang').remove();

        perbaruiIndeks();

        hitungTotal();

    });


    // Menghitung ulang ketika jumlah berubah
    tbody.addEventListener('input', function (event) {

        if (
            event.target.classList.contains('input-jumlah')
        ) {

            hitungTotal();

        }

    });


    // Mencegah pemilihan barang duplikat
    document.getElementById('formPengadaan')
        .addEventListener('submit', function (event) {

            const pilihan = Array.from(
                tbody.querySelectorAll('.pilih-barang')
            ).map(function (select) {

                return select.value;

            });

            const terisi = pilihan.filter(Boolean);

            if (
                new Set(terisi).size !== terisi.length
            ) {

                event.preventDefault();

                alert(
                    'Barang yang sama tidak boleh dipilih lebih dari sekali.'
                );

            }

        });


    // Mengisi harga barang yang sudah dipilih
    // termasuk ketika halaman dibuka kembali
    tbody.querySelectorAll('.baris-barang')
        .forEach(function (baris) {

            isiHarga(baris);

        });


    perbaruiIndeks();

    hitungTotal();

});
</script>

@endsection
