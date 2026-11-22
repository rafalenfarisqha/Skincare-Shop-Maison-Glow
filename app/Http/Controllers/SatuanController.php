<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    // Menampilkan data satuan
    public function index()
    {
        // Mengambil data dari VIEW v_satuan diurutkan ascending berdasarkan Nomor Satuan
        $satuan = DB::select("
            SELECT *
            FROM v_satuan
            ORDER BY `Nomor Satuan` ASC
        ");

        return view('admin.satuan.index', [
            'satuan' => $satuan
        ]);
    }


    // Menampilkan form tambah satuan
    public function create()
    {
        return view('admin.satuan.create');
    }


    // Menyimpan satuan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45'
        ]);

        // Memanggil Stored Procedure tambah satuan
        DB::statement(
            'CALL sp_tambah_satuan(?)',
            [
                $request->nama_satuan
            ]
        );

        return redirect()
            ->route('admin.satuan.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }


    // Menampilkan form edit satuan
    public function edit(int $id)
    {
        // Mengambil satuan dari VIEW v_satuan
        $satuan = DB::selectOne("
            SELECT *
            FROM v_satuan
            WHERE `Nomor Satuan` = ?
        ", [$id]);

        if (!$satuan) {
            abort(404);
        }

        return view('admin.satuan.edit', [
            'satuan' => $satuan
        ]);
    }


    // Memperbarui data satuan
    public function update(Request $request, int $id)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status' => 'required|in:0,1'
        ]);

        // Memanggil Stored Procedure update satuan
        DB::statement(
            'CALL sp_update_satuan(?, ?, ?)',
            [
                $id,
                $request->nama_satuan,
                $request->status
            ]
        );

        return redirect()
            ->route('admin.satuan.index')
            ->with('success', 'Data satuan berhasil diperbarui.');
    }


    // Menghapus data satuan
    public function destroy(int $id)
    {
        // Memanggil Stored Procedure hapus satuan
        DB::statement(
            'CALL sp_hapus_satuan(?)',
            [$id]
        );

        return redirect()
            ->route('admin.satuan.index')
            ->with('success', 'Data satuan berhasil dihapus.');
    }
}
