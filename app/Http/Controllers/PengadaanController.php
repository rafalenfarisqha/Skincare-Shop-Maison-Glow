<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengadaanController extends Controller
{
    // menampilkan daftar pengadaan
    public function index()
    {
        // Mengambil daftar pengadaan dari View
        $pengadaan = DB::select("
            SELECT *
            FROM v_pengadaan
            ORDER BY idpengadaan DESC
        ");

        return view('admin.pengadaan.index', [
            'pengadaan' => $pengadaan
        ]);
    }

    // menampilkan form tambah pengadaan
    public function create(Request $request)
    {
        // Mengambil identitas Admin dari session login
        $iduser = (int) $request->session()->get('iduser');
        $username = $request->session()->get('username');

        // Memastikan pengguna memiliki role Admin
        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Mengambil vendor yang masih aktif
        $vendor = DB::select("
            SELECT *
            FROM vendor
            WHERE status = '1'
            ORDER BY nama_vendor ASC
        ");

        // Mengambil barang yang masih aktif
        $barang = DB::select("
            SELECT *
            FROM barang
            WHERE status = '1'
            ORDER BY nama ASC
        ");

        return view('admin.pengadaan.create', [
            'iduser' => $iduser,
            'username' => $username,
            'vendor' => $vendor,
            'barang' => $barang
        ]);
    }

    // menyimpan pengadaan baru beserta detailnya
    public function store(Request $request)
    {
        // Mengambil ID Admin dari session login
        $iduser = (int) $request->session()->get('iduser');

        // Memastikan pengguna memiliki role Admin
        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Validasi data pengadaan
        // ID petugas tidak lagi diambil dari form
        $request->validate([
            'idvendor' =>
                'required|integer|exists:vendor,idvendor',

            'detail_barang' =>
                'required|array|min:1',

            'detail_barang.*.idbarang' =>
                'required|integer|distinct|exists:barang,idbarang',

            'detail_barang.*.jumlah' =>
                'required|integer|min:1',

            'detail_barang.*.harga_satuan' =>
                'required|integer|min:0'
        ]);

        // Mengambil tarif PPN dari konfigurasi Laravel
        $persen_ppn = config('app.ppn_rate', 11);

        // Menyimpan header dan detail dalam satu transaksi
        DB::transaction(function () use (
            $request,
            $persen_ppn,
            $iduser
        ) {

            // Memastikan vendor masih aktif
            $hasilVendor = DB::select("
                SELECT idvendor
                FROM vendor
                WHERE idvendor = ?
                  AND status = '1'
            ", [
                $request->idvendor
            ]);

            if (empty($hasilVendor)) {
                throw ValidationException::withMessages([
                    'idvendor' =>
                        'Vendor tidak tersedia atau sudah tidak aktif.'
                ]);
            }

            // Memastikan seluruh barang masih aktif
            foreach ($request->detail_barang as $detail) {

                $hasilBarang = DB::select("
                    SELECT idbarang
                    FROM barang
                    WHERE idbarang = ?
                      AND status = '1'
                ", [
                    $detail['idbarang']
                ]);

                if (empty($hasilBarang)) {
                    throw ValidationException::withMessages([
                        'detail_barang' =>
                            'Terdapat barang yang sudah tidak aktif.'
                    ]);
                }
            }

            // ==========================================
            // MEMBUAT HEADER PENGADAAN MELALUI SP
            // ==========================================
            $hasil = DB::select(
                'CALL sp_tambah_pengadaan(?, ?)',
                [
                    $iduser,
                    $request->idvendor
                ]
            );

            // Mengambil ID pengadaan yang baru dibuat
            $idpengadaan = (int) $hasil[0]->idpengadaan;

            // Menyimpan detail pengadaan melalui SP untuk setiap barang
            foreach ($request->detail_barang as $detail) {

                DB::statement(
                    'CALL sp_tambah_detail_pengadaan(?, ?, ?, ?, ?)',
                    [
                        $idpengadaan,
                        $detail['idbarang'],
                        $detail['jumlah'],
                        $detail['harga_satuan'],
                        $persen_ppn
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.pengadaan.index')
            ->with(
                'success',
                'Data pengadaan berhasil ditambahkan.'
            );
    }

    // ==========================================
    // MENAMPILKAN FORM EDIT PENGADAAN
    // ==========================================
    public function edit(Request $request, int $id)
    {
        // Memastikan pengguna memiliki role Admin
        if (
            !$request->session()->has('iduser') ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Mengambil data asli pengadaan
        $hasil = DB::select("
            SELECT *
            FROM pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        $pengadaan = $hasil[0] ?? null;

        if (!$pengadaan) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->with(
                    'error',
                    'Data pengadaan tidak ditemukan.'
                );
        }

        // Mengambil vendor aktif dan vendor
        // yang sebelumnya digunakan
        $vendor = DB::select("
            SELECT *
            FROM vendor
            WHERE status = '1'
               OR idvendor = ?
            ORDER BY nama_vendor ASC
        ", [
            $pengadaan->idvendor
        ]);

        // Mengambil nilai pengadaan dari View
        $hasilRingkasan = DB::select("
            SELECT
                subtotal_nilai,
                ppn,
                total_nilai
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        $ringkasan = $hasilRingkasan[0] ?? (object) [
            'subtotal_nilai' => 0,
            'ppn' => 0,
            'total_nilai' => 0
        ];

        // Nama Admin yang sedang mengedit
        $username = $request->session()->get('username');

        return view('admin.pengadaan.edit', [
            'pengadaan' => $pengadaan,
            'vendor' => $vendor,
            'username' => $username,
            'ringkasan' => $ringkasan
        ]);
    }

    // ==========================================
    // MEMPERBARUI INFORMASI PENGADAAN
    // ==========================================
    public function update(Request $request, int $id)
    {
        // Memeriksa apakah pengguna adalah Admin
        $iduser = (int) $request->session()->get('iduser');

        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Validasi data yang dapat diubah
        $request->validate([
            'status' => 'required|in:0,1',

            'idvendor' =>
                'required|integer|exists:vendor,idvendor'
        ]);

        // Mengambil data pengadaan yang sudah tersimpan
        $hasil = DB::select("
            SELECT *
            FROM pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        $pengadaan = $hasil[0] ?? null;

        if (!$pengadaan) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->with(
                    'error',
                    'Data pengadaan tidak ditemukan.'
                );
        }

        // ==========================================
        // MEMPERBARUI PENGADAAN MELALUI SP
        // ==========================================
        // ID petugas asli dipertahankan.
        // Hanya status dan vendor yang diperbarui.

        DB::statement(
            'CALL sp_update_pengadaan(?, ?, ?, ?)',
            [
                $id,
                $request->status,
                (int) $pengadaan->iduser,
                $request->idvendor
            ]
        );

        return redirect()
            ->route('admin.pengadaan.index')
            ->with(
                'success',
                'Data pengadaan berhasil diperbarui.'
            );
    }

    // ==========================================
    // MENGHAPUS PENGADAAN
    // ==========================================
    public function destroy(Request $request, int $id)
    {
        // Memastikan pengguna memiliki role Admin
        if (
            !$request->session()->has('iduser') ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Memastikan data pengadaan tersedia
        $hasil = DB::select("
            SELECT idpengadaan
            FROM pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (empty($hasil)) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->with(
                    'error',
                    'Data pengadaan tidak ditemukan.'
                );
        }

        // Menghapus pengadaan menggunakan SP
        DB::statement(
            'CALL sp_hapus_pengadaan(?)',
            [$id]
        );

        return redirect()
            ->route('admin.pengadaan.index')
            ->with(
                'success',
                'Data pengadaan berhasil dihapus.'
            );
    }
}