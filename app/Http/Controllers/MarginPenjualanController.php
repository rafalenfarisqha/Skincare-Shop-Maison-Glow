<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class MarginPenjualanController extends Controller
{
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

    public function create()
    {
        return view('admin.margin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1'
        ]);

        $iduser = session('iduser');

        if (!$iduser) {
            return redirect()
                ->route('admin.margin.index')
                ->with('error', 'Sesi login tidak ditemukan. Silakan login kembali.');
        }

        DB::transaction(function () use ($data, $iduser) {
            $user = DB::selectOne("
                SELECT iduser
                FROM user
                WHERE iduser = ?
            ", [$iduser]);

            if (!$user) {
                throw ValidationException::withMessages([
                    'status' => 'User yang sedang login tidak ditemukan.'
                ]);
            }

            DB::select("
                SELECT idmargin_penjualan
                FROM margin_penjualan
                ORDER BY idmargin_penjualan
                FOR UPDATE
            ");

            if ((int) $data['status'] === 1) {
                DB::update("
                    UPDATE margin_penjualan
                    SET status = 0
                    WHERE status = 1
                ");
            }

            DB::insert("
                INSERT INTO margin_penjualan
                    (persen, status, iduser)
                VALUES (?, ?, ?)
            ", [
                $data['persen'],
                $data['status'],
                $iduser
            ]);
        });

        return redirect()
            ->route('admin.margin.index')
            ->with('success', 'Margin penjualan berhasil ditambahkan.');
    }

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

        return view('admin.margin.edit', [
            'margin' => $margin
        ]);
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1'
        ]);

        $iduser = session('iduser');

        if (!$iduser) {
            return redirect()
                ->route('admin.margin.index')
                ->with('error', 'Sesi login tidak ditemukan. Silakan login kembali.');
        }

        DB::transaction(function () use ($data, $id, $iduser) {
            $user = DB::selectOne("
                SELECT iduser
                FROM user
                WHERE iduser = ?
            ", [$iduser]);

            if (!$user) {
                throw ValidationException::withMessages([
                    'status' => 'User yang sedang login tidak ditemukan.'
                ]);
            }

            DB::select("
                SELECT idmargin_penjualan
                FROM margin_penjualan
                ORDER BY idmargin_penjualan
                FOR UPDATE
            ");

            $margin = DB::selectOne("
                SELECT idmargin_penjualan, persen, status
                FROM margin_penjualan
                WHERE idmargin_penjualan = ?
                FOR UPDATE
            ", [$id]);

            if (!$margin) {
                abort(404, 'Margin penjualan tidak ditemukan.');
            }

            $penjualan = DB::selectOne("
                SELECT COUNT(*) AS total
                FROM penjualan
                WHERE idmargin_penjualan = ?
            ", [$id]);

            if (
                (int) $penjualan->total > 0 &&
                (float) $margin->persen !== (float) $data['persen']
            ) {
                throw ValidationException::withMessages([
                    'persen' => 'Persentase margin yang sudah digunakan dalam transaksi penjualan tidak dapat diubah.'
                ]);
            }

            if ((int) $data['status'] === 1) {
                DB::update("
                    UPDATE margin_penjualan
                    SET status = 0
                    WHERE status = 1
                      AND idmargin_penjualan <> ?
                ", [$id]);
            } elseif ((int) $margin->status === 1) {
                throw ValidationException::withMessages([
                    'status' => 'Aktifkan margin pengganti terlebih dahulu sebelum menonaktifkan margin ini.'
                ]);
            }

            DB::update("
                UPDATE margin_penjualan
                SET persen = ?,
                    status = ?,
                    iduser = ?
                WHERE idmargin_penjualan = ?
            ", [
                $data['persen'],
                $data['status'],
                $iduser,
                $id
            ]);
        });

        return redirect()
            ->route('admin.margin.index')
            ->with('success', 'Margin penjualan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $margin = DB::selectOne("
                    SELECT idmargin_penjualan, status
                    FROM margin_penjualan
                    WHERE idmargin_penjualan = ?
                    FOR UPDATE
                ", [$id]);

                if (!$margin) {
                    abort(404, 'Margin penjualan tidak ditemukan.');
                }

                if ((int) $margin->status === 1) {
                    throw ValidationException::withMessages([
                        'margin' => 'Margin aktif tidak dapat dihapus. Aktifkan margin pengganti terlebih dahulu.'
                    ]);
                }

                $penjualan = DB::selectOne("
                    SELECT COUNT(*) AS total
                    FROM penjualan
                    WHERE idmargin_penjualan = ?
                ", [$id]);

                if ((int) $penjualan->total > 0) {
                    throw ValidationException::withMessages([
                        'margin' => 'Margin sudah digunakan dalam transaksi penjualan dan tidak dapat dihapus.'
                    ]);
                }

                DB::delete("
                    DELETE FROM margin_penjualan
                    WHERE idmargin_penjualan = ?
                      AND status = 0
                ", [$id]);
            });
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $message = 'Margin tidak dapat dihapus.';

            foreach ($errors as $messages) {
                if (isset($messages[0])) {
                    $message = $messages[0];
                    break;
                }
            }

            return redirect()
                ->route('admin.margin.index')
                ->with('error', $message);
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000') {
                return redirect()
                    ->route('admin.margin.index')
                    ->with('error', 'Margin masih digunakan oleh data lain.');
            }

            throw $e;
        }

        return redirect()
            ->route('admin.margin.index')
            ->with('success', 'Margin penjualan berhasil dihapus.');
    }
}
