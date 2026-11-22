<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    // Menampilkan daftar role
    public function index()
    {
        $role = DB::table('v_role')->get();

        return view('admin.role.index', compact('role'));
    }

    // Menampilkan form tambah role
    public function create()
    {
        return view('admin.role.create');
    }

    // Menyimpan role baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100',
        ]);

        DB::statement('CALL sp_tambah_role(?)', [
            $request->nama_role
        ]);

        return redirect()
            ->route('admin.role.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    // Menampilkan form edit role
    public function edit(int $id)
    {
        $role = DB::table('role')
            ->where('idrole', $id)
            ->first();

        if (!$role) {
            return redirect()
                ->route('admin.role.index')
                ->with('error', 'Data role tidak ditemukan.');
        }

        return view('admin.role.edit', compact('role'));
    }

    // Memperbarui data role
    public function update(Request $request, int $id)
    {
        $request->validate([
            'nama_role' => 'required|string|max:100',
        ]);

        DB::statement('CALL sp_update_role(?, ?)', [
            $id,
            $request->nama_role
        ]);

        return redirect()
            ->route('admin.role.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    // Menghapus data role
    public function destroy(int $id)
    {
        DB::statement('CALL sp_hapus_role(?)', [$id]);

        return redirect()
            ->route('admin.role.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
