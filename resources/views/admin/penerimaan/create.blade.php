@extends('layouts.admin')

@section('title', 'Tambah Penerimaan | Maison Glow')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Tambah Penerimaan Barang</h3>
        <p class="text-muted mb-0">
            Catat barang yang diterima berdasarkan transaksi pengadaan Maison Glow.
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

    {{-- FORM PENERIMAAN --}}
    <form action="{{ route('admin.penerimaan.store') }}"
          method="POST"
          id="formPenerimaan">

        @csrf

        {{-- INFORMASI PENERIMAAN --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white px-4 py-3">
                <h5 class="fw-bold mb-0">
                    Informasi Penerimaan
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="row g-3">

                    {{-- PENGADAAN --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Pengadaan
                        </label>

                        <select name="idpengadaan"
                                id="idpengadaan"
                                class="form-select"
                                required>

                            <option value="">
                                -- Pilih Pengadaan --
                            </option>

                            @foreach ($pengadaan as $item)
                                <option value="{{ $item->idpengadaan }}"
                                    @selected(old('idpengadaan') == $item->idpengadaan)>

                                    Pengadaan #{{ $item->idpengadaan }}
                                    - {{ $item->nama_vendor }}

                                </option>
                            @endforeach

                        </select>

                        <small class="text-muted">
                            Pilih transaksi pengadaan yang masih aktif.
                        </small>
                    </div>

                    {{-- PETUGAS DARI SESSION LOGIN --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Petugas Penerima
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

        {{-- DETAIL BARANG DITERIMA --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white px-4 py-3">
                <h5 class="fw-bold mb-0">
                    Detail Barang Diterima
                </h5>
            </div>

            <div class="card-body p-4">

                <p class="text-muted mb-3">
                    Barang ditampilkan otomatis berdasarkan pengadaan
                    yang dipilih. Centang barang yang diterima,
                    kemudian sesuaikan jumlah aktual penerimaannya.
                </p>

                <div id="pesanDetail"
                     class="alert alert-light border">
                    Pilih pengadaan terlebih dahulu untuk
                    menampilkan detail barang.
                </div>

                <div class="table-responsive">

                    <table class="table table-bordered align-middle penerimaan-table">

                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Terima</th>
                                <th>Nama Barang</th>
                                <th>Jumlah Dipesan</th>
                                <th>Jumlah Diterima</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody id="detailBarang"></tbody>

                    </table>

                </div>

                <small class="text-muted">
                    Harga satuan mengikuti harga pembelian yang
                    tercatat pada pengadaan. Jumlah diterima
                    tidak boleh melebihi jumlah yang dipesan
                    dalam satu baris penerimaan.
                </small>

                <div class="row justify-content-end mt-4">
                    <div class="col-md-5">

                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Total Penerimaan</strong>

                            <h5 class="fw-bold text-primary mb-0"
                                id="totalPenerimaan">
                                Rp 0
                            </h5>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('admin.penerimaan.index') }}"
               class="btn btn-secondary px-4">
                Kembali
            </a>

            <button type="submit"
                    id="btnSimpan"
                    class="btn btn-primary px-4"
                    disabled>
                Simpan Penerimaan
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

    .penerimaan-table {
        font-size: 14px;
    }

    .penerimaan-table thead th {
        background-color: #f3f5f7;
        font-weight: 700;
        padding: 14px 12px;
        white-space: nowrap;
    }

    .penerimaan-table tbody td {
        padding: 12px 10px;
        vertical-align: middle;
    }

    .penerimaan-table .form-control {
        min-width: 110px;
        font-size: 14px;
    }

    .penerimaan-table .nama-barang {
        min-width: 190px;
    }

    .penerimaan-table .subtotal-terima {
        min-width: 140px;
    }

    .form-control[readonly] {
        background-color: #f8f9fa;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pengadaanSelect =
        document.getElementById('idpengadaan');

    const detailBarang =
        document.getElementById('detailBarang');

    const totalPenerimaan =
        document.getElementById('totalPenerimaan');

    const pesanDetail =
        document.getElementById('pesanDetail');

    const btnSimpan =
        document.getElementById('btnSimpan');

    const formPenerimaan =
        document.getElementById('formPenerimaan');

    // URL pengambilan detail melalui Controller
    const urlDetail = @json(
        route('admin.pengadaan.detail-barang', ['id' => '__ID__'])
    );

    // Data sebelumnya jika validasi gagal
    const oldDetail = @json(old('detail', []));

    // Format angka menjadi Rupiah
    function formatRupiah(nilai) {
        return 'Rp ' + Number(nilai).toLocaleString('id-ID');
    }

    // Menampilkan pesan informasi
    function tampilPesan(pesan) {
        pesanDetail.textContent = pesan;
        pesanDetail.classList.remove('d-none');
    }

    // Menyembunyikan pesan informasi
    function sembunyiPesan() {
        pesanDetail.classList.add('d-none');
    }

    // ==========================================
    // MENGHITUNG TOTAL PENERIMAAN
    // ==========================================
    function hitungTotal() {

        let total = 0;
        let jumlahBarangAktif = 0;
        let semuaValid = true;

        detailBarang.querySelectorAll('tr').forEach(function (baris) {

            const centang = baris.querySelector('.pilih-terima');
            const jumlah = baris.querySelector('.jumlah-terima');
            const harga = baris.querySelector('.harga-terima');
            const subtotal = baris.querySelector('.subtotal-terima');
            const idbarang = baris.querySelector('.id-barang');
            const jumlahPesan = baris.querySelector('.jumlah-pesan');

            const aktif = centang.checked;

            jumlah.disabled = !aktif;
            harga.disabled = !aktif;
            idbarang.disabled = !aktif;

            if (!aktif) {
                subtotal.value = formatRupiah(0);
                return;
            }

            jumlahBarangAktif++;

            const jumlahNilai = Number(jumlah.value);
            const hargaNilai = Number(harga.value);
            const batasPesan = Number(jumlahPesan.value);

            const valid =
                Number.isInteger(jumlahNilai) &&
                jumlahNilai >= 1 &&
                jumlahNilai <= batasPesan &&
                Number.isInteger(hargaNilai) &&
                hargaNilai >= 0;

            if (!valid) {
                semuaValid = false;
            }

            const nilai = valid
                ? jumlahNilai * hargaNilai
                : 0;

            subtotal.value = formatRupiah(nilai);

            total += nilai;
        });

        totalPenerimaan.textContent = formatRupiah(total);

        btnSimpan.disabled =
            jumlahBarangAktif === 0 ||
            pengadaanSelect.value === '' ||
            !semuaValid;
    }

    // ==========================================
    // MEMBUAT BARIS DARI DETAIL PENGADAAN
    // ==========================================
    function buatBaris(barang, index) {

        const tr = document.createElement('tr');

        tr.className = 'baris-barang';

        tr.innerHTML = `
            <td class="text-center">
                <input type="checkbox"
                       class="form-check-input pilih-terima"
                       checked>
            </td>

            <td>
                <input type="text"
                       class="form-control nama-barang"
                       readonly>

                <input type="hidden"
                       class="id-barang"
                       name="detail[${index}][idbarang]">
            </td>

            <td>
                <input type="number"
                       class="form-control jumlah-pesan"
                       readonly>
            </td>

            <td>
                <input type="number"
                       name="detail[${index}][jumlah_terima]"
                       class="form-control jumlah-terima"
                       min="1"
                       step="1"
                       required>
            </td>

            <td>
                <input type="number"
                       name="detail[${index}][harga_satuan_terima]"
                       class="form-control harga-terima"
                       min="0"
                       step="1"
                       readonly>
            </td>

            <td>
                <input type="text"
                       class="form-control subtotal-terima"
                       readonly>
            </td>
        `;

        // Mengisi data barang dari View
        tr.querySelector('.nama-barang').value =
            barang.nama_barang;

        tr.querySelector('.id-barang').value =
            barang.idbarang;

        tr.querySelector('.jumlah-pesan').value =
            barang.jumlah_pesan;

        tr.querySelector('.jumlah-terima').value =
            barang.jumlah_pesan;

        tr.querySelector('.jumlah-terima').max =
            barang.jumlah_pesan;

        tr.querySelector('.harga-terima').value =
            barang.harga_satuan;

        // Mengembalikan nilai sebelumnya
        if (Array.isArray(oldDetail) && oldDetail.length > 0) {

            const lama = oldDetail.find(function (item) {
                return Number(item.idbarang) ===
                       Number(barang.idbarang);
            });

            if (lama) {
                tr.querySelector('.jumlah-terima').value =
                    lama.jumlah_terima;

                tr.querySelector('.harga-terima').value =
                    barang.harga_satuan;
            } else {
                tr.querySelector('.pilih-terima').checked = false;
            }
        }

        return tr;
    }

    // ==========================================
    // MENGAMBIL BARANG DARI PENGADAAN
    // ==========================================
    async function ambilDetailPengadaan() {

        const idpengadaan = pengadaanSelect.value;

        detailBarang.innerHTML = '';
        totalPenerimaan.textContent = formatRupiah(0);
        btnSimpan.disabled = true;

        if (!idpengadaan) {
            tampilPesan(
                'Pilih pengadaan terlebih dahulu untuk menampilkan detail barang.'
            );
            return;
        }

        tampilPesan('Mengambil detail barang pengadaan...');

        try {

            const url = urlDetail.replace(
                '__ID__',
                encodeURIComponent(idpengadaan)
            );

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil detail pengadaan.');
            }

            const data = await response.json();

            // Abaikan data jika pengguna sudah berpindah pilihan
            if (pengadaanSelect.value !== idpengadaan) {
                return;
            }

            if (!Array.isArray(data) || data.length === 0) {
                tampilPesan(
                    'Pengadaan ini belum memiliki detail barang.'
                );
                return;
            }

            data.forEach(function (barang, index) {
                detailBarang.appendChild(
                    buatBaris(barang, index)
                );
            });

            sembunyiPesan();
            hitungTotal();

        } catch (error) {

            // Jangan menimpa data milik pilihan yang baru
            if (pengadaanSelect.value !== idpengadaan) {
                return;
            }

            detailBarang.innerHTML = '';

            tampilPesan(
                'Detail pengadaan tidak dapat dimuat.'
            );

            btnSimpan.disabled = true;

            console.error(error);
        }
    }

    // Pengadaan dipilih atau diubah
    pengadaanSelect.addEventListener(
        'change',
        ambilDetailPengadaan
    );

    // Jumlah diterima berubah
    detailBarang.addEventListener('input', function (event) {

        if (event.target.matches('.jumlah-terima')) {
            hitungTotal();
        }
    });

    // Centang barang berubah
    detailBarang.addEventListener('change', function (event) {

        if (event.target.matches('.pilih-terima')) {
            hitungTotal();
        }
    });

    // Mencegah pengiriman data tidak valid
    formPenerimaan.addEventListener('submit', function (event) {

        hitungTotal();

        if (btnSimpan.disabled) {
            event.preventDefault();
            return;
        }

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';
    });

    // Mengambil data jika ada pengadaan terpilih
    if (pengadaanSelect.value) {
        ambilDetailPengadaan();
    }

});
</script>

@endsection