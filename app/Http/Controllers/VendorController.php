<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'semua');

        if (!in_array($status, ['semua', '1', '0'], true)) {
            $status = 'semua';
        }

        if ($status === 'semua') {

            $vendor = DB::select("
                SELECT *
                FROM v_vendor
                ORDER BY `Nomor Vendor` ASC
            ");

        } else {

            $statusLabel = $status === '1'
                ? 'Aktif'
                : 'Tidak Aktif';

            $vendor = DB::select("
                SELECT *
                FROM v_vendor
                WHERE `Status Vendor` = ?
                ORDER BY `Nomor Vendor` ASC
            ", [$statusLabel]);

        }

        return view('admin.vendor.index', [
            'vendor' => $vendor,
            'status' => $status
        ]);
    }

    public function create()
    {
        return view('admin.vendor.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C'
        ]);

        DB::insert("
            INSERT INTO vendor (
                nama_vendor,
                badan_hukum,
                status
            )
            VALUES (?, ?, '1')
        ", [
            $data['nama_vendor'],
            $data['badan_hukum']
        ]);

        return redirect()
            ->route('admin.vendor.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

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

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C',
            'status' => 'required|in:0,1'
        ]);

        $vendor = DB::selectOne("
            SELECT idvendor
            FROM vendor
            WHERE idvendor = ?
        ", [$id]);

        if (!$vendor) {
            abort(404, 'Vendor tidak ditemukan.');
        }

        DB::update("
            UPDATE vendor
            SET nama_vendor = ?,
                badan_hukum = ?,
                status = ?
            WHERE idvendor = ?
        ", [
            $data['nama_vendor'],
            $data['badan_hukum'],
            $data['status'],
            $id
        ]);

        return redirect()
            ->route('admin.vendor.index')
            ->with('success', 'Data vendor berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $vendor = DB::selectOne("
            SELECT idvendor
            FROM vendor
            WHERE idvendor = ?
        ", [$id]);

        if (!$vendor) {
            abort(404, 'Vendor tidak ditemukan.');
        }

        $pengadaan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM pengadaan
            WHERE idvendor = ?
        ", [$id]);

        if ($pengadaan->total > 0) {
            return redirect()
                ->route('admin.vendor.index')
                ->with(
                    'error',
                    'Vendor tidak dapat dihapus karena sudah memiliki riwayat pengadaan. Silakan nonaktifkan melalui menu Edit.'
                );
        }

        try {
            $deleted = DB::delete("
                DELETE FROM vendor
                WHERE idvendor = ?
            ", [$id]);

            if ($deleted === 0) {
                return redirect()
                    ->route('admin.vendor.index')
                    ->with('error', 'Vendor tidak ditemukan.');
            }

        } catch (QueryException $e) {

            if ((string) $e->getCode() === '23000') {
                return redirect()
                    ->route('admin.vendor.index')
                    ->with(
                        'error',
                        'Vendor tidak dapat dihapus karena masih digunakan oleh data lain.'
                    );
            }

            throw $e;
        }

        return redirect()
            ->route('admin.vendor.index')
            ->with('success', 'Vendor berhasil dihapus.');
    }
}
