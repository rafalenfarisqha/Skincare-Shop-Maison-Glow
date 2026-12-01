<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    // Menampilkan riwayat kartu stok dengan filter
    public function index(Request $request)
    {
        // Hanya Admin yang dapat mengakses Kartu Stok
        if ((int) $request->session()->get('idrole') !== 1) {
            abort(403, 'Akses khusus Admin.');
        }

        // Mengambil daftar barang melalui VIEW
        $barang = DB::select("
            SELECT
                `Nomor Barang` AS idbarang,
                `Nama Barang` AS nama
            FROM v_barang
            ORDER BY `Nama Barang` ASC
        ");

        // Mengambil nilai filter dari URL
        $idbarang = $request->query('idbarang', '');
        $jenis = $request->query('jenis', '');
        $sumber = $request->query('sumber', '');

        // Query utama menggunakan VIEW kartu stok
        $sql = "
            SELECT *
            FROM v_kartu_stok
            WHERE 1 = 1
        ";

        $parameter = [];

        // Filter berdasarkan barang
        if ($idbarang !== '' && ctype_digit((string) $idbarang)) {
            $sql .= " AND idbarang = ?";
            $parameter[] = (int) $idbarang;
        }

        // Filter berdasarkan jenis transaksi
        if (in_array($jenis, ['Masuk', 'Keluar'], true)) {
            $sql .= " AND jenis_transaksi = ?";
            $parameter[] = $jenis;
        }

        // Filter berdasarkan sumber transaksi
        if (in_array($sumber, [
            'Penerimaan',
            'Penjualan',
            'Retur ke Vendor',
            'Koreksi Penerimaan'
        ], true)) {
            $sql .= " AND sumber_transaksi = ?";
            $parameter[] = $sumber;
        }

        // Menampilkan riwayat terbaru terlebih dahulu
        $sql .= " ORDER BY idkartu_stok DESC";

        $kartuStok = DB::select($sql, $parameter);

        // Mengirim data ke Blade
        return view('admin.kartu_stok.index', [
            'kartuStok' => $kartuStok,
            'barang' => $barang,
            'idbarang' => $idbarang,
            'jenis' => $jenis,
            'sumber' => $sumber
        ]);
    }
}
