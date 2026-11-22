<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    // Menampilkan halaman data barang
    public function index()
    {
        // Mengambil data dari view v_barang lalu diurutkan ascending berdasarkan Nomor Barang
        $barang = DB::select("
            SELECT *
            FROM v_barang
            ORDER BY `Nomor Barang` ASC
        ");

        return view('admin.barang.index', [
            'barang' => $barang
        ]);
    }


    // Menampilkan form tambah barang
    public function create()
    {
        // Mengambil data satuan dari view v_satuan
        $satuan = collect(DB::select("
            SELECT *
            FROM v_satuan
        "))->where('Status Satuan', 'Aktif')->values();

        return view('admin.barang.create', [
            'satuan' => $satuan
        ]);
    }

    // Menyimpan data barang baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:F,T,R,M,S',
            'nama' => 'required|string|max:45',
            'harga' => 'required|integer|min:0',
            'idsatuan' => 'required|integer'
        ]);

        // Memanggil Stored Procedure tambah barang
        DB::statement(
            'CALL sp_tambah_barang(?, ?, ?, ?)',
            [
                $request->jenis,
                $request->nama,
                $request->harga,
                $request->idsatuan
            ]
        );

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }


    // Menampilkan form edit barang
    public function edit(int $id)
    {
        // Mengambil satu barang dari VIEW v_barang
        $barang = DB::selectOne("
            SELECT *
            FROM v_barang
            WHERE `Nomor Barang` = ?
        ", [$id]);

        if (!$barang) {
            abort(404);
        }

        // Mengambil data satuan dari VIEW v_satuan
        $satuan = collect(DB::select("
            SELECT *
            FROM v_satuan
        "))->where('Status Satuan', 'Aktif')->values();

        return view('admin.barang.edit', [
            'barang' => $barang,
            'satuan' => $satuan
        ]);
    }


    // Memperbarui data barang di database
    public function update(Request $request, int $id)
    {
        $request->validate([
            'jenis' => 'required|in:F,T,R,M,S',
            'nama' => 'required|string|max:45',
            'status' => 'required|in:0,1',
            'harga' => 'required|integer|min:0',
            'idsatuan' => 'required|integer'
        ]);

        // Memanggil Stored Procedure update barang
        DB::statement(
            'CALL sp_update_barang(?, ?, ?, ?, ?, ?)',
            [
                $id,
                $request->jenis,
                $request->nama,
                $request->status,
                $request->harga,
                $request->idsatuan
            ]
        );

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }


    // Menghapus data barang dari database
    public function destroy(int $id)
    {
        // Memanggil Stored Procedure hapus barang
        DB::statement(
            'CALL sp_hapus_barang(?)',
            [$id]
        );

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}
