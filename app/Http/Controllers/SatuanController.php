<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class SatuanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'semua');

        if (!in_array($status, ['semua', '1', '0'], true)) {
            $status = 'semua';
        }

        if ($status === 'semua') {
            $satuan = DB::select("
                SELECT *
                FROM v_satuan
                ORDER BY `Nomor Satuan` ASC
            ");
        } else {
            $satuan = DB::select("
                SELECT vs.*
                FROM v_satuan vs
                JOIN satuan s
                    ON vs.`Nomor Satuan` = s.idsatuan
                WHERE s.status = ?
                ORDER BY vs.`Nomor Satuan` ASC
            ", [$status]);
        }

        return view('admin.satuan.index', [
            'satuan' => $satuan,
            'status' => $status
        ]);
    }

    public function create()
    {
        return view('admin.satuan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_satuan' => 'required|string|max:45'
        ]);

        DB::insert("
            INSERT INTO satuan (nama_satuan, status)
            VALUES (?, 1)
        ", [
            $data['nama_satuan']
        ]);

        return redirect()
            ->route('admin.satuan.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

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

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status' => 'required|in:0,1'
        ]);

        $satuan = DB::selectOne("
            SELECT idsatuan
            FROM satuan
            WHERE idsatuan = ?
        ", [$id]);

        if (!$satuan) {
            abort(404, 'Satuan tidak ditemukan.');
        }

        DB::update("
            UPDATE satuan
            SET nama_satuan = ?,
                status = ?
            WHERE idsatuan = ?
        ", [
            $data['nama_satuan'],
            $data['status'],
            $id
        ]);

        return redirect()
            ->route('admin.satuan.index')
            ->with('success', 'Data satuan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $satuan = DB::selectOne("
            SELECT idsatuan
            FROM satuan
            WHERE idsatuan = ?
        ", [$id]);

        if (!$satuan) {
            abort(404, 'Satuan tidak ditemukan.');
        }

        $barang = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM barang
            WHERE idsatuan = ?
        ", [$id]);

        if ($barang->total > 0) {
            return redirect()
                ->route('admin.satuan.index')
                ->with(
                    'error',
                    'Satuan tidak dapat dihapus karena masih digunakan oleh barang. Silakan nonaktifkan melalui menu Edit.'
                );
        }

        try {
            $deleted = DB::delete("
                DELETE FROM satuan
                WHERE idsatuan = ?
            ", [$id]);

            if ($deleted === 0) {
                return redirect()
                    ->route('admin.satuan.index')
                    ->with('error', 'Satuan tidak ditemukan.');
            }

        } catch (QueryException $e) {

            if ((string) $e->getCode() === '23000') {
                return redirect()
                    ->route('admin.satuan.index')
                    ->with(
                        'error',
                        'Satuan tidak dapat dihapus karena masih digunakan oleh data lain.'
                    );
            }

            throw $e;
        }

        return redirect()
            ->route('admin.satuan.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }
}
