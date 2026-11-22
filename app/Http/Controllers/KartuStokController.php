<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    // menampilkan riwayat kartu stok dengan filter
    public function index(Request $request)
    {
        // Mengambil daftar barang untuk filter
        $barang = DB::select("
            SELECT idbarang, nama
            FROM barang
            ORDER BY nama ASC
        ");

        // Mengambil nilai filter dari URL
        $idbarang = $request->query('idbarang', '');
        $jenis = $request->query('jenis', '');
        $sumber = $request->query('sumber', '');

        // Query utama menggunakan View
        $sql = "
            SELECT *
            FROM v_kartu_stok
            WHERE 1 = 1
        ";

        $parameter = [];

        // Filter berdasarkan barang
        if ($idbarang !== '' && ctype_digit((string) $idbarang)) {
            $sql .= " AND idbarang = ?";
            $parameter[] = $idbarang;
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
            'Retur ke Vendor'
        ], true)) {
            $sql .= " AND sumber_transaksi = ?";
            $parameter[] = $sumber;
        }

        // Mengurutkan riwayat dari transaksi terbaru
        $sql .= " ORDER BY idkartu_stok DESC";

        $kartuStok = DB::select($sql, $parameter);

        // Mengirim data ke halaman Blade
        return view('admin.kartu_stok.index', [
            'kartuStok' => $kartuStok,
            'barang' => $barang,
            'idbarang' => $idbarang,
            'jenis' => $jenis,
            'sumber' => $sumber
        ]);
    }
}
