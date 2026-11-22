@extends('layouts.admin')

@section('title', 'Tambah Pengadaan | Maison Glow')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================== --}}
    {{-- JUDUL HALAMAN --}}
    {{-- ========================================== --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Tambah Pengadaan Barang</h3>
        <p class="text-muted mb-0">
            Form pencatatan pengadaan barang dari vendor Maison Glow
        </p>
    </div>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- ========================================== --}}
    {{-- FORM PENGADAAN --}}
    {{-- ========================================== --}}
    <form action="{{ route('admin.pengadaan.store') }}"
          method="POST"
          id="formPengadaan">

        @csrf

        {{-- INFORMASI PENGADAAN --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3 px-4">
                <h5 class="fw-bold mb-0">
                    Informasi Pengadaan
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    {{-- VENDOR --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Vendor
                        </label>

                        <select name="idvendor"
                                class="form-select"
                                required>

                            <option value="">
                                -- Pilih Vendor --
                            </option>

                            @foreach ($vendor as $item)
                                <option value="{{ $item->idvendor }}"
                                    @selected(old('idvendor') == $item->idvendor)>
                                    {{ $item->nama_vendor }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- PETUGAS OTOMATIS DARI SESSION --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Petugas Pengadaan
                        </label>

                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $username }}"
                               readonly>

                        <small class="text-muted">
                            Petugas otomatis sesuai akun Admin
                            yang sedang login.
                        </small>
                    </div>

                </div>

            </div>
        </div>

        {{-- ========================================== --}}
        {{-- DETAIL BARANG PENGADAAN --}}
        {{-- ========================================== --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3 px-4
                        d-flex justify-content-between
                        align-items-center flex-wrap gap-2">

                <h5 class="fw-bold mb-0">
                    Detail Barang Pengadaan
                </h5>

                <button type="button"
                        class="btn btn-success btn-sm px-3"
                        id="btnTambahBarang"
                        {{ empty($barang) ? 'disabled' : '' }}>
                    + Tambah Barang
                </button>

            </div>

            <div class="card-body p-4">

                <p class="text-muted mb-3">
                    Pilih barang yang akan dipesan,
                    masukkan jumlah dan harga beli
                    sesuai penawaran dari vendor.
                </p>

                @if (empty($barang))
                    <div class="alert alert-warning">
                        Belum ada barang aktif yang dapat
                        digunakan untuk pengadaan.
                    </div>
                @endif

                <div class="table-responsive">

                    <table class="table table-bordered
                                  align-middle detail-table">

                        <thead class="table-light">
                            <tr>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="detailBarang"></tbody>

                    </table>

                </div>

                <small class="text-muted">
                    Harga satuan merupakan harga beli barang
                    dari vendor. Satu jenis barang hanya boleh
                    dipilih sekali dalam satu pengadaan.
                </small>

            </div>
        </div>

        {{-- ========================================== --}}
        {{-- RINGKASAN PENGADAAN --}}
        {{-- ========================================== --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3 px-4">
                <h5 class="fw-bold mb-0">
                    Ringkasan Pengadaan
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row">
                    <div class="col-md-6">
                        <p class="text-muted">
                            Nilai pengadaan dihitung otomatis
                            berdasarkan jumlah barang, harga beli,
                            dan tarif PPN.
                        </p>
                    </div>

                    <div class="col-md-6">

                        {{-- SUBTOTAL --}}
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal Pengadaan</span>

                            <strong id="subtotalPengadaan">
                                Rp 0
                            </strong>
                        </div>

                        {{-- PPN --}}
                        <div class="d-flex justify-content-between mb-3">
                            <span>
                                PPN ({{ config('app.ppn_rate', 11) }}%)
                            </span>

                            <strong id="ppnTampil">
                                Rp 0
                            </strong>
                        </div>

                        <hr>

                        {{-- TOTAL --}}
                        <div class="d-flex justify-content-between
                                    align-items-center">

                            <strong>Total Pengadaan</strong>

                            <h5 class="fw-bold text-primary mb-0"
                                id="totalPengadaan">
                                Rp 0
                            </h5>

                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- ========================================== --}}
        {{-- TOMBOL AKSI --}}
        {{-- ========================================== --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('admin.pengadaan.index') }}"
               class="btn btn-secondary px-4">
                Kembali
            </a>

            <button type="submit"
                    class="btn btn-primary px-4"
                    id="btnSimpan"
                    disabled>
                Simpan Pengadaan
            </button>

        </div>

    </form>

</div>

<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .detail-table {
        font-size: 14px;
    }

    .detail-table thead th {
        background-color: #f3f5f7;
        font-weight: 700;
        padding: 14px 12px;
        white-space: nowrap;
        vertical-align: middle;
    }

    .detail-table tbody td {
        padding: 12px 10px;
        vertical-align: middle;
    }

    .detail-table .form-control,
    .detail-table .form-select {
        font-size: 14px;
    }

    .detail-table .pilih-barang {
        min-width: 220px;
    }

    .detail-table .jumlah {
        min-width: 90px;
    }

    .detail-table .harga,
    .detail-table .subtotal {
        min-width: 140px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Data barang aktif dari Controller
    const daftarBarang = @json($barang);

    // Mengembalikan input jika validasi gagal
    const oldDetail = @json(old('detail_barang', []));

    // Tarif PPN sama dengan yang digunakan Controller
    const tarifPPN = Number(
        @json(config('app.ppn_rate', 11))
    );

    const detailBarang =
        document.getElementById('detailBarang');

    const btnTambahBarang =
        document.getElementById('btnTambahBarang');

    const btnSimpan =
        document.getElementById('btnSimpan');

    const formPengadaan =
        document.getElementById('formPengadaan');

    let nomorBaris = 0;

    // ==========================================
    // FORMAT RUPIAH
    // ==========================================
    function formatRupiah(nilai) {
        return 'Rp ' + Number(nilai).toLocaleString('id-ID');
    }

    // ==========================================
    // MEMBUAT PILIHAN BARANG
    // ==========================================
    function buatPilihanBarang(select) {

        const pilihanAwal = document.createElement('option');

        pilihanAwal.value = '';
        pilihanAwal.textContent = '-- Pilih Barang --';

        select.appendChild(pilihanAwal);

        daftarBarang.forEach(function (barang) {

            const option = document.createElement('option');

            option.value = barang.idbarang;
            option.textContent = barang.nama;

            select.appendChild(option);
        });
    }

    // ==========================================
    // MENAMBAHKAN BARIS BARANG
    // ==========================================
    function tambahBarang(
        idbarang = '',
        jumlah = 1,
        hargaSatuan = 0
    ) {

        const index = nomorBaris++;

        const tr = document.createElement('tr');

        tr.classList.add('baris-barang');

        tr.innerHTML = `
            <td>
                <select
                    name="detail_barang[${index}][idbarang]"
                    class="form-select pilih-barang"
                    required>
                </select>
            </td>

            <td>
                <input type="number"
                       name="detail_barang[${index}][jumlah]"
                       class="form-control jumlah"
                       min="1"
                       step="1"
                       required>
            </td>

            <td>
                <input type="number"
                       name="detail_barang[${index}][harga_satuan]"
                       class="form-control harga"
                       min="0"
                       step="1"
                       required>
            </td>

            <td>
                <input type="text"
                       class="form-control subtotal bg-light"
                       value="Rp 0"
                       readonly>
            </td>

            <td class="text-center">
                <button type="button"
                        class="btn btn-danger btn-sm hapus-barang">
                    Hapus
                </button>
            </td>
        `;

        const select = tr.querySelector('.pilih-barang');

        buatPilihanBarang(select);

        select.value = idbarang;
        tr.querySelector('.jumlah').value = jumlah;
        tr.querySelector('.harga').value = hargaSatuan;

        detailBarang.appendChild(tr);

        hitungTotal();

        return tr;
    }

    // ==========================================
    // MENGHITUNG RINGKASAN PENGADAAN
    // ==========================================
    function hitungTotal() {

        let subtotalPengadaan = 0;

        let valid =
            detailBarang.rows.length > 0 &&
            daftarBarang.length > 0;

        const barangDipilih = new Set();

        detailBarang.querySelectorAll('tr').forEach(function (tr) {

            const idbarang =
                tr.querySelector('.pilih-barang').value;

            const jumlahInput =
                tr.querySelector('.jumlah');

            const hargaInput =
                tr.querySelector('.harga');

            const subtotalInput =
                tr.querySelector('.subtotal');

            const jumlah = Number(jumlahInput.value);
            const harga = Number(hargaInput.value);

            const barangAda = daftarBarang.some(function (barang) {
                return String(barang.idbarang) === String(idbarang);
            });

            const subtotal =
                Number.isInteger(jumlah) &&
                jumlah > 0 &&
                Number.isInteger(harga) &&
                harga >= 0
                    ? jumlah * harga
                    : 0;

            subtotalInput.value = formatRupiah(subtotal);

            if (
                !barangAda ||
                !Number.isInteger(jumlah) ||
                jumlah < 1 ||
                !Number.isInteger(harga) ||
                harga < 0 ||
                barangDipilih.has(String(idbarang))
            ) {
                valid = false;
            }

            if (idbarang) {
                barangDipilih.add(String(idbarang));
            }

            subtotalPengadaan += subtotal;
        });

        // Menghitung PPN
        const ppn = Math.round(
            subtotalPengadaan * tarifPPN / 100
        );

        // Menghitung total pengadaan
        const total = subtotalPengadaan + ppn;

        document.getElementById('subtotalPengadaan')
            .textContent = formatRupiah(subtotalPengadaan);

        document.getElementById('ppnTampil')
            .textContent = formatRupiah(ppn);

        document.getElementById('totalPengadaan')
            .textContent = formatRupiah(total);

        btnSimpan.disabled = !valid;
    }

    // ==========================================
    // MENAMBAHKAN BARIS
    // ==========================================
    btnTambahBarang.addEventListener('click', function () {
        tambahBarang();
    });

    // ==========================================
    // PERUBAHAN BARANG, JUMLAH, ATAU HARGA
    // ==========================================
    detailBarang.addEventListener('input', hitungTotal);

    detailBarang.addEventListener('change', hitungTotal);

    // ==========================================
    // MENGHAPUS BARIS
    // ==========================================
    detailBarang.addEventListener('click', function (event) {

        if (event.target.classList.contains('hapus-barang')) {

            event.target.closest('tr').remove();

            hitungTotal();
        }
    });

    // ==========================================
    // MENCEGAH SUBMIT TIDAK VALID
    // ==========================================
    formPengadaan.addEventListener('submit', function (event) {

        hitungTotal();

        if (btnSimpan.disabled) {
            event.preventDefault();
            return;
        }

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';
    });

    // ==========================================
    // MEMULIHKAN DATA SETELAH VALIDASI GAGAL
    // ==========================================
    if (Array.isArray(oldDetail) && oldDetail.length > 0) {

        oldDetail.forEach(function (item) {

            tambahBarang(
                item.idbarang ?? '',
                item.jumlah ?? 1,
                item.harga_satuan ?? 0
            );
        });

    } else if (daftarBarang.length > 0) {

        tambahBarang();
    }

    hitungTotal();

});
</script>

@endsection