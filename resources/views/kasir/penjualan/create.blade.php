@extends('layouts.app')

@section('title', 'Tambah Penjualan')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">Tambah Penjualan</h3>
            <p class="text-muted mb-0">
                Catat transaksi penjualan barang Maison Glow
            </p>
        </div>

        <a href="{{ route('kasir.penjualan.index') }}"
           class="btn btn-outline-secondary px-4">
            Kembali
        </a>
    </div>

    <form action="{{ route('kasir.penjualan.store') }}"
          method="POST" id="formPenjualan">
        @csrf

        {{-- INFORMASI PENJUALAN --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white px-4 py-3">
                <h5 class="fw-bold mb-0">Informasi Penjualan</h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Petugas Kasir
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ $username }}"
                               readonly>

                        <div class="form-text">
                            Petugas mengikuti akun yang sedang login.
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Margin Penjualan
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ $margin ? number_format($margin->persen, 2, ',', '.') . '%' : 'Tidak tersedia' }}"
                               readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            PPN
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ number_format($persen_ppn, 2, ',', '.') }}%"
                               readonly>
                    </div>

                </div>

                @if (!$margin)
                    <div class="alert alert-warning mt-3 mb-0">
                        Penjualan belum dapat dilakukan karena sistem
                        memerlukan tepat satu margin penjualan aktif.
                    </div>
                @endif

            </div>
        </div>

        {{-- DAFTAR BARANG --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white px-4 py-3
                        d-flex justify-content-between align-items-center
                        flex-wrap gap-2">

                <h5 class="fw-bold mb-0">Barang yang Dijual</h5>

                <button type="button"
                        id="btnTambahBarang"
                        class="btn btn-primary btn-sm"
                        {{ !$margin || count($barang) === 0 ? 'disabled' : '' }}>
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Barang
                </button>

            </div>

            <div class="card-body p-4">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle penjualan-table">

                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th style="min-width: 240px;">Nama Barang</th>
                                <th style="min-width: 135px;">Harga Satuan</th>
                                <th style="width: 100px;">Stok</th>
                                <th style="min-width: 110px;">Jumlah</th>
                                <th style="min-width: 150px;">Subtotal</th>
                                <th style="width: 75px;" class="text-center">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody id="daftarBarang"></tbody>

                    </table>

                </div>

                <p class="small text-muted mb-0">
                    Harga jual dan stok diambil otomatis dari database.
                    Pilih barang dan masukkan jumlah yang ingin dibeli.
                </p>

                @if (count($barang) === 0)
                    <div class="alert alert-warning mt-3 mb-0">
                        Tidak ada barang dengan stok tersedia.
                    </div>
                @endif

            </div>

        </div>

        {{-- RINGKASAN PENJUALAN --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white px-4 py-3">
                <h5 class="fw-bold mb-0">Ringkasan Penjualan</h5>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-semibold" id="subtotalPenjualan">
                        Rp 0
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">
                        PPN ({{ number_format($persen_ppn, 2, ',', '.') }}%)
                    </span>

                    <span class="fw-semibold" id="totalPPN">
                        Rp 0
                    </span>
                </div>

                <hr class="my-3">

                <div class="d-flex justify-content-between align-items-center gap-3">
                    <span class="fw-bold">Total Penjualan</span>

                    <h4 class="text-primary fw-bold mb-0"
                        id="totalPenjualan">
                        Rp 0
                    </h4>
                </div>

            </div>
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('kasir.penjualan.index') }}"
               class="btn btn-outline-secondary px-4">
                Batal
            </a>

            <button type="submit"
                    id="btnSimpan"
                    class="btn btn-primary px-4"
                    {{ !$margin || count($barang) === 0 ? 'disabled' : '' }}>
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

    .penjualan-table {
        font-size: 14px;
    }

    .penjualan-table thead th {
        background: #f3f5f7;
        padding: 14px 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .penjualan-table tbody td {
        padding: 12px;
    }

    .penjualan-table .form-select,
    .penjualan-table .form-control {
        font-size: 14px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const barang = @json($barang);
    const detailLama = @json(old('detail', []));
    const persenPPN = @json((float) $persen_ppn);
    const marginTersedia = @json((bool) $margin);

    const daftarBarang = document.getElementById('daftarBarang');
    const btnTambah = document.getElementById('btnTambahBarang');
    const btnSimpan = document.getElementById('btnSimpan');
    const form = document.getElementById('formPenjualan');

    let nomorBaris = 0;

    const rupiah = (angka) => {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    };

    function tambahBaris(idTerpilih = '', jumlahAwal = 1) {

        const index = nomorBaris++;

        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td class="nomor-baris"></td>

            <td>
                <select name="detail[${index}][idbarang]"
                        class="form-select pilih-barang"
                        required>
                    <option value="">-- Pilih Barang --</option>
                </select>
            </td>

            <td class="harga-satuan text-nowrap">Rp 0</td>

            <td class="stok-barang">0</td>

            <td>
                <input type="number"
                       name="detail[${index}][jumlah]"
                       class="form-control input-jumlah"
                       min="1"
                       step="1"
                       value="${Number(jumlahAwal) || 1}"
                       required>
            </td>

            <td class="subtotal-barang fw-semibold text-nowrap">
                Rp 0
            </td>

            <td class="text-center">
                <button type="button"
                        class="btn btn-danger btn-sm hapus-barang">
                    <i class="bi bi-trash"></i>
                    Hapus
                </button>
            </td>
        `;

        const select = tr.querySelector('.pilih-barang');

        barang.forEach(function (item) {
            const option = document.createElement('option');

            option.value = item.idbarang;
            option.textContent = item.nama_barang;
            option.selected = String(item.idbarang) === String(idTerpilih);

            select.appendChild(option);
        });

        daftarBarang.appendChild(tr);

        hitungTotal();
    }

    function hitungTotal() {

        let subtotalSemua = 0;

        daftarBarang.querySelectorAll('tr').forEach(function (tr, index) {

            tr.querySelector('.nomor-baris').textContent = index + 1;

            const idbarang = tr.querySelector('.pilih-barang').value;
            const inputJumlah = tr.querySelector('.input-jumlah');

            const item = barang.find(
                b => String(b.idbarang) === String(idbarang)
            );

            const harga = item ? Number(item.harga_jual) : 0;
            const stok = item ? Number(item.stok) : 0;
            const jumlah = Math.max(0, Number(inputJumlah.value) || 0);

            inputJumlah.max = item ? stok : '';

            tr.querySelector('.harga-satuan').textContent = rupiah(harga);
            tr.querySelector('.stok-barang').textContent = stok;

            const subtotal = harga * jumlah;

            tr.querySelector('.subtotal-barang').textContent =
                rupiah(subtotal);

            subtotalSemua += subtotal;
        });

        const totalPPN = Math.round(subtotalSemua * persenPPN / 100);
        const total = subtotalSemua + totalPPN;

        document.getElementById('subtotalPenjualan').textContent =
            rupiah(subtotalSemua);

        document.getElementById('totalPPN').textContent =
            rupiah(totalPPN);

        document.getElementById('totalPenjualan').textContent =
            rupiah(total);
    }

    btnTambah.addEventListener('click', function () {
        tambahBaris();
    });

    daftarBarang.addEventListener('input', hitungTotal);
    daftarBarang.addEventListener('change', hitungTotal);

    daftarBarang.addEventListener('click', function (event) {

        const tombol = event.target.closest('.hapus-barang');

        if (!tombol) return;

        tombol.closest('tr').remove();

        hitungTotal();
    });

    form.addEventListener('submit', function (event) {

        const baris = daftarBarang.querySelectorAll('tr');
        const barangDipilih = new Set();

        if (!marginTersedia || baris.length === 0) {
            event.preventDefault();
            alert('Tambahkan barang sebelum menyimpan penjualan.');
            return;
        }

        for (const tr of baris) {

            const idbarang = tr.querySelector('.pilih-barang').value;
            const jumlah = Number(tr.querySelector('.input-jumlah').value);

            const item = barang.find(
                b => String(b.idbarang) === String(idbarang)
            );

            if (!item) {
                event.preventDefault();
                alert('Pilih barang terlebih dahulu.');
                return;
            }

            if (barangDipilih.has(idbarang)) {
                event.preventDefault();
                alert('Barang yang sama tidak boleh dipilih dua kali.');
                return;
            }

            barangDipilih.add(idbarang);

            if (!Number.isInteger(jumlah) ||
                jumlah < 1 ||
                jumlah > Number(item.stok)) {

                event.preventDefault();
                alert(
                    'Jumlah ' + item.nama_barang +
                    ' harus antara 1 sampai ' + item.stok + '.'
                );
                return;
            }
        }

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';
    });

    if (Array.isArray(detailLama) && detailLama.length > 0) {

        detailLama.forEach(function (item) {
            tambahBaris(item.idbarang, item.jumlah);
        });

    } else if (barang.length > 0 && marginTersedia) {

        tambahBaris();
    }

    hitungTotal();
});
</script>

@endsection
