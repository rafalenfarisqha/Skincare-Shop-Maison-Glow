<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturController extends Controller
{
    // Menampilkan daftar retur
    public function index(Request $request)
    {
        if ((int) $request->session()->get('idrole') !== 1) {
            abort(403, 'Akses khusus Admin.');
        }

        $retur = DB::select("
            SELECT *
            FROM v_retur
            ORDER BY idretur DESC
        ");

        return view('admin.retur.index', [
            'retur' => $retur
        ]);
    }

    public function create(Request $request)
    {
        if ((int) $request->session()->get('idrole') !== 1) {
            abort(403, 'Akses khusus Admin.');
        }

        $penerimaan = DB::select("
            SELECT DISTINCT
                p.idpenerimaan,
                p.idpengadaan,
                p.nama_vendor
            FROM v_penerimaan p
            JOIN v_barang_retur b
                ON p.idpenerimaan = b.idpenerimaan
            WHERE b.sisa_bisa_retur > 0
            AND b.stok_sekarang > 0
            ORDER BY p.idpenerimaan DESC
        ");

        return view('admin.retur.create', [
            'penerimaan' => $penerimaan,
            'username' => $request->session()->get('username')
        ]);
    }

    // Mengambil barang berdasarkan penerimaan
    public function getBarang(Request $request, int $id)
    {
        if ((int) $request->session()->get('idrole') !== 1) {
            abort(403, 'Akses khusus Admin.');
        }

        $barang = DB::select("
            SELECT *
            FROM v_barang_retur
            WHERE idpenerimaan = ?
              AND sisa_bisa_retur > 0
            ORDER BY iddetail_penerimaan ASC
        ", [$id]);

        return response()->json($barang);
    }

    // Menyimpan transaksi retur
    public function store(Request $request)
    {
        $idrole = (int) $request->session()->get('idrole');
        $iduser = (int) $request->session()->get('iduser');

        if ($idrole !== 1 || !$iduser) {
            abort(403, 'Akses khusus Admin.');
        }

        $data = $request->validate([
            'idpenerimaan' =>
                'required|integer|exists:penerimaan,idpenerimaan',

            'detail' =>
                'required|array|min:1',

            'detail.*.iddetail_penerimaan' =>
                'required|integer|distinct|exists:detail_penerimaan,iddetail_penerimaan',

            'detail.*.jumlah_retur' =>
                'required|integer|min:1',

            'detail.*.alasan' =>
                'required|string|max:255'
        ]);

        DB::transaction(function () use ($data, $iduser) {

            // Mengunci transaksi penerimaan
            $header = DB::select("
                SELECT idpenerimaan
                FROM penerimaan
                WHERE idpenerimaan = ?
                FOR UPDATE
            ", [$data['idpenerimaan']]);

            if (empty($header)) {
                throw ValidationException::withMessages([
                    'idpenerimaan' =>
                        'Data penerimaan tidak ditemukan.'
                ]);
            }

            $detailValid = [];

            // Mengunci barang secara berurutan
            $idBarang = array_map(
                'intval',
                array_column(
                    $data['detail'],
                    'iddetail_penerimaan'
                )
            );

            sort($idBarang);

            $placeholder = implode(
                ',',
                array_fill(0, count($idBarang), '?')
            );

            $barangDetail = DB::select("
                SELECT iddetail_penerimaan, idbarang
                FROM detail_penerimaan
                WHERE iddetail_penerimaan IN ($placeholder)
                  AND idpenerimaan = ?
                ORDER BY iddetail_penerimaan
                FOR UPDATE
            ", array_merge(
                $idBarang,
                [(int) $data['idpenerimaan']]
            ));

            if (count($barangDetail) !== count($idBarang)) {
                throw ValidationException::withMessages([
                    'detail' =>
                        'Barang tidak sesuai dengan penerimaan.'
                ]);
            }

            // Mengunci barang yang stoknya akan berkurang
            $idStok = array_map(
                'intval',
                array_column($barangDetail, 'idbarang')
            );

            $idStok = array_values(array_unique($idStok));
            sort($idStok);

            $placeholderStok = implode(
                ',',
                array_fill(0, count($idStok), '?')
            );

            DB::select("
                SELECT idbarang
                FROM barang
                WHERE idbarang IN ($placeholderStok)
                ORDER BY idbarang
                FOR UPDATE
            ", $idStok);

            // Memvalidasi jumlah retur dan stok
            $penguranganPerBarang = [];

            foreach ($data['detail'] as $item) {

                $hasil = DB::select("
                    SELECT *
                    FROM v_barang_retur
                    WHERE idpenerimaan = ?
                      AND iddetail_penerimaan = ?
                ", [
                    $data['idpenerimaan'],
                    $item['iddetail_penerimaan']
                ]);

                $barang = $hasil[0] ?? null;
                $jumlah = (int) $item['jumlah_retur'];

                if (!$barang ||
                    $jumlah > (int) $barang->sisa_bisa_retur) {

                    throw ValidationException::withMessages([
                        'detail' =>
                            'Jumlah retur melebihi barang yang dapat diretur.'
                    ]);
                }

                $idbarang = (int) $barang->idbarang;

                $penguranganPerBarang[$idbarang] =
                    ($penguranganPerBarang[$idbarang] ?? 0) + $jumlah;

                $detailValid[] = [
                    'iddetail_penerimaan' =>
                        (int) $item['iddetail_penerimaan'],
                    'jumlah_retur' => $jumlah,
                    'alasan' => trim($item['alasan'])
                ];
            }

            // Stok harus cukup untuk seluruh detail retur
            foreach ($penguranganPerBarang as $idbarang => $jumlah) {

                $hasilStok = DB::select("
                    SELECT stok_sekarang
                    FROM v_barang_retur
                    WHERE idbarang = ?
                    LIMIT 1
                ", [$idbarang]);

                $stok = (int) ($hasilStok[0]->stok_sekarang ?? 0);

                if ($jumlah > $stok) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Stok barang tidak cukup untuk retur.'
                    ]);
                }
            }

            // Menyimpan header retur melalui SP
            $hasilRetur = DB::select(
                'CALL sp_tambah_retur(?, ?)',
                [
                    $data['idpenerimaan'],
                    $iduser
                ]
            );

            if (!isset($hasilRetur[0]->idretur)) {
                throw ValidationException::withMessages([
                    'detail' => 'Gagal membuat transaksi retur.'
                ]);
            }

            $idretur = (int) $hasilRetur[0]->idretur;

            // Menyimpan detail retur melalui SP
            foreach ($detailValid as $item) {

                DB::statement(
                    'CALL sp_tambah_detail_retur(?, ?, ?, ?)',
                    [
                        $item['jumlah_retur'],
                        $item['alasan'],
                        $idretur,
                        $item['iddetail_penerimaan']
                    ]
                );

                // Trigger otomatis mencatat stok keluar
            }
        });

        return redirect()
            ->route('admin.retur.index')
            ->with('success', 'Retur barang berhasil disimpan.');
    }

    // Menampilkan detail retur
    public function show(Request $request, int $id)
    {
        if ((int) $request->session()->get('idrole') !== 1) {
            abort(403, 'Akses khusus Admin.');
        }

        $hasil = DB::select("
            SELECT *
            FROM v_retur
            WHERE idretur = ?
        ", [$id]);

        if (empty($hasil)) {
            abort(404, 'Data retur tidak ditemukan.');
        }

        $detail = DB::select("
            SELECT *
            FROM v_detail_retur
            WHERE idretur = ?
            ORDER BY iddetail_retur ASC
        ", [$id]);

        return view('admin.retur.show', [
            'retur' => $hasil[0],
            'detail' => $detail
        ]);
    }
}
