<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    // menampilkan daftar satuan
    public function index()
    {
        $satuan = DB::select("
            SELECT *
            FROM v_satuan
            ORDER BY `Nomor Satuan` ASC
        ");

        return view('admin.satuan.index', [
            'satuan' => $satuan
        ]);
    }


    // menampilkan form tambah satuan
    public function create()
    {
        return view('admin.satuan.create');
    }


    // menyimpan satuan baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_satuan' => 'required|string|max:45'
        ]);

        // menambahkan satuan melalui stored procedure
        DB::statement(
            'CALL sp_tambah_satuan(?)',
            [$data['nama_satuan']]
        );

        return redirect()
            ->route('admin.satuan.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }


    // menampilkan form edit satuan
    public function edit(int $id)
    {
        $satuan = DB::selectOne("
            SELECT *
            FROM v_satuan
            WHERE `Nomor Satuan` = ?
        ", [$id]);

        if (!$satuan) {
            abort(404, 'Satuan tidak ditemukan.');
        }

        return view('admin.satuan.edit', [
            'satuan' => $satuan
        ]);
    }


    // memperbarui data satuan
    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status' => 'required|in:0,1'
        ]);

        // memastikan satuan masih tersedia
        $satuan = DB::selectOne("
            SELECT `Nomor Satuan`
            FROM v_satuan
            WHERE `Nomor Satuan` = ?
        ", [$id]);

        if (!$satuan) {
            abort(404, 'Satuan tidak ditemukan.');
        }

        // memperbarui satuan melalui stored procedure
        DB::statement(
            'CALL sp_update_satuan(?, ?, ?)',
            [
                $id,
                $data['nama_satuan'],
                $data['status']
            ]
        );

        return redirect()
            ->route('admin.satuan.index')
            ->with('success', 'Data satuan berhasil diperbarui.');
    }


    // menghapus satuan
    public function destroy(int $id)
    {
        // memastikan satuan tersedia
        $satuan = DB::selectOne("
            SELECT `Nomor Satuan`
            FROM v_satuan
            WHERE `Nomor Satuan` = ?
        ", [$id]);

        if (!$satuan) {
            abort(404, 'Satuan tidak ditemukan.');
        }

        // memeriksa apakah satuan digunakan oleh barang
        $barang = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM barang
            WHERE idsatuan = ?
        ", [$id]);

        // satuan yang digunakan barang tidak boleh dihapus
        if ($barang->total > 0) {
            return redirect()
                ->route('admin.satuan.index')
                ->with(
                    'error',
                    'Satuan tidak dapat dihapus karena masih digunakan oleh barang. Silakan nonaktifkan melalui menu Edit.'
                );
        }

        // menghapus satuan melalui stored procedure
        DB::statement(
            'CALL sp_hapus_satuan(?)',
            [$id]
        );

        return redirect()
            ->route('admin.satuan.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }
}
