@extends('layouts.kasir')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Tambah Penjualan Barang</h3>
        <p class="text-muted mb-0">
            Form pencatatan transaksi penjualan Maison Glow
        </p>
    </div>

    {{-- VALIDASI --}}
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

    {{-- FORM PENJUALAN --}}
    <form action="{{ route('kasir.penjualan.store') }}"
          method="POST"
          id="formPenjualan">

        @csrf

        {{-- INFORMASI PENJUALAN --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3 px-4">
                <h5 class="fw-bold mb-0">
                    Informasi Penjualan
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="row g-3">

                    {{-- PETUGAS OTOMATIS DARI SESSION --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Petugas Kasir
                        </label>

                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $username }}"
                               readonly>

                        <small class="text-muted">
                            Petugas otomatis sesuai akun
                            yang sedang login.
                        </small>
                    </div>

                    {{-- MARGIN PENJUALAN --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Margin Penjualan
                        </label>

                        <input type="text"
                               class="form-control bg-light"
                               value="{{ $margin ? number_format($margin->persen, 2, ',', '.') . '%' : 'Belum ada margin aktif' }}"
                               readonly>

                        <small class="text-muted">
                            Margin otomatis diperhitungkan
                            dalam harga jual barang.
                        </small>
                    </div>

                </div>
            </div>
        </div>

        {{-- DETAIL BARANG PENJUALAN --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3 px-4
                        d-flex justify-content-between
                        align-items-center flex-wrap gap-2">

                <h5 class="fw-bold mb-0">
                    Detail Barang Penjualan
                </h5>

                <button type="button"
                        id="btnTambahBarang"
                        class="btn btn-success btn-sm px-3"
                        {{ empty($barang) || !$margin ? 'disabled' : '' }}>
                    + Tambah Barang
                </button>
            </div>

            <div class="card-body p-4">

                <p class="text-muted mb-3">
                    Pilih barang yang dijual dan masukkan
                    jumlah pembelian. Harga jual dan stok
                    akan ditampilkan secara otomatis.
                </p>

                @if (empty($barang) || !$margin)
                    <div class="alert alert-warning">
                        Belum ada barang dengan stok tersedia
                        dan margin penjualan aktif.
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered
                                  align-middle detail-table">

                        <thead class="table-light">
                            <tr>
                                <th>Nama Barang</th>
                                <th>Stok</th>
                                <th>Jumlah</th>
                                <th>Harga Jual</th>
                                <th>Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="detailBarang"></tbody>

                    </table>
                </div>

                <small class="text-muted">
                    Harga jual diambil dari harga beli vendor
                    ditambah persentase margin aktif.
                    Jumlah penjualan tidak boleh melebihi stok.
                </small>

            </div>
        </div>

        {{-- RINGKASAN PENJUALAN --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3 px-4">
                <h5 class="fw-bold mb-0">
                    Ringkasan Penjualan
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row">

                    <div class="col-md-6">
                        <p class="text-muted">
                            Total pembayaran dihitung otomatis
                            berdasarkan barang yang dipilih,
                            jumlah pembelian, dan PPN.
                        </p>
                    </div>

                    <div class="col-md-6">

                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal Penjualan</span>
                            <strong id="subtotalPenjualan">
                                Rp 0
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>PPN ({{ $persen_ppn }}%)</span>
                            <strong id="nilaiPPN">
                                Rp 0
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between
                                    align-items-center">

                            <strong>Total Penjualan</strong>

                            <h5 class="fw-bold text-primary mb-0"
                                id="totalPenjualan">
                                Rp 0
                            </h5>

                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('kasir.penjualan.index') }}"
               class="btn btn-secondary px-4">
                Kembali
            </a>

            <button type="submit"
                    class="btn btn-primary px-4"
                    id="btnSimpan"
                    disabled>
                Simpan Penjualan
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
        vertical-align: middle;
        white-space: nowrap;
    }

    .detail-table tbody td {
        padding: 12px 10px;
        vertical-align: middle;
    }

    .detail-table .form-control,
    .detail-table .form-select {
        font-size: 14px;
    }

    .detail-table .nama-barang {
        min-width: 240px;
    }

    .detail-table .input-stok {
        min-width: 70px;
    }

    .detail-table .input-jumlah {
        min-width: 90px;
    }

    .detail-table .input-harga,
    .detail-table .input-subtotal {
        min-width: 125px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Data barang dari View melalui Controller
    const daftarBarang = @json($barang);

    // Memulihkan input jika validasi gagal
    const oldDetail = @json(old('detail', []));

    // Persentase PPN dari konfigurasi Laravel
    const persenPPN = Number(@json($persen_ppn));

    // Status margin aktif
    const marginAktif = @json($margin !== null);

    const detailBarang =
        document.getElementById('detailBarang');

    const btnTambahBarang =
        document.getElementById('btnTambahBarang');

    const btnSimpan =
        document.getElementById('btnSimpan');

    const formPenjualan =
        document.getElementById('formPenjualan');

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
            option.textContent = barang.nama_barang;

            select.appendChild(option);
        });
    }

    // ==========================================
    // MENAMBAHKAN BARIS BARANG
    // ==========================================
    function tambahBarang(idbarang = '', jumlah = 1) {

        const index = nomorBaris++;

        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td>
                <select
                    name="detail[${index}][idbarang]"
                    class="form-select nama-barang pilih-barang"
                    required>
                </select>
            </td>

            <td>
                <input type="number"
                       class="form-control input-stok stok"
                       value="0"
                       readonly>
            </td>

            <td>
                <input type="number"
                       name="detail[${index}][jumlah]"
                       class="form-control input-jumlah jumlah"
                       min="1"
                       step="1"
                       required>
            </td>

            <td>
                <input type="text"
                       class="form-control input-harga harga"
                       value="Rp 0"
                       readonly>
            </td>

            <td>
                <input type="text"
                       class="form-control input-subtotal subtotal"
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

        detailBarang.appendChild(tr);

        hitungTotal();

        return tr;
    }

    // ==========================================
    // MENGHITUNG TOTAL PENJUALAN
    // ==========================================
    function hitungTotal() {

        let subtotalPenjualan = 0;

        let valid =
            detailBarang.rows.length > 0 &&
            marginAktif &&
            daftarBarang.length > 0;

        const barangDipilih = new Set();

        detailBarang.querySelectorAll('tr').forEach(function (tr) {

            const idbarang =
                tr.querySelector('.pilih-barang').value;

            const jumlahInput =
                tr.querySelector('.jumlah');

            const stokInput =
                tr.querySelector('.stok');

            const hargaInput =
                tr.querySelector('.harga');

            const subtotalInput =
                tr.querySelector('.subtotal');

            const barang = daftarBarang.find(function (item) {
                return String(item.idbarang) === String(idbarang);
            });

            const jumlah = Number(jumlahInput.value);

            const stok = barang ? Number(barang.stok) : 0;

            const harga = barang ? Number(barang.harga_jual) : 0;

            stokInput.value = stok;

            hargaInput.value = formatRupiah(harga);

            // Membatasi input jumlah berdasarkan stok
            jumlahInput.max = stok;

            const subtotal =
                barang && Number.isInteger(jumlah) && jumlah > 0
                    ? jumlah * harga
                    : 0;

            subtotalInput.value = formatRupiah(subtotal);

            // Validasi barang, jumlah, stok, dan duplikasi
            if (
                !barang ||
                !Number.isInteger(jumlah) ||
                jumlah < 1 ||
                jumlah > stok ||
                barangDipilih.has(String(idbarang))
            ) {
                valid = false;
            }

            if (idbarang) {
                barangDipilih.add(String(idbarang));
            }

            subtotalPenjualan += subtotal;
        });

        // Menghitung PPN
        const ppn = Math.round(
            subtotalPenjualan * persenPPN / 100
        );

        // Menghitung total penjualan
        const total = subtotalPenjualan + ppn;

        document.getElementById('subtotalPenjualan')
            .textContent = formatRupiah(subtotalPenjualan);

        document.getElementById('nilaiPPN')
            .textContent = formatRupiah(ppn);

        document.getElementById('totalPenjualan')
            .textContent = formatRupiah(total);

        // Tidak lagi memeriksa dropdown petugas.
        // Petugas otomatis berasal dari session login.
        btnSimpan.disabled = !valid;
    }

    // ==========================================
    // TOMBOL TAMBAH BARANG
    // ==========================================
    btnTambahBarang.addEventListener('click', function () {
        tambahBarang();
    });

    // ==========================================
    // PERUBAHAN BARANG DAN JUMLAH
    // ==========================================
    detailBarang.addEventListener('input', hitungTotal);

    detailBarang.addEventListener('change', hitungTotal);

    // ==========================================
    // TOMBOL HAPUS BARANG
    // ==========================================
    detailBarang.addEventListener('click', function (event) {

        if (event.target.classList.contains('hapus-barang')) {

            event.target.closest('tr').remove();

            hitungTotal();
        }
    });

    // ==========================================
    // MENCEGAH SUBMIT BERULANG
    // ==========================================
    formPenjualan.addEventListener('submit', function (event) {

        hitungTotal();

        if (btnSimpan.disabled) {
            event.preventDefault();
            return;
        }

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';
    });

    // ==========================================
    // MEMULIHKAN INPUT SETELAH VALIDASI
    // ==========================================
    if (Array.isArray(oldDetail) && oldDetail.length > 0) {

        oldDetail.forEach(function (item) {
            tambahBarang(item.idbarang, item.jumlah);
        });

    } else if (daftarBarang.length > 0 && marginAktif) {

        tambahBarang();
    }

    hitungTotal();

});
</script>

@endsection