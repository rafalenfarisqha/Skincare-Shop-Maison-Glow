@extends('layouts.app')

@section('title', 'Tambah Retur Barang')

@section('content')

<div class="container-fluid py-3">

    {{-- JUDUL HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-2">Tambah Retur Barang</h3>
            <p class="text-muted mb-0">
                Catat pengembalian barang kepada vendor Maison Glow
            </p>
        </div>

        <a href="{{ route('admin.retur.index') }}"
           class="btn btn-outline-secondary px-4">
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.retur.store') }}"
          method="POST"
          id="formRetur">

        @csrf

        {{-- INFORMASI RETUR --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white px-4 py-3">
                <h5 class="fw-bold mb-0">
                    Informasi Retur
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Penerimaan Barang
                            <span class="text-danger">*</span>
                        </label>

                        <select name="idpenerimaan"
                                id="idpenerimaan"
                                class="form-select @error('idpenerimaan') is-invalid @enderror"
                                required>

                            <option value="">
                                -- Pilih Penerimaan --
                            </option>

                            @foreach ($penerimaan as $item)
                                <option value="{{ $item->idpenerimaan }}"
                                    {{ old('idpenerimaan') == $item->idpenerimaan ? 'selected' : '' }}>
                                    #{{ $item->idpenerimaan }}
                                    - Pengadaan #{{ $item->idpengadaan }}
                                    - {{ $item->nama_vendor }}
                                </option>
                            @endforeach

                        </select>

                        @error('idpenerimaan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            Pilih penerimaan yang memiliki barang
                            yang masih dapat diretur.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Petugas Admin
                        </label>

                        <input type="text"
                               class="form-control"
                               value="{{ $username }}"
                               readonly>

                        <div class="form-text">
                            Petugas mengikuti akun yang sedang login.
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- DETAIL RETUR --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white px-4 py-3">
                <h5 class="fw-bold mb-0">
                    Barang yang Diretur
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle retur-table">

                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Pilih</th>
                                <th>Nama Barang</th>
                                <th>Jumlah Diterima</th>
                                <th>Sudah Diretur</th>
                                <th>Sisa Bisa Retur</th>
                                <th>Stok Sekarang</th>
                                <th>Jumlah Retur</th>
                                <th>Alasan Retur</th>
                            </tr>
                        </thead>

                        <tbody id="daftarBarang">

                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-4">
                                    Pilih penerimaan terlebih dahulu.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <p class="small text-muted mb-0">
                    Centang barang yang ingin dikembalikan.
                    Jumlah retur tidak boleh melebihi sisa
                    yang dapat diretur maupun stok tersedia.
                </p>

                @error('detail')
                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>
                @enderror

                @if ($errors->has('detail.*'))
                    <div class="text-danger small mt-2">
                        Periksa kembali jumlah dan alasan retur.
                    </div>
                @endif

            </div>
        </div>

        {{-- RINGKASAN RETUR --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white px-4 py-3">
                <h5 class="fw-bold mb-0">
                    Ringkasan Retur
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">
                        Jenis Barang Diretur
                    </span>

                    <span class="fw-semibold" id="jenisBarang">
                        0
                    </span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">
                        Total Jumlah Retur
                    </span>

                    <span class="fw-semibold" id="jumlahBarang">
                        0 pcs
                    </span>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">
                        Estimasi Nilai Retur
                    </span>

                    <h4 class="fw-bold text-primary mb-0"
                        id="totalRetur">
                        Rp 0
                    </h4>
                </div>

            </div>
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('admin.retur.index') }}"
               class="btn btn-outline-secondary px-4">
                Batal
            </a>

            <button type="submit"
                    class="btn btn-primary px-4"
                    id="btnSimpan"
                    disabled>
                Simpan Retur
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

    .retur-table {
        font-size: 14px;
    }

    .retur-table thead th {
        background-color: #f3f5f7;
        padding: 14px 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .retur-table tbody td {
        padding: 12px;
    }

    .retur-table .form-control {
        font-size: 14px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pilihanPenerimaan = document.getElementById('idpenerimaan');
    const daftarBarang = document.getElementById('daftarBarang');
    const form = document.getElementById('formRetur');
    const btnSimpan = document.getElementById('btnSimpan');

    const detailLama = @json(old('detail', []));
    const idPenerimaanLama = @json(old('idpenerimaan'));

    const urlTemplate = @json(
        route('admin.penerimaan.barang-retur', ['id' => '__ID__'])
    );

    const rupiah = angka =>
        'Rp ' + Math.round(angka).toLocaleString('id-ID');

    let dataBarang = [];

    function tampilPesan(pesan) {
        daftarBarang.innerHTML = '';

        const tr = document.createElement('tr');
        const td = document.createElement('td');

        td.colSpan = 8;
        td.className = 'text-center text-muted py-4';
        td.textContent = pesan;

        tr.appendChild(td);
        daftarBarang.appendChild(tr);
    }

    function hitungRingkasan() {
        let jenis = 0;
        let jumlah = 0;
        let total = 0;

        daftarBarang.querySelectorAll('tr[data-detail]')
            .forEach(function (tr) {

                const checkbox = tr.querySelector('.pilih-retur');
                const inputJumlah = tr.querySelector('.jumlah-retur');
                const inputAlasan = tr.querySelector('.alasan-retur');

                const dipilih = checkbox.checked;

                inputJumlah.disabled = !dipilih;
                inputAlasan.disabled = !dipilih;

                if (!dipilih) return;

                const nilaiJumlah = Number(inputJumlah.value) || 0;
                const harga = Number(tr.dataset.harga) || 0;

                jenis++;
                jumlah += nilaiJumlah;
                total += nilaiJumlah * harga;
            });

        document.getElementById('jenisBarang').textContent = jenis;
        document.getElementById('jumlahBarang').textContent =
            jumlah + ' pcs';
        document.getElementById('totalRetur').textContent =
            rupiah(total);

        btnSimpan.disabled = jenis === 0;
    }

    function tampilBarang(barang) {
        daftarBarang.innerHTML = '';

        if (!barang.length) {
            tampilPesan('Tidak ada barang yang dapat diretur.');
            hitungRingkasan();
            return;
        }

        const lama = Array.isArray(detailLama)
            ? detailLama
            : Object.values(detailLama || {});

        barang.forEach(function (item, index) {

            const sebelumnya = String(pilihanPenerimaan.value) ===
                String(idPenerimaanLama)
                ? lama.find(d =>
                    String(d.iddetail_penerimaan) ===
                    String(item.iddetail_penerimaan)
                )
                : null;

            const tr = document.createElement('tr');
            tr.dataset.detail = item.iddetail_penerimaan;
            tr.dataset.harga = Number(item.harga_satuan_terima) || 0;

            tr.innerHTML = `
                <td class="text-center">
                    <input type="checkbox"
                           class="form-check-input pilih-retur">
                </td>

                <td class="nama-barang fw-semibold"></td>
                <td class="jumlah-diterima"></td>
                <td class="sudah-retur"></td>
                <td class="sisa-retur"></td>
                <td class="stok-sekarang"></td>

                <td>
                    <input type="hidden"
                           class="id-detail"
                           disabled>

                    <input type="number"
                           class="form-control jumlah-retur"
                           min="1"
                           step="1"
                           value="1"
                           style="min-width: 100px;"
                           disabled>
                </td>

                <td>
                    <input type="text"
                           class="form-control alasan-retur"
                           placeholder="Contoh: Kemasan rusak"
                           maxlength="255"
                           style="min-width: 210px;"
                           disabled>
                </td>
            `;

            tr.querySelector('.nama-barang').textContent =
                item.nama_barang;

            tr.querySelector('.jumlah-diterima').textContent =
                item.jumlah_terima;

            tr.querySelector('.sudah-retur').textContent =
                item.jumlah_sudah_retur;

            tr.querySelector('.sisa-retur').textContent =
                item.sisa_bisa_retur;

            tr.querySelector('.stok-sekarang').textContent =
                item.stok_sekarang;

            const maxRetur = Math.min(
                Number(item.sisa_bisa_retur),
                Number(item.stok_sekarang)
            );

            const idDetail = tr.querySelector('.id-detail');
            const inputJumlah = tr.querySelector('.jumlah-retur');
            const inputAlasan = tr.querySelector('.alasan-retur');
            const checkbox = tr.querySelector('.pilih-retur');

            idDetail.name =
                `detail[${index}][iddetail_penerimaan]`;
            idDetail.value = item.iddetail_penerimaan;

            inputJumlah.name =
                `detail[${index}][jumlah_retur]`;
            inputJumlah.max = maxRetur;

            inputAlasan.name =
                `detail[${index}][alasan]`;

            if (sebelumnya) {
                checkbox.checked = true;
                inputJumlah.value = sebelumnya.jumlah_retur;
                inputAlasan.value = sebelumnya.alasan || '';
            }

            daftarBarang.appendChild(tr);
        });

        hitungRingkasan();
    }

    async function ambilBarang() {
        const id = pilihanPenerimaan.value;

        dataBarang = [];
        tampilPesan('Memuat barang...');
        hitungRingkasan();

        if (!id) {
            tampilPesan('Pilih penerimaan terlebih dahulu.');
            return;
        }

        btnSimpan.disabled = true;

        try {
            const url = urlTemplate.replace('__ID__', id);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data barang.');
            }

            const hasil = await response.json();

            if (pilihanPenerimaan.value !== id) return;

            dataBarang = hasil.filter(item =>
                Number(item.sisa_bisa_retur) > 0 &&
                Number(item.stok_sekarang) > 0
            );

            tampilBarang(dataBarang);

        } catch (error) {
            if (pilihanPenerimaan.value !== id) return;

            tampilPesan('Gagal memuat barang. Silakan coba lagi.');
            btnSimpan.disabled = true;
        }
    }

    pilihanPenerimaan.addEventListener('change', ambilBarang);

    daftarBarang.addEventListener('change', hitungRingkasan);
    daftarBarang.addEventListener('input', hitungRingkasan);

    form.addEventListener('submit', function (event) {

        const dipilih = daftarBarang.querySelectorAll(
            '.pilih-retur:checked'
        );

        if (dipilih.length === 0) {
            event.preventDefault();
            alert('Pilih minimal satu barang untuk diretur.');
            return;
        }

        const totalPerBarang = {};

        for (const checkbox of dipilih) {

            const tr = checkbox.closest('tr');
            const jumlah = Number(
                tr.querySelector('.jumlah-retur').value
            );
            const alasan = tr.querySelector('.alasan-retur').value.trim();

            const idDetail = tr.dataset.detail;

            const item = dataBarang.find(b =>
                String(b.iddetail_penerimaan) === String(idDetail)
            );

            const batas = Math.min(
                Number(item.sisa_bisa_retur),
                Number(item.stok_sekarang)
            );

            if (!Number.isInteger(jumlah) ||
                jumlah < 1 ||
                jumlah > batas) {

                event.preventDefault();
                alert('Jumlah retur tidak valid untuk ' +
                    item.nama_barang + '.');
                return;
            }

            if (!alasan) {
                event.preventDefault();
                alert('Alasan retur wajib diisi.');
                return;
            }

            const idbarang = String(item.idbarang);

            totalPerBarang[idbarang] =
                (totalPerBarang[idbarang] || 0) + jumlah;

            if (totalPerBarang[idbarang] >
                Number(item.stok_sekarang)) {

                event.preventDefault();
                alert(
                    'Total retur melebihi stok tersedia untuk ' +
                    item.nama_barang + '.'
                );
                return;
            }

            tr.querySelector('.id-detail').disabled = false;
        }

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';
    });

    if (pilihanPenerimaan.value) {
        ambilBarang();
    }
});
</script>

@endsection
