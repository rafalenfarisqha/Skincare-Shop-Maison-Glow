@extends('layouts.app')

@section('title', 'Tambah Penerimaan | Maison Glow')

@section('content')

<style>
    .form-penerimaan .card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .form-penerimaan .card-header {
        background: #fff;
        padding: 18px 20px;
        border-bottom: 1px solid #dee2e6;
    }

    .form-penerimaan .card-body {
        padding: 24px;
    }

    .form-penerimaan .form-label {
        font-weight: 600;
    }

    .form-penerimaan .table {
        font-size: 14px;
        vertical-align: middle;
    }

    .form-penerimaan .table thead th {
        background: #f8f9fa;
        color: #212529;
        font-weight: 600;
        white-space: nowrap;
    }

    .form-penerimaan .table th,
    .form-penerimaan .table td {
        padding: 12px;
    }

    .form-penerimaan .ringkasan {
        width: 100%;
        max-width: 100%;
        margin-left: 0;
    }

    .form-penerimaan .ringkasan-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 12px 0;
        font-size: 15px;
    }

    .form-penerimaan .ringkasan-item span:last-child {
        text-align: right;
        white-space: nowrap;
    }

    .form-penerimaan .ringkasan-total {
        border-top: 1px solid #dee2e6;
        padding-top: 15px;
        margin-top: 6px;
        font-size: 17px;
        font-weight: 700;
    }
</style>

