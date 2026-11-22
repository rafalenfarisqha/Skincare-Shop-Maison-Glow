@extends('layouts.admin')

@section('title', 'Tambah Retur | Maison Glow')

@section('content')

<div class="container-fluid py-3">

    {{-- ========================================== --}}
    {{-- JUDUL HALAMAN --}}
    {{-- ========================================== --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-2">Tambah Retur Barang</h3>
        <p class="text-muted mb-0">
            Form pengembalian barang kepada vendor Maison Glow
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
    {{-- PILIH TRANSAKSI PENERIMAAN --}}
    {{-- ========================================== --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white px-4 py-3">
            <h5 class="fw-bold mb-0">
                Informasi Penerimaan
            </h5>
        </div>

        <div class="card-body p-4">

            <form method="GET"
                  action="{{ route('admin.retur.create') }}"
                  id="formPilihPenerimaan">

                <label class="form-label fw-semibold">
                    Transaksi Penerimaan
                </label>

                <select name="idpenerimaan"
                        class="form-select"
                        id="pilihPenerimaan"
                        required>

                    <option value="">
                        -- Pilih Penerimaan --
                    </option>

                    @foreach ($penerimaan as $item)
                        <option value="{{ $item->idpenerimaan }}"
                            @selected((string) $idpenerimaan === (string) $item->idpenerimaan)>

                            Penerimaan #{{ $item->idpenerimaan }}
                            - {{ $item->nama_vendor }}

                        </option>
                    @endforeach

                </select>

                <small class="text-muted">
                    Pilih transaksi penerimaan untuk menampilkan
                    daftar barang yang dapat diretur.
                </small>

            </form>

        </div>
    </div>

    {{-- ========================================== --}}
    {{-- FORM SIMPAN RETUR --}}
    {{-- ========================================== --}}
    @if ($idpenerimaan && count($barang) > 0)

        <form action="{{ route('admin.retur.store') }}"
              method="POST"
              id="formRetur">

            @csrf

            <input type="hidden"
                   name="idpenerimaan"
                   value="{{ $idpenerimaan }}">

            {{-- ========================================== --}}
            {{-- INFORMASI RETUR --}}
            {{-- ========================================== --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white px-4 py-3">
                    <h5 class="fw-bold mb-0">
                        Informasi Retur
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="row g-3">

                        {{-- NOMOR PENERIMAAN --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Nomor Penerimaan
                            </label>

                            <input type="text"
                                   class="form-control bg-light"
                                   value="#{{ $idpenerimaan }}"
                                   readonly>
                        </div>

                        {{-- PETUGAS OTOMATIS DARI SESSION --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Petugas Retur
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
            {{-- DETAIL BARANG RETUR --}}
            {{-- ========================================== --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white px-4 py-3">
                    <h5 class="fw-bold mb-0">
                        Detail Barang Retur
                    </h5>
                </div>

                <div class="card-body p-4">

                    <p class="text-muted mb-3">
                        Centang barang yang ingin diretur,
                        masukkan jumlah pengembalian,
                        dan tuliskan alasan retur.
                    </p>

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle retur-detail-table">

                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">Pilih</th>
                                    <th>Nama Barang</th>
                                    <th>Diterima</th>
                                    <th>Stok</th>
                                    <th>Jumlah Retur</th>
                                    <th>Harga Beli</th>
                                    <th>Subtotal</th>
                                    <th>Alasan Retur</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($barang as $index => $item)

                                    @php
                                        // Batas retur berdasarkan sisa retur
                                        // dan stok barang yang tersedia
                                        $batasRetur = max(0, min(
                                            (int) $item->sisa_bisa_retur,
                                            (int) $item->stok_sekarang
                                        ));

                                        // Mengambil input sebelumnya jika validasi gagal
                                        $detailLama = collect(old('detail', []))
                                            ->firstWhere(
                                                'iddetail_penerimaan',
                                                $item->iddetail_penerimaan
                                            );

                                        $terpilih = $detailLama !== null
                                            && $batasRetur > 0;
                                    @endphp

                                    <tr class="baris-retur"
                                        data-harga="{{ $item->harga_satuan_terima }}"
                                        data-batas="{{ $batasRetur }}">

                                        {{-- CHECKBOX PILIH BARANG --}}
                                        <td class="text-center">
                                            <input type="checkbox"
                                                   class="form-check-input pilih-barang"
                                                   @checked($terpilih)
                                                   @disabled($batasRetur == 0)>
                                        </td>

                                        {{-- NAMA BARANG --}}
                                        <td style="min-width:210px;">

                                            <span class="fw-semibold">
                                                {{ $item->nama_barang }}
                                            </span>

                                            <div class="small text-muted mt-1">
                                                Belum diretur:
                                                {{ $item->sisa_bisa_retur }}
                                            </div>

                                            <input type="hidden"
                                                   class="id-detail"
                                                   name="detail[{{ $index }}][iddetail_penerimaan]"
                                                   value="{{ $item->iddetail_penerimaan }}"
                                                   @disabled(!$terpilih)>
                                        </td>

                                        {{-- JUMLAH DITERIMA --}}
                                        <td>
                                            {{ $item->jumlah_terima }}
                                        </td>

                                        {{-- STOK TERSEDIA --}}
                                        <td>
                                            {{ $item->stok_sekarang }}
                                        </td>

                                        {{-- JUMLAH RETUR --}}
                                        <td style="min-width:125px;">

                                            <input type="number"
                                                   name="detail[{{ $index }}][jumlah]"
                                                   class="form-control jumlah-retur"
                                                   min="1"
                                                   max="{{ $batasRetur }}"
                                                   step="1"
                                                   value="{{ $detailLama['jumlah'] ?? 1 }}"
                                                   @disabled(!$terpilih)
                                                   required>

                                            <small class="text-muted">
                                                Maks. {{ $batasRetur }}
                                            </small>
                                        </td>

                                        {{-- HARGA BELI --}}
                                        <td class="text-nowrap">
                                            Rp {{ number_format($item->harga_satuan_terima, 0, ',', '.') }}
                                        </td>

                                        {{-- SUBTOTAL RETUR --}}
                                        <td class="text-nowrap fw-semibold subtotal-retur">
                                            Rp 0
                                        </td>

                                        {{-- ALASAN RETUR --}}
                                        <td style="min-width:230px;">

                                            <textarea
                                                name="detail[{{ $index }}][alasan]"
                                                class="form-control alasan-retur"
                                                rows="2"
                                                maxlength="200"
                                                placeholder="Contoh: Kemasan rusak"
                                                @disabled(!$terpilih)
                                                required>{{ $detailLama['alasan'] ?? '' }}</textarea>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <small class="text-muted">
                        Jumlah retur tidak boleh melebihi
                        sisa barang yang belum diretur
                        maupun stok yang tersedia.
                    </small>

                </div>
            </div>

            {{-- ========================================== --}}
            {{-- RINGKASAN RETUR --}}
            {{-- ========================================== --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white px-4 py-3">
                    <h5 class="fw-bold mb-0">
                        Ringkasan Retur
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <p class="text-muted mb-0">
                                Nilai retur dihitung berdasarkan
                                harga beli barang saat penerimaan.
                            </p>
                        </div>

                        <div class="col-md-6">

                            {{-- JENIS BARANG --}}
                            <div class="d-flex justify-content-between mb-3">
                                <span>Jenis Barang Diretur</span>
                                <strong id="jenisBarang">0</strong>
                            </div>

                            {{-- TOTAL UNIT --}}
                            <div class="d-flex justify-content-between mb-3">
                                <span>Total Unit Diretur</span>
                                <strong id="totalUnit">0</strong>
                            </div>

                            <hr>

                            {{-- ESTIMASI NILAI --}}
                            <div class="d-flex justify-content-between align-items-center">

                                <strong>Estimasi Nilai Retur</strong>

                                <h5 class="text-primary fw-bold mb-0"
                                    id="totalRetur">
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

                <a href="{{ route('admin.retur.index') }}"
                   class="btn btn-secondary px-4">
                    Kembali
                </a>

                <button type="submit"
                        class="btn btn-primary px-4"
                        id="btnSimpan"
                        disabled>
                    Simpan Retur
                </button>

            </div>

        </form>

    @elseif ($idpenerimaan)

        <div class="alert alert-warning">
            Tidak ada barang yang dapat diretur
            pada transaksi penerimaan ini.
        </div>

    @endif

</div>

<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .retur-detail-table {
        font-size: 14px;
    }

    .retur-detail-table thead th {
        background-color: #f3f5f7;
        font-weight: 700;
        padding: 14px 12px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .retur-detail-table tbody td {
        padding: 12px 10px;
        vertical-align: middle;
    }

    .retur-detail-table .form-control {
        font-size: 14px;
    }

    .baris-retur:has(.pilih-barang:checked) {
        background-color: #f6faff;
    }

    .form-control[readonly] {
        background-color: #f8f9fa;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pilihPenerimaan =
        document.getElementById('pilihPenerimaan');

    const formPilihPenerimaan =
        document.getElementById('formPilihPenerimaan');

    // ==========================================
    // SAAT PENERIMAAN DIPILIH
    // ==========================================
    pilihPenerimaan.addEventListener('change', function () {

        if (this.value !== '') {
            formPilihPenerimaan.submit();
        }
    });

    const formRetur =
        document.getElementById('formRetur');

    // Jika belum memilih penerimaan, form belum tersedia
    if (!formRetur) {
        return;
    }

    const barisRetur =
        document.querySelectorAll('.baris-retur');

    const btnSimpan =
        document.getElementById('btnSimpan');

    // ==========================================
    // FORMAT RUPIAH
    // ==========================================
    function rupiah(nilai) {
        return 'Rp ' + Number(nilai).toLocaleString('id-ID');
    }

    // ==========================================
    // MENGHITUNG RINGKASAN RETUR
    // ==========================================
    function hitungRetur() {

        let totalUnit = 0;
        let totalNilai = 0;
        let jenisBarang = 0;
        let valid = true;

        barisRetur.forEach(function (baris) {

            const checkbox =
                baris.querySelector('.pilih-barang');

            const idDetail =
                baris.querySelector('.id-detail');

            const jumlahInput =
                baris.querySelector('.jumlah-retur');

            const alasanInput =
                baris.querySelector('.alasan-retur');

            const subtotalText =
                baris.querySelector('.subtotal-retur');

            const dipilih = checkbox.checked;

            // Hanya barang yang dicentang dikirim
            idDetail.disabled = !dipilih;
            jumlahInput.disabled = !dipilih;
            alasanInput.disabled = !dipilih;

            if (!dipilih) {
                subtotalText.textContent = rupiah(0);
                return;
            }

            jenisBarang++;

            const harga = Number(baris.dataset.harga);
            const batas = Number(baris.dataset.batas);
            const jumlah = Number(jumlahInput.value);
            const alasan = alasanInput.value.trim();

            // Validasi jumlah, stok, dan alasan
            if (
                !Number.isInteger(jumlah) ||
                jumlah < 1 ||
                jumlah > batas ||
                alasan === ''
            ) {
                valid = false;
            }

            const subtotal =
                harga * (jumlah > 0 ? jumlah : 0);

            totalNilai += subtotal;
            totalUnit += jumlah > 0 ? jumlah : 0;

            subtotalText.textContent = rupiah(subtotal);
        });

        // Menampilkan jumlah jenis barang
        document.getElementById('jenisBarang').textContent =
            jenisBarang;

        // Menampilkan total unit
        document.getElementById('totalUnit').textContent =
            totalUnit;

        // Menampilkan estimasi nilai retur
        document.getElementById('totalRetur').textContent =
            rupiah(totalNilai);

        // Tombol aktif jika ada barang valid
        // Tidak lagi tergantung dropdown petugas
        btnSimpan.disabled =
            jenisBarang === 0 || !valid;
    }

    // ==========================================
    // PERUBAHAN INPUT RETUR
    // ==========================================
    formRetur.addEventListener('change', hitungRetur);
    formRetur.addEventListener('input', hitungRetur);

    // ==========================================
    // MENCEGAH SUBMIT DATA TIDAK VALID
    // ==========================================
    formRetur.addEventListener('submit', function (event) {

        hitungRetur();

        if (btnSimpan.disabled) {
            event.preventDefault();
            return;
        }

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';
    });

    // Perhitungan awal
    hitungRetur();

});
</script>

@endsection