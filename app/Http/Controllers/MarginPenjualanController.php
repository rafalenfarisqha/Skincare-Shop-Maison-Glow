<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class MarginPenjualanController extends Controller
{
    // menampilkan daftar margin penjualan
    public function index()
    {
        $margin = DB::select("
            SELECT *
            FROM v_margin_penjualan
            ORDER BY `Nomor Margin Penjualan` ASC
        ");

        return view('admin.margin.index', [
            'margin' => $margin
        ]);
    }

    // menampilkan form tambah margin
    public function create()
    {
        $user = DB::select("
            SELECT *
            FROM v_user
            ORDER BY `Username` ASC
        ");

        return view('admin.margin.create', [
            'user' => $user
        ]);
    }

    // menyimpan margin baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'iduser' => 'required|integer|exists:user,iduser'
        ]);

        // memeriksa apakah sudah ada margin aktif
        $marginAktif = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM v_margin_penjualan
            WHERE `Status Margin` = 'Aktif'
        ");

        if ($marginAktif->total > 0) {
            return redirect()
                ->route('admin.margin.index')
                ->with(
                    'error',
                    'Masih terdapat margin aktif. Nonaktifkan margin sebelumnya sebelum menambahkan margin baru.'
                );
        }

        // menambahkan margin melalui stored procedure
        DB::statement(
            'CALL sp_tambah_margin_penjualan(?, ?)',
            [
                $data['persen'],
                $data['iduser']
            ]
        );

        return redirect()
            ->route('admin.margin.index')
            ->with('success', 'Margin penjualan berhasil ditambahkan.');
    }

    // menampilkan form edit margin
    public function edit(int $id)
    {
        $margin = DB::selectOne("
            SELECT *
            FROM v_margin_penjualan
            WHERE `Nomor Margin Penjualan` = ?
        ", [$id]);

        if (!$margin) {
            abort(404, 'Margin penjualan tidak ditemukan.');
        }

        $user = DB::select("
            SELECT *
            FROM v_user
            ORDER BY `Username` ASC
        ");

        return view('admin.margin.edit', [
            'margin' => $margin,
            'user' => $user
        ]);
    }

    // memperbarui margin penjualan
    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1',
            'iduser' => 'required|integer|exists:user,iduser'
        ]);

        // memastikan margin tersedia
        $margin = DB::selectOne("
            SELECT *
            FROM v_margin_penjualan
            WHERE `Nomor Margin Penjualan` = ?
        ", [$id]);

        if (!$margin) {
            abort(404, 'Margin penjualan tidak ditemukan.');
        }

        // mencegah lebih dari satu margin aktif
        if ((int) $data['status'] === 1) {
            $marginAktif = DB::selectOne("
                SELECT COUNT(*) AS total
                FROM v_margin_penjualan
                WHERE `Status Margin` = 'Aktif'
                  AND `Nomor Margin Penjualan` <> ?
            ", [$id]);

            if ($marginAktif->total > 0) {
                throw ValidationException::withMessages([
                    'status' => 'Masih ada margin lain yang aktif. Nonaktifkan margin tersebut terlebih dahulu.'
                ]);
            }
        }

        // memeriksa apakah margin sudah digunakan penjualan
        $penjualan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM v_penjualan
            WHERE idmargin_penjualan = ?
        ", [$id]);

        // mempertahankan persentase margin historis
        if (
            $penjualan->total > 0 &&
            (float) $data['persen'] !== (float) $margin->{'Persentase Margin'}
        ) {
            throw ValidationException::withMessages([
                'persen' => 'Persentase margin yang sudah digunakan dalam penjualan tidak dapat diubah. Nonaktifkan margin dan buat margin baru.'
            ]);
        }

        // memperbarui margin melalui stored procedure
        DB::statement(
            'CALL sp_update_margin_penjualan(?, ?, ?, ?)',
            [
                $id,
                $data['persen'],
                $data['status'],
                $data['iduser']
            ]
        );

        return redirect()
            ->route('admin.margin.index')
            ->with('success', 'Margin penjualan berhasil diperbarui.');
    }

    // menghapus margin penjualan
    public function destroy(int $id)
    {
        // memastikan margin tersedia
        $margin = DB::selectOne("
            SELECT `Nomor Margin Penjualan`
            FROM v_margin_penjualan
            WHERE `Nomor Margin Penjualan` = ?
        ", [$id]);

        if (!$margin) {
            abort(404, 'Margin penjualan tidak ditemukan.');
        }

        // memeriksa riwayat penjualan margin
        $penjualan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM v_penjualan
            WHERE idmargin_penjualan = ?
        ", [$id]);

        if ($penjualan->total > 0) {
            return redirect()
                ->route('admin.margin.index')
                ->with(
                    'error',
                    'Margin tidak dapat dihapus karena sudah digunakan dalam transaksi penjualan. Silakan nonaktifkan melalui menu Edit.'
                );
        }

        try {
            // menghapus margin melalui stored procedure
            DB::statement(
                'CALL sp_hapus_margin_penjualan(?)',
                [$id]
            );

            return redirect()
                ->route('admin.margin.index')
                ->with('success', 'Margin penjualan berhasil dihapus.');

        } catch (QueryException $e) {
            if (
                $e->getCode() === '45000' &&
                str_contains($e->getMessage(), 'MARGIN_DIGUNAKAN')
            ) {
                return redirect()
                    ->route('admin.margin.index')
                    ->with(
                        'error',
                        'Margin tidak dapat dihapus karena sudah digunakan dalam transaksi penjualan.'
                    );
            }

            throw $e;
        }
    }
}
