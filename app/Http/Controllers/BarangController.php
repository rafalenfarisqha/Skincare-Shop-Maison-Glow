<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'semua');

        if (!in_array($status, ['semua', '1', '0'], true)) {
            $status = 'semua';
        }

        if ($status === 'semua') {
            $barang = DB::select("
                SELECT *
                FROM v_barang
                ORDER BY `Nomor Barang` ASC
            ");
        } else {
            $barang = DB::select("
                SELECT *
                FROM v_barang
                WHERE `Status` = ?
                ORDER BY `Nomor Barang` ASC
            ", [(int) $status]);
        }

        return view('admin.barang.index', [
            'barang' => $barang,
            'status' => $status
        ]);
    }

    public function create()
    {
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

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => 'required|in:F,T,R,M,S',
            'nama' => 'required|string|max:45',
            'harga' => 'required|integer|min:0',
            'idsatuan' => 'required|integer'
        ]);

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

        DB::insert("
            INSERT INTO barang (jenis, nama, harga, status, idsatuan)
            VALUES (?, ?, ?, 1, ?)
        ", [
            $data['jenis'],
            $data['nama'],
            $data['harga'],
            $data['idsatuan']
        ]);

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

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

        $hargaBeli = DB::selectOne("
            SELECT harga
            FROM barang
            WHERE idbarang = ?
        ", [$id]);

        $barang->harga_beli = $hargaBeli->harga;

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

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'jenis' => 'required|in:F,T,R,M,S',
            'nama' => 'required|string|max:45',
            'harga' => 'required|integer|min:0',
            'status' => 'required|in:0,1',
            'idsatuan' => 'required|integer'
        ]);

        $barang = DB::selectOne("
            SELECT `Nomor Barang`, `Nomor Satuan`
            FROM v_barang
            WHERE `Nomor Barang` = ?
        ", [$id]);

        if (!$barang) {
            abort(404, 'Barang tidak ditemukan.');
        }

        $satuan = DB::selectOne("
            SELECT `Nomor Satuan`, `Status Satuan`
            FROM v_satuan
            WHERE `Nomor Satuan` = ?
        ", [$data['idsatuan']]);

        if (
            !$satuan ||
            (
                $satuan->{'Status Satuan'} !== 'Aktif' &&
                (int) $data['idsatuan'] !== (int) $barang->{'Nomor Satuan'}
            )
        ) {
            throw ValidationException::withMessages([
                'idsatuan' => 'Satuan tidak tersedia atau tidak aktif.'
            ]);
        }

        DB::update("
            UPDATE barang
            SET jenis = ?,
                nama = ?,
                harga = ?,
                status = ?,
                idsatuan = ?
            WHERE idbarang = ?
        ", [
            $data['jenis'],
            $data['nama'],
            $data['harga'],
            $data['status'],
            $data['idsatuan'],
            $id
        ]);

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $barang = DB::selectOne("
            SELECT idbarang
            FROM barang
            WHERE idbarang = ?
        ", [$id]);

        if (!$barang) {
            abort(404, 'Barang tidak ditemukan.');
        }

        $riwayat = DB::selectOne("
            SELECT
                (SELECT COUNT(*) FROM detail_pengadaan WHERE idbarang = ?) +
                (SELECT COUNT(*) FROM detail_penerimaan WHERE idbarang = ?) +
                (SELECT COUNT(*) FROM detail_penjualan WHERE idbarang = ?) +
                (SELECT COUNT(*) FROM kartu_stok WHERE idbarang = ?)
                AS total
        ", [$id, $id, $id, $id]);

        if ($riwayat->total > 0) {
            return redirect()
                ->route('admin.barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi. Silakan nonaktifkan barang melalui menu Edit.');
        }

        try {
            $deleted = DB::delete("
                DELETE FROM barang
                WHERE idbarang = ?
            ", [$id]);

            if ($deleted === 0) {
                return redirect()
                    ->route('admin.barang.index')
                    ->with('error', 'Barang tidak ditemukan.');
            }
        } catch (QueryException $e) {
            if (in_array((string) $e->getCode(), ['23000', '23503'], true)) {
                return redirect()
                    ->route('admin.barang.index')
                    ->with('error', 'Barang tidak dapat dihapus karena masih digunakan oleh data lain. Silakan nonaktifkan barang.');
            }

            throw $e;
        }

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
