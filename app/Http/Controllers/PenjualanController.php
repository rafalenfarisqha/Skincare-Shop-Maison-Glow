<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    // menampilkan daftar penjualan
    public function index(Request $request)
    {
        $idrole = (int) $request->session()->get('idrole');
        $iduser = (int) $request->session()->get('iduser');

        if ($idrole === 1) {
            // admin melihat seluruh transaksi penjualan
            $penjualan = DB::select("
                SELECT *
                FROM v_penjualan
                ORDER BY idpenjualan DESC
            ");

            // mengambil ringkasan seluruh penjualan
            $ringkasan = DB::select("
                SELECT
                    COUNT(*) AS jumlah_transaksi,
                    COALESCE(SUM(subtotal_nilai), 0) AS total_subtotal,
                    COALESCE(SUM(ppn), 0) AS total_ppn,
                    COALESCE(SUM(total_nilai), 0) AS total_penjualan
                FROM v_penjualan
            ")[0];

            return view('admin.penjualan.index', [
                'penjualan' => $penjualan,
                'ringkasan' => $ringkasan
            ]);
        }

        if ($idrole === 2) {
            // kasir hanya melihat transaksi miliknya
            $penjualan = DB::select("
                SELECT *
                FROM v_penjualan
                WHERE iduser = ?
                ORDER BY idpenjualan DESC
            ", [$iduser]);

            return view('kasir.penjualan.index', [
                'penjualan' => $penjualan
            ]);
        }

        abort(403, 'Anda tidak memiliki akses.');
    }


    // menampilkan form tambah penjualan
    public function create(Request $request)
    {
        $idrole = (int) $request->session()->get('idrole');
        $iduser = (int) $request->session()->get('iduser');
        $username = $request->session()->get('username');

        if ($idrole !== 2 || !$iduser) {
            abort(403, 'Akses khusus Kasir.');
        }

        // mengambil barang dan harga jual dari view
        $barang = DB::select("
            SELECT
                idbarang,
                nama_barang,
                harga_beli,
                idmargin_penjualan,
                persen_margin,
                harga_jual,
                stok
            FROM v_harga_jual_barang
            WHERE stok > 0
            ORDER BY nama_barang ASC
        ");

        // mengambil seluruh margin aktif dari view
        $marginAktif = DB::select("
            SELECT
                `Nomor Margin Penjualan` AS idmargin_penjualan,
                `Persentase Margin` AS persen
            FROM v_margin_penjualan
            WHERE `Status Margin` = 'Aktif'
        ");

        // penjualan hanya boleh menggunakan satu margin aktif
        $margin = count($marginAktif) === 1
            ? $marginAktif[0]
            : null;

        return view('kasir.penjualan.create', [
            'iduser' => $iduser,
            'username' => $username,
            'barang' => $barang,
            'margin' => $margin,
            'persen_ppn' => config('maison.ppn_rate', 11)
        ]);
    }


    // menyimpan transaksi penjualan
    public function store(Request $request)
    {
        $idrole = (int) $request->session()->get('idrole');
        $iduser = (int) $request->session()->get('iduser');

        if ($idrole !== 2 || !$iduser) {
            abort(403, 'Akses khusus Kasir.');
        }

        // validasi data penjualan
        $data = $request->validate([
            'detail' => 'required|array|min:1',
            'detail.*.idbarang' =>
                'required|integer|distinct|exists:barang,idbarang',
            'detail.*.jumlah' =>
                'required|integer|min:1'
        ]);

        $persen_ppn = (float) config('maison.ppn_rate', 11);

        if ($persen_ppn < 0 || $persen_ppn > 100) {
            throw ValidationException::withMessages([
                'detail' => 'Konfigurasi PPN tidak valid.'
            ]);
        }

        // menyimpan seluruh transaksi secara atomik
        DB::transaction(function () use (
            $data,
            $iduser,
            $persen_ppn
        ) {

            $detailValid = [];

            // mengambil ID barang dan mengurutkannya
            $idbarangList = array_map(
                'intval',
                array_column($data['detail'], 'idbarang')
            );

            sort($idbarangList);

            // mengunci barang selama transaksi
            $placeholder = implode(
                ', ',
                array_fill(0, count($idbarangList), '?')
            );

            $barangTerkunci = DB::select("
                SELECT idbarang
                FROM barang
                WHERE idbarang IN ($placeholder)
                ORDER BY idbarang
                FOR UPDATE
            ", $idbarangList);

            if (count($barangTerkunci) !== count($idbarangList)) {
                throw ValidationException::withMessages([
                    'detail' => 'Terdapat barang yang tidak ditemukan.'
                ]);
            }

            // memastikan hanya ada satu margin aktif
            $marginAktif = DB::select("
                SELECT
                    `Nomor Margin Penjualan` AS idmargin_penjualan
                FROM v_margin_penjualan
                WHERE `Status Margin` = 'Aktif'
            ");

            if (count($marginAktif) !== 1) {
                throw ValidationException::withMessages([
                    'detail' =>
                        'Penjualan memerlukan tepat satu margin aktif.'
                ]);
            }

            $idmargin = (int) $marginAktif[0]->idmargin_penjualan;

            // memeriksa harga dan stok setiap barang
            foreach ($data['detail'] as $item) {

                $hasilBarang = DB::select("
                    SELECT
                        idbarang,
                        harga_jual,
                        stok,
                        idmargin_penjualan
                    FROM v_harga_jual_barang
                    WHERE idbarang = ?
                      AND idmargin_penjualan = ?
                ", [
                    $item['idbarang'],
                    $idmargin
                ]);

                $barang = $hasilBarang[0] ?? null;

                if (!$barang) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Barang tidak tersedia untuk dijual.'
                    ]);
                }

                if (
                    (int) $barang->stok <
                    (int) $item['jumlah']
                ) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Stok barang tidak mencukupi.'
                    ]);
                }

                // harga jual diambil dari database
                $detailValid[] = [
                    'idbarang' => (int) $barang->idbarang,
                    'jumlah' => (int) $item['jumlah'],
                    'harga_satuan' => (int) $barang->harga_jual
                ];
            }

            // membuat header melalui stored procedure
            $hasil = DB::select(
                'CALL sp_tambah_penjualan(?, ?)',
                [
                    $iduser,
                    $idmargin
                ]
            );

            if (!isset($hasil[0]->idpenjualan)) {
                throw ValidationException::withMessages([
                    'detail' =>
                        'Gagal membuat transaksi penjualan.'
                ]);
            }

            $idpenjualan = (int) $hasil[0]->idpenjualan;

            // menyimpan detail melalui stored procedure
            foreach ($detailValid as $item) {

                $hasilDetail = DB::select(
                    'CALL sp_tambah_detail_penjualan(?, ?, ?, ?, ?)',
                    [
                        $idpenjualan,
                        $item['idbarang'],
                        $item['jumlah'],
                        $item['harga_satuan'],
                        $persen_ppn
                    ]
                );

                // mengambil status dari stored procedure
                $status = $hasilDetail[0]->status ?? null;

                // memeriksa hasil proses penambahan detail
                switch ($status) {

                    case 'BERHASIL':
                        break;

                    case 'PENJUALAN_TIDAK_DITEMUKAN':
                        throw ValidationException::withMessages([
                            'detail' =>
                                'Transaksi penjualan tidak ditemukan.'
                        ]);

                    case 'BARANG_TIDAK_DITEMUKAN':
                        throw ValidationException::withMessages([
                            'detail' =>
                                'Barang tidak ditemukan.'
                        ]);

                    case 'INPUT_TIDAK_VALID':
                        throw ValidationException::withMessages([
                            'detail' =>
                                'Jumlah, harga, atau persentase PPN tidak valid.'
                        ]);

                    case 'STOK_TIDAK_CUKUP':
                        throw ValidationException::withMessages([
                            'detail' =>
                                'Stok barang tidak mencukupi. Silakan periksa kembali jumlah pembelian.'
                        ]);

                    default:
                        throw ValidationException::withMessages([
                            'detail' =>
                                'Proses penjualan gagal. Silakan coba kembali.'
                        ]);
                }

                // trigger otomatis mencatat stok keluar
            }

        });

        return redirect()
            ->route('kasir.penjualan.index')
            ->with(
                'success',
                'Transaksi penjualan berhasil disimpan.'
            );
    }


    // menampilkan detail transaksi penjualan
    public function show(Request $request, int $id)
    {
        $idrole = (int) $request->session()->get('idrole');
        $iduser = (int) $request->session()->get('iduser');

        if ($idrole === 1) {
            // admin dapat melihat seluruh transaksi
            $hasil = DB::select("
                SELECT *
                FROM v_penjualan
                WHERE idpenjualan = ?
            ", [$id]);

        } elseif ($idrole === 2) {
            // kasir hanya dapat melihat transaksinya
            $hasil = DB::select("
                SELECT *
                FROM v_penjualan
                WHERE idpenjualan = ?
                  AND iduser = ?
            ", [$id, $iduser]);

        } else {
            abort(403, 'Anda tidak memiliki akses.');
        }

        if (empty($hasil)) {
            abort(404, 'Transaksi penjualan tidak ditemukan.');
        }

        $penjualan = $hasil[0];

        // mengambil detail transaksi melalui view
        $detail = DB::select("
            SELECT *
            FROM v_detail_penjualan
            WHERE idpenjualan = ?
            ORDER BY iddetail_penjualan ASC
        ", [$id]);

        if ($idrole === 1) {
            return view('admin.penjualan.show', [
                'penjualan' => $penjualan,
                'detail' => $detail
            ]);
        }

        return view('kasir.penjualan.show', [
            'penjualan' => $penjualan,
            'detail' => $detail
        ]);
    }
}
