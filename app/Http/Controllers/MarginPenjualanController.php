<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    // Menampilkan data margin penjualan
    public function index()
    {
        $margin = DB::select("
            SELECT *
            FROM v_margin_penjualan
        ");

        return view('admin.margin.index', [
            'margin' => $margin
        ]);
    }

    // Menampilkan form tambah margin
    public function create()
    {
        $user = DB::table('user')->get();

        return view('admin.margin.create', [
            'user' => $user
        ]);
    }

    // Menyimpan data margin penjualan
    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'iduser' => 'required|integer|exists:user,iduser'
        ]);

        // Memanggil Stored Procedure tambah margin
        DB::statement(
            'CALL sp_tambah_margin_penjualan(?, ?)',
            [
                $request->persen,
                $request->iduser
            ]
        );

        return redirect()
            ->route('admin.margin.index')
            ->with('success', 'Data margin berhasil ditambahkan.');
    }

    // Menampilkan form edit margin
    public function edit(int $id)
    {
        $margin = DB::table('margin_penjualan')
            ->where('idmargin_penjualan', $id)
            ->first();

        $user = DB::table('user')->get();

        if (!$margin) {
            return redirect()
                ->route('admin.margin.index')
                ->with('error', 'Data margin tidak ditemukan.');
        }

        return view('admin.margin.edit', [
            'margin' => $margin,
            'user' => $user
        ]);
    }

    // Memperbarui data margin penjualan
    public function update(Request $request, int $id)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1',
            'iduser' => 'required|integer|exists:user,iduser'
        ]);

        // Memanggil Stored Procedure update margin
        DB::statement(
            'CALL sp_update_margin_penjualan(?, ?, ?, ?)',
            [
                $id,
                $request->persen,
                $request->status,
                $request->iduser
            ]
        );

        return redirect()
            ->route('admin.margin.index')
            ->with('success', 'Data margin berhasil diperbarui.');
    }

    // Menghapus data margin penjualan
    public function destroy(int $id)
    {
        // Memanggil Stored Procedure hapus margin
        DB::statement(
            'CALL sp_hapus_margin_penjualan(?)',
            [$id]
        );

        return redirect()
            ->route('admin.margin.index')
            ->with('success', 'Data margin berhasil dihapus.');
    }
}
