<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    // Menampilkan data vendor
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

    // Menampilkan form tambah vendor
    public function create()
    {
        return view('admin.vendor.create');
    }

    // Menyimpan vendor baru menggunakan SP
    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C'
        ]);

        DB::statement(
            'CALL sp_tambah_vendor(?, ?)',
            [
                $request->nama_vendor,
                $request->badan_hukum
            ]
        );

        return redirect()
            ->route('admin.vendor.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    // Menampilkan form edit vendor
    public function edit(int $id)
    {
        $vendor = DB::selectOne("
            SELECT *
            FROM v_vendor
            WHERE `Nomor Vendor` = ?
        ", [$id]);

        if (!$vendor) {
            abort(404);
        }

        return view('admin.vendor.edit', [
            'vendor' => $vendor
        ]);
    }

    // Memperbarui vendor menggunakan SP
    public function update(Request $request, int $id)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C',
            'status' => 'required|in:0,1'
        ]);

        DB::statement(
            'CALL sp_update_vendor(?, ?, ?, ?)',
            [
                $id,
                $request->nama_vendor,
                $request->badan_hukum,
                $request->status
            ]
        );

        return redirect()
            ->route('admin.vendor.index')
            ->with('success', 'Data vendor berhasil diperbarui.');
    }

    // Menghapus vendor menggunakan SP
    public function destroy(int $id)
    {
        DB::statement(
            'CALL sp_hapus_vendor(?)',
            [$id]
        );

        return redirect()
            ->route('admin.vendor.index')
            ->with('success', 'Vendor berhasil dihapus.');
    }
}
