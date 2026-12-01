<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    // menampilkan daftar vendor
    public function index()
    {
        $vendor = DB::select("
            SELECT *
            FROM v_vendor
            ORDER BY `Nomor Vendor` ASC
        ");

        return view('admin.vendor.index', [
            'vendor' => $vendor
        ]);
    }


    // menampilkan form tambah vendor
    public function create()
    {
        return view('admin.vendor.create');
    }


    // menyimpan vendor baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C'
        ]);

        // menambahkan vendor melalui stored procedure
        DB::statement(
            'CALL sp_tambah_vendor(?, ?)',
            [
                $data['nama_vendor'],
                $data['badan_hukum']
            ]
        );

        return redirect()
            ->route('admin.vendor.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }


    // menampilkan form edit vendor
    public function edit(int $id)
    {
        $vendor = DB::selectOne("
            SELECT *
            FROM v_vendor
            WHERE `Nomor Vendor` = ?
        ", [$id]);

        if (!$vendor) {
            abort(404, 'Vendor tidak ditemukan.');
        }

        return view('admin.vendor.edit', [
            'vendor' => $vendor
        ]);
    }


    // memperbarui data vendor
    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C',
            'status' => 'required|in:0,1'
        ]);

        // memastikan vendor masih tersedia
        $vendor = DB::selectOne("
            SELECT `Nomor Vendor`
            FROM v_vendor
            WHERE `Nomor Vendor` = ?
        ", [$id]);

        if (!$vendor) {
            abort(404, 'Vendor tidak ditemukan.');
        }

        // memperbarui vendor melalui stored procedure
        DB::statement(
            'CALL sp_update_vendor(?, ?, ?, ?)',
            [
                $id,
                $data['nama_vendor'],
                $data['badan_hukum'],
                $data['status']
            ]
        );

        return redirect()
            ->route('admin.vendor.index')
            ->with('success', 'Data vendor berhasil diperbarui.');
    }


    // menghapus vendor
    public function destroy(int $id)
    {
        // memastikan vendor tersedia
        $vendor = DB::selectOne("
            SELECT `Nomor Vendor`
            FROM v_vendor
            WHERE `Nomor Vendor` = ?
        ", [$id]);

        if (!$vendor) {
            abort(404, 'Vendor tidak ditemukan.');
        }

        // memeriksa apakah vendor memiliki riwayat pengadaan
        $pengadaan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM pengadaan
            WHERE idvendor = ?
        ", [$id]);

        // vendor yang memiliki riwayat pengadaan tidak boleh dihapus
        if ($pengadaan->total > 0) {
            return redirect()
                ->route('admin.vendor.index')
                ->with(
                    'error',
                    'Vendor tidak dapat dihapus karena sudah memiliki riwayat pengadaan. Silakan nonaktifkan melalui menu Edit.'
                );
        }

        // menghapus vendor melalui stored procedure
        DB::statement(
            'CALL sp_hapus_vendor(?)',
            [$id]
        );

        return redirect()
            ->route('admin.vendor.index')
            ->with('success', 'Vendor berhasil dihapus.');
    }
}