<div class="container-fluid form-penerimaan">

    <div class="mb-4">
        <h3 class="fw-bold mb-2">Tambah Penerimaan</h3>
        <p class="text-muted mb-0">
            Catat barang yang diterima berdasarkan transaksi pengadaan
        </p>
    </div>

    <form action="{{ route('admin.penerimaan.store') }}"
          method="POST"
          id="formPenerimaan">

        @csrf

        <!-- Informasi Penerimaan -->
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="fw-semibold mb-0">
                    Informasi Penerimaan
                </h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label for="idpengadaan" class="form-label">
                            Pengadaan
                        </label>

                        <select name="idpengadaan"
                                id="idpengadaan"
                                class="form-select @error('idpengadaan') is-invalid @enderror"
                                required>

                            <option value="">
                                -- Pilih Pengadaan --
                            </option>

                            @foreach ($pengadaan as $item)
                                <option value="{{ $item->idpengadaan }}"
                                    {{ old('idpengadaan') == $item->idpengadaan ? 'selected' : '' }}>
                                    Pengadaan #{{ $item->idpengadaan }}
                                    - {{ $item->nama_vendor }}
                                </option>
                            @endforeach

                        </select>

                        @error('idpengadaan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            Hanya pengadaan aktif yang masih memiliki sisa barang.
                        </div>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Petugas Penerimaan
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

        <!-- Detail Barang Penerimaan -->
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="fw-semibold mb-0">
                    Detail Barang Penerimaan
                </h5>
            </div>

            <div class="card-body">

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Pilih barang yang benar-benar diterima,
                    kemudian isi jumlah penerimaannya.
                    Jumlah tidak boleh melebihi sisa pesanan.
                </div>

                <div id="pesanDetail" class="text-muted mb-3">
                    Pilih pengadaan terlebih dahulu untuk menampilkan barang.
                </div>

                <div class="table-responsive">

                    <table class="table table-bordered align-middle mb-0">

                        <thead>
                            <tr>
                                <th class="text-center" style="width: 65px;">
                                    Pilih
                                </th>
                                <th style="min-width: 210px;">
                                    Nama Barang
                                </th>
                                <th class="text-center">
                                    Dipesan
                                </th>
                                <th class="text-center">
                                    Sudah Diterima
                                </th>
                                <th class="text-center">
                                    Sisa
                                </th>
                                <th style="min-width: 150px;">
                                    Harga Satuan
                                </th>
                                <th style="min-width: 140px;">
                                    Jumlah Terima
                                </th>
                                <th style="min-width: 160px;">
                                    Subtotal
                                </th>
                            </tr>
                        </thead>

                        <tbody id="tabelDetail">
                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-4">
                                    Belum ada pengadaan yang dipilih.
                                </td>
                            </tr>
                        </tbody>

                    </table>

                </div>

                @error('detail')
                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>
                @enderror

                @error('detail.*')
                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>
                @enderror

            </div>

        </div>

        <!-- Ringkasan Penerimaan -->
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="fw-semibold mb-0">
                    Ringkasan Penerimaan
                </h5>
            </div>

            <div class="card-body">

                <div class="ringkasan">

                    <div class="ringkasan-item">
                        <span>Total Barang Diterima</span>
                        <span id="totalBarang">0</span>
                    </div>

                    <div class="ringkasan-item ringkasan-total">
                        <span>Total Nilai Penerimaan</span>
                        <span id="totalNilai">Rp 0</span>
                    </div>

                </div>

            </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex gap-2 flex-wrap">

            <button type="submit"
                    class="btn btn-primary"
                    id="btnSimpan">
                <i class="bi bi-check-circle me-1"></i>
                Simpan Penerimaan
            </button>

            <a href="{{ route('admin.penerimaan.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pengadaanSelect = document.getElementById('idpengadaan');
    const tabelDetail = document.getElementById('tabelDetail');
    const pesanDetail = document.getElementById('pesanDetail');
    const formPenerimaan = document.getElementById('formPenerimaan');
    const btnSimpan = document.getElementById('btnSimpan');

    const totalBarang = document.getElementById('totalBarang');
    const totalNilai = document.getElementById('totalNilai');

    const urlTemplate = @json(
        route('admin.pengadaan.detail-barang', ['id' => '__ID__'])
    );

    const oldDetail = @json(old('detail', []));
    const oldPengadaan = @json(old('idpengadaan', ''));

    let idPengadaanDimuat = '';
    let nomorPermintaan = 0;

    // Format mata uang rupiah
    function rupiah(nilai) {
        return 'Rp ' + Math.round(nilai).toLocaleString('id-ID');
    }

    // Membuat elemen dengan teks yang aman
    function buatElemen(tag, className, teks) {
        const elemen = document.createElement(tag);

        if (className) {
            elemen.className = className;
        }

        if (teks !== undefined) {
            elemen.textContent = teks;
        }

        return elemen;
    }

    // Menampilkan pesan pada tabel
    function tampilkanPesan(teks) {
        tabelDetail.replaceChildren();

        const baris = document.createElement('tr');

        const kolom = buatElemen(
            'td',
            'text-center text-muted py-4',
            teks
        );

        kolom.colSpan = 8;

        baris.appendChild(kolom);
        tabelDetail.appendChild(baris);
    }

    // Menghitung jumlah dan nilai penerimaan
    function hitungRingkasan() {
        let totalJumlah = 0;
        let totalHarga = 0;

        tabelDetail.querySelectorAll('.baris-detail').forEach(function (baris) {

            const checkbox = baris.querySelector('.pilih-detail');
            const jumlahInput = baris.querySelector('.jumlah-terima');
            const subtotalKolom = baris.querySelector('.subtotal-detail');

            const harga = Number(baris.dataset.harga);

            const jumlah = checkbox.checked
                ? Number(jumlahInput.value) || 0
                : 0;

            const subtotal = jumlah * harga;

            subtotalKolom.textContent = rupiah(subtotal);

            totalJumlah += jumlah;
            totalHarga += subtotal;
        });

        totalBarang.textContent = totalJumlah.toLocaleString('id-ID');
        totalNilai.textContent = rupiah(totalHarga);
    }

    // Memberikan nama input hanya pada barang yang dipilih
    function perbaruiNamaInput() {
        let index = 0;

        tabelDetail.querySelectorAll('.baris-detail').forEach(function (baris) {

            const checkbox = baris.querySelector('.pilih-detail');
            const jumlahInput = baris.querySelector('.jumlah-terima');

            const idBarangInput = baris.querySelector(
                'input[type="hidden"]'
            );

            if (checkbox.checked) {
                idBarangInput.name = `detail[${index}][idbarang]`;
                jumlahInput.name = `detail[${index}][jumlah_terima]`;
                index++;
            } else {
                idBarangInput.removeAttribute('name');
                jumlahInput.removeAttribute('name');
            }
        });
    }

    // Menampilkan barang berdasarkan pengadaan
    function tampilkanBarang(data) {
        tabelDetail.replaceChildren();

        const barangTersisa = data.filter(function (item) {
            return Number(item.sisa_terima) > 0;
        });

        if (barangTersisa.length === 0) {
            tampilkanPesan(
                'Semua barang pada pengadaan ini sudah diterima.'
            );

            pesanDetail.textContent =
                'Tidak ada sisa barang yang dapat diterima.';

            return;
        }

        barangTersisa.forEach(function (item) {

            const baris = document.createElement('tr');

            baris.className = 'baris-detail';
            baris.dataset.harga = item.harga_satuan;

            // Checkbox pilih barang
            const pilihKolom = buatElemen('td', 'text-center');
            const pilihInput = document.createElement('input');

            pilihInput.type = 'checkbox';
            pilihInput.className = 'form-check-input pilih-detail';

            pilihInput.setAttribute(
                'aria-label',
                'Pilih barang ' + item.nama_barang
            );

            pilihKolom.appendChild(pilihInput);

            // Nama barang
            const namaKolom = buatElemen(
                'td',
                '',
                item.nama_barang
            );

            // Jumlah dipesan
            const pesanKolom = buatElemen(
                'td',
                'text-center',
                Number(item.jumlah_pesan).toLocaleString('id-ID')
            );

            // Jumlah yang sudah diterima
            const sudahKolom = buatElemen(
                'td',
                'text-center',
                Number(item.jumlah_sudah_terima).toLocaleString('id-ID')
            );

            // Sisa penerimaan
            const sisaKolom = buatElemen(
                'td',
                'text-center fw-semibold',
                Number(item.sisa_terima).toLocaleString('id-ID')
            );

            // Harga satuan
            const hargaKolom = buatElemen(
                'td',
                'text-nowrap',
                rupiah(Number(item.harga_satuan))
            );

            // Input jumlah terima
            const jumlahKolom = buatElemen('td');

            const jumlahInput = document.createElement('input');

            jumlahInput.type = 'number';
            jumlahInput.className = 'form-control jumlah-terima';

            jumlahInput.min = '1';
            jumlahInput.max = String(item.sisa_terima);
            jumlahInput.step = '1';

            jumlahInput.disabled = true;
            jumlahInput.required = false;

            // Input ID barang
            const idBarangInput = document.createElement('input');

            idBarangInput.type = 'hidden';
            idBarangInput.value = item.idbarang;
            idBarangInput.disabled = true;

            jumlahKolom.appendChild(jumlahInput);
            jumlahKolom.appendChild(idBarangInput);

            // Subtotal barang
            const subtotalKolom = buatElemen(
                'td',
                'text-nowrap subtotal-detail',
                'Rp 0'
            );

            baris.appendChild(pilihKolom);
            baris.appendChild(namaKolom);
            baris.appendChild(pesanKolom);
            baris.appendChild(sudahKolom);
            baris.appendChild(sisaKolom);
            baris.appendChild(hargaKolom);
            baris.appendChild(jumlahKolom);
            baris.appendChild(subtotalKolom);

            tabelDetail.appendChild(baris);

            // Mengaktifkan input ketika barang dipilih
            pilihInput.addEventListener('change', function () {

                jumlahInput.disabled = !pilihInput.checked;
                idBarangInput.disabled = !pilihInput.checked;

                jumlahInput.required = pilihInput.checked;

                if (pilihInput.checked) {
                    if (!jumlahInput.value) {
                        jumlahInput.value = '1';
                    }
                } else {
                    jumlahInput.value = '';
                }

                perbaruiNamaInput();
                hitungRingkasan();
            });

            // Menghitung ulang subtotal ketika jumlah berubah
            jumlahInput.addEventListener('input', hitungRingkasan);

            // Mengembalikan input lama jika validasi gagal
            const dataLama = Object.values(oldDetail).find(function (lama) {
                return String(lama.idbarang) === String(item.idbarang);
            });

            if (
                dataLama &&
                String(pengadaanSelect.value) === String(oldPengadaan)
            ) {
                pilihInput.checked = true;
                jumlahInput.disabled = false;
                idBarangInput.disabled = false;
                jumlahInput.required = true;

                jumlahInput.value = dataLama.jumlah_terima || '';
            }
        });

        perbaruiNamaInput();
        hitungRingkasan();

        pesanDetail.textContent =
            'Pilih barang yang diterima dan masukkan jumlah penerimaannya.';
    }

    // Memuat detail pengadaan dari Controller
    async function muatDetail() {

        const idPengadaan = pengadaanSelect.value;
        const permintaanIni = ++nomorPermintaan;

        idPengadaanDimuat = '';

        totalBarang.textContent = '0';
        totalNilai.textContent = 'Rp 0';

        if (!idPengadaan) {
            tampilkanPesan('Belum ada pengadaan yang dipilih.');

            pesanDetail.textContent =
                'Pilih pengadaan terlebih dahulu.';

            return;
        }

        tampilkanPesan('Memuat detail barang...');

        pesanDetail.textContent =
            'Mengambil data barang dari pengadaan.';

        const url = urlTemplate.replace(
            '__ID__',
            encodeURIComponent(idPengadaan)
        );

        try {

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil detail pengadaan.');
            }

            const data = await response.json();

            // Mengabaikan respons yang sudah tidak relevan
            if (permintaanIni !== nomorPermintaan) {
                return;
            }

            idPengadaanDimuat = idPengadaan;

            tampilkanBarang(data);

        } catch (error) {

            if (permintaanIni !== nomorPermintaan) {
                return;
            }

            tampilkanPesan('Detail barang gagal dimuat.');

            pesanDetail.textContent =
                'Periksa koneksi atau coba pilih pengadaan kembali.';
        }
    }

    pengadaanSelect.addEventListener('change', muatDetail);

    // Validasi sebelum form dikirim
    formPenerimaan.addEventListener('submit', function (event) {

        const pilihan = tabelDetail.querySelectorAll(
            '.pilih-detail:checked'
        );

        if (
            !idPengadaanDimuat ||
            idPengadaanDimuat !== pengadaanSelect.value ||
            pilihan.length === 0
        ) {
            event.preventDefault();

            alert('Pilih minimal satu barang yang akan diterima.');
            return;
        }

        for (const checkbox of pilihan) {

            const baris = checkbox.closest('.baris-detail');
            const input = baris.querySelector('.jumlah-terima');

            const sisa = Number(input.max);
            const jumlah = Number(input.value);

            if (
                !Number.isInteger(jumlah) ||
                jumlah < 1 ||
                jumlah > sisa
            ) {
                event.preventDefault();

                alert(
                    'Jumlah penerimaan harus antara 1 dan ' +
                    sisa + ' untuk barang yang dipilih.'
                );

                input.focus();
                return;
            }
        }

        perbaruiNamaInput();

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';
    });

    // Memuat detail apabila form kembali dari validasi
    if (pengadaanSelect.value) {
        muatDetail();
    }
});
</script>

@endsection
