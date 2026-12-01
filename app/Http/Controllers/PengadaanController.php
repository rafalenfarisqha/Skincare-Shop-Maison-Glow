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
        $iduser = (int) $request->session()->get('iduser');

        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // mengambil vendor aktif
        $vendor = DB::select("
            SELECT *
            FROM vendor
            WHERE status = 1
            ORDER BY nama_vendor ASC
        ");

        // mengambil barang aktif beserta harga beli dari master barang
        $barang = DB::select("
            SELECT
                vb.*,
                b.idbarang AS idbarang,
                b.nama AS nama_barang,
                b.harga AS harga_beli
            FROM v_barang vb
            JOIN barang b
                ON vb.`Nomor Barang` = b.idbarang
            WHERE b.status = 1
            ORDER BY b.nama ASC
        ");

        return view('admin.pengadaan.create', [
            'iduser' => $iduser,
            'username' => $request->session()->get('username'),
            'vendor' => $vendor,
            'barang' => $barang
        ]);
    }


    // menyimpan pengadaan baru beserta detail barang
    public function store(Request $request)
    {
        $iduser = (int) $request->session()->get('iduser');

        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // validasi data pengadaan
        $data = $request->validate([
            'idvendor' => 'required|integer|exists:vendor,idvendor',

            'detail_barang' => 'required|array|min:1',

            'detail_barang.*.idbarang' =>
                'required|integer|distinct|exists:barang,idbarang',

            'detail_barang.*.jumlah' =>
                'required|integer|min:1'
        ]);

        // mengambil tarif ppn dari konfigurasi
        $persen_ppn = config('maison.ppn_rate', 11);

        DB::transaction(function () use (
            $data,
            $iduser,
            $persen_ppn
        ) {

            // memastikan vendor masih aktif
            $vendor = DB::selectOne("
                SELECT idvendor
                FROM vendor
                WHERE idvendor = ?
                  AND status = 1
            ", [$data['idvendor']]);

            if (!$vendor) {
                throw ValidationException::withMessages([
                    'idvendor' =>
                        'Vendor tidak tersedia atau tidak aktif.'
                ]);
            }

            // mengunci dan memastikan barang masih aktif
            foreach ($data['detail_barang'] as $detail) {

                $barang = DB::selectOne("
                    SELECT idbarang
                    FROM barang
                    WHERE idbarang = ?
                      AND status = 1
                    FOR UPDATE
                ", [$detail['idbarang']]);

                if (!$barang) {
                    throw ValidationException::withMessages([
                        'detail_barang' =>
                            'Terdapat barang yang tidak tersedia atau tidak aktif.'
                    ]);
                }
            }

            // menyimpan header pengadaan melalui stored procedure
            $hasil = DB::select(
                'CALL sp_tambah_pengadaan(?, ?)',
                [
                    $iduser,
                    $data['idvendor']
                ]
            );

            // memeriksa ID pengadaan yang baru dibuat
            if (!isset($hasil[0]->idpengadaan)) {
                throw ValidationException::withMessages([
                    'detail_barang' =>
                        'Gagal membuat data pengadaan.'
                ]);
            }

            $idpengadaan = (int) $hasil[0]->idpengadaan;

            // menyimpan detail pengadaan melalui stored procedure
            foreach ($data['detail_barang'] as $detail) {

                $hasilDetail = DB::select(
                    'CALL sp_tambah_detail_pengadaan(?, ?, ?, ?)',
                    [
                        $idpengadaan,
                        $detail['idbarang'],
                        $detail['jumlah'],
                        $persen_ppn
                    ]
                );

                // membaca status dari stored procedure
                $status = $hasilDetail[0]->status ?? null;

                switch ($status) {

                    case 'BERHASIL':
                        break;

                    case 'PENGADAAN_TIDAK_DITEMUKAN':
                        throw ValidationException::withMessages([
                            'detail_barang' =>
                                'Data pengadaan tidak ditemukan.'
                        ]);

                    case 'BARANG_TIDAK_DITEMUKAN':
                        throw ValidationException::withMessages([
                            'detail_barang' =>
                                'Barang tidak ditemukan.'
                        ]);

                    case 'INPUT_TIDAK_VALID':
                        throw ValidationException::withMessages([
                            'detail_barang' =>
                                'Jumlah atau persentase PPN tidak valid.'
                        ]);

                    default:
                        throw ValidationException::withMessages([
                            'detail_barang' =>
                                'Gagal menyimpan detail pengadaan.'
                        ]);
                }
            }
        });

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', 'Data pengadaan berhasil ditambahkan.');
    }


    // menampilkan form edit pengadaan
    public function edit(int $id)
    {
        // mengambil pengadaan dari view
        $pengadaan = DB::selectOne("
            SELECT *
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (!$pengadaan) {
            abort(404, 'Data pengadaan tidak ditemukan.');
        }

        // memeriksa riwayat penerimaan
        $penerimaan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM penerimaan
            WHERE idpengadaan = ?
        ", [$id]);

        if ($penerimaan->total > 0) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->with(
                    'error',
                    'Pengadaan tidak dapat diedit karena sudah memiliki penerimaan.'
                );
        }

        // mengambil vendor aktif dan vendor yang sedang digunakan
        $vendor = DB::select("
            SELECT *
            FROM vendor
            WHERE status = 1
               OR idvendor = ?
            ORDER BY nama_vendor ASC
        ", [$pengadaan->idvendor]);

        // mengambil ringkasan dari view pengadaan
        $ringkasan = DB::selectOne("
            SELECT
                subtotal_nilai,
                ppn,
                total_nilai
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        return view('admin.pengadaan.edit', [
            'pengadaan' => $pengadaan,
            'vendor' => $vendor,
            'username' => $pengadaan->username,
            'ringkasan' => $ringkasan
        ]);
    }


    // memperbarui informasi pengadaan
    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:0,1',
            'idvendor' => 'required|integer|exists:vendor,idvendor'
        ]);

        // memastikan pengadaan tersedia
        $pengadaan = DB::selectOne("
            SELECT *
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (!$pengadaan) {
            abort(404, 'Data pengadaan tidak ditemukan.');
        }

        // pengadaan yang sudah diterima tidak boleh diubah
        $penerimaan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM penerimaan
            WHERE idpengadaan = ?
        ", [$id]);

        if ($penerimaan->total > 0) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->with(
                    'error',
                    'Pengadaan tidak dapat diperbarui karena sudah memiliki penerimaan.'
                );
        }

        // memastikan vendor aktif atau vendor lama tetap digunakan
        $vendor = DB::selectOne("
            SELECT idvendor
            FROM vendor
            WHERE idvendor = ?
              AND (
                  status = 1
                  OR idvendor = ?
              )
        ", [
            $data['idvendor'],
            $pengadaan->idvendor
        ]);

        if (!$vendor) {
            throw ValidationException::withMessages([
                'idvendor' => 'Vendor yang dipilih tidak aktif.'
            ]);
        }

        // mengambil ID petugas asli untuk dipertahankan
        $petugas = DB::selectOne("
            SELECT iduser
            FROM pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (!$petugas) {
            abort(404, 'Data pengadaan tidak ditemukan.');
        }

        // memperbarui pengadaan melalui stored procedure
        DB::statement(
            'CALL sp_update_pengadaan(?, ?, ?, ?)',
            [
                $id,
                $data['status'],
                $petugas->iduser,
                $data['idvendor']
            ]
        );

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', 'Data pengadaan berhasil diperbarui.');
    }


    // menghapus pengadaan
    public function destroy(int $id)
    {
        // memastikan pengadaan tersedia
        $pengadaan = DB::selectOne("
            SELECT idpengadaan
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (!$pengadaan) {
            abort(404, 'Data pengadaan tidak ditemukan.');
        }

        // memeriksa apakah pengadaan memiliki penerimaan
        $penerimaan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM penerimaan
            WHERE idpengadaan = ?
        ", [$id]);

        // pengadaan yang memiliki penerimaan tidak boleh dihapus
        if ($penerimaan->total > 0) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->with(
                    'error',
                    'Pengadaan tidak dapat dihapus karena sudah memiliki penerimaan.'
                );
        }

        // menghapus pengadaan melalui stored procedure
        DB::transaction(function () use ($id) {

            DB::statement(
                'CALL sp_hapus_pengadaan(?)',
                [$id]
            );

        });

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', 'Data pengadaan berhasil dihapus.');
    }
}
