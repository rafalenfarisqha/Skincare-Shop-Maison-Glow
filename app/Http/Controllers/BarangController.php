<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class BarangController extends Controller
{
    // menampilkan daftar barang
    public function index()
    {
        $barang = DB::select("
            SELECT *
            FROM v_barang
            ORDER BY `Nomor Barang` ASC
        ");

        return view('admin.barang.index', [
            'barang' => $barang
        ]);
    }


    // menampilkan form tambah barang
    public function create()
    {
        // mengambil satuan yang aktif
        $satuan = DB::select("
            SELECT *
            FROM v_satuan
            WHERE `Status Satuan` = 'Aktif'
            ORDER BY `Nama Satuan` ASC
        ");

        return view('admin.barang.create', [
            'satuan' => $satuan
        ]);
    }


    // menyimpan barang baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => 'required|in:F,T,R,M,S',
            'nama' => 'required|string|max:45',
            'harga' => 'required|integer|min:0',
            'idsatuan' => 'required|integer'
        ]);

        // memeriksa satuan aktif
        $satuan = DB::selectOne("
            SELECT `Nomor Satuan`
            FROM v_satuan
            WHERE `Nomor Satuan` = ?
              AND `Status Satuan` = 'Aktif'
        ", [$data['idsatuan']]);

        if (!$satuan) {
            throw ValidationException::withMessages([
                'idsatuan' => 'Satuan tidak tersedia atau tidak aktif.'
            ]);
        }

        // menambahkan barang melalui stored procedure
        DB::statement(
            'CALL sp_tambah_barang(?, ?, ?, ?)',
            [
                $data['jenis'],
                $data['nama'],
                $data['harga'],
                $data['idsatuan']
            ]
        );

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }


    // menampilkan form edit barang
    public function edit(int $id)
    {
        $barang = DB::selectOne("
            SELECT *
            FROM v_barang
            WHERE `Nomor Barang` = ?
        ", [$id]);

        if (!$barang) {
            abort(404, 'Barang tidak ditemukan.');
        }

        // mengambil harga beli dari master barang
        $hargaBeli = DB::selectOne("
            SELECT harga
            FROM barang
            WHERE idbarang = ?
        ", [$id]);

        if (!$hargaBeli) {
            abort(404, 'Data harga barang tidak ditemukan.');
        }

        $barang->harga_beli = $hargaBeli->harga;

        // mengambil satuan aktif dan satuan milik barang
        $satuan = DB::select("
            SELECT *
            FROM v_satuan
            WHERE `Status Satuan` = 'Aktif'
               OR `Nomor Satuan` = ?
            ORDER BY `Nama Satuan` ASC
        ", [$barang->{'Nomor Satuan'}]);

        return view('admin.barang.edit', [
            'barang' => $barang,
            'satuan' => $satuan
        ]);
    }


    // memperbarui data barang
    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'jenis' => 'required|in:F,T,R,M,S',
            'nama' => 'required|string|max:45',
            'harga' => 'required|integer|min:0',
            'status' => 'required|in:0,1',
            'idsatuan' => 'required|integer'
        ]);

        // memastikan barang masih ada
        $barang = DB::selectOne("
            SELECT
                `Nomor Barang`,
                `Nomor Satuan`
            FROM v_barang
            WHERE `Nomor Barang` = ?
        ", [$id]);

        if (!$barang) {
            abort(404, 'Barang tidak ditemukan.');
        }

        // memeriksa satuan yang dipilih
        $satuan = DB::selectOne("
            SELECT
                `Nomor Satuan`,
                `Status Satuan`
            FROM v_satuan
            WHERE `Nomor Satuan` = ?
        ", [$data['idsatuan']]);

        if (
            !$satuan ||
            (
                $satuan->{'Status Satuan'} !== 'Aktif' &&
                (int) $data['idsatuan'] !==
                (int) $barang->{'Nomor Satuan'}
            )
        ) {
            throw ValidationException::withMessages([
                'idsatuan' => 'Satuan tidak tersedia atau tidak aktif.'
            ]);
        }

        // memperbarui barang melalui stored procedure
        DB::statement(
            'CALL sp_update_barang(?, ?, ?, ?, ?, ?)',
            [
                $id,
                $data['jenis'],
                $data['nama'],
                $data['harga'],
                $data['status'],
                $data['idsatuan']
            ]
        );

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }


    // menghapus data barang
    public function destroy(int $id)
    {
        // memeriksa apakah barang tersedia
        $barang = DB::selectOne("
            SELECT `Nomor Barang`
            FROM v_barang
            WHERE `Nomor Barang` = ?
        ", [$id]);

        if (!$barang) {
            abort(404, 'Barang tidak ditemukan.');
        }

        // memeriksa riwayat transaksi barang
        $riwayat = DB::selectOne("
            SELECT
                (
                    SELECT COUNT(*)
                    FROM detail_pengadaan
                    WHERE idbarang = ?
                ) +
                (
                    SELECT COUNT(*)
                    FROM detail_penerimaan
                    WHERE idbarang = ?
                ) +
                (
                    SELECT COUNT(*)
                    FROM detail_penjualan
                    WHERE idbarang = ?
                ) +
                (
                    SELECT COUNT(*)
                    FROM kartu_stok
                    WHERE idbarang = ?
                ) AS total
        ", [$id, $id, $id, $id]);

        // menolak penghapusan barang yang pernah digunakan
        if ($riwayat->total > 0) {
            return redirect()
                ->route('admin.barang.index')
                ->with(
                    'error',
                    'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi. Silakan nonaktifkan melalui menu Edit.'
                );
        }

        try {
            // menghapus barang melalui stored procedure
            DB::statement(
                'CALL sp_hapus_barang(?)',
                [$id]
            );

            return redirect()
                ->route('admin.barang.index')
                ->with('success', 'Barang berhasil dihapus.');

        } catch (QueryException $e) {

            // menangani penolakan dari stored procedure
            if (
                str_contains($e->getMessage(), 'BARANG_DIGUNAKAN')
            ) {
                return redirect()
                    ->route('admin.barang.index')
                    ->with(
                        'error',
                        'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi. Silakan nonaktifkan melalui menu Edit.'
                    );
            }

            throw $e;
        }
    }
}
