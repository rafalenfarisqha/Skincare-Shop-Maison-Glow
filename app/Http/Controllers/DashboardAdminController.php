<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    // tampilan dashboard admin
    public function index()
    {
        // Menghitung jumlah data master barang
        $totalBarang = DB::select("
            SELECT COUNT(*) AS total
            FROM barang
        ")[0]->total;

        // Menghitung jumlah vendor
        $totalVendor = DB::select("
            SELECT COUNT(*) AS total
            FROM vendor
        ")[0]->total;

        // Menghitung jumlah transaksi pengadaan
        $totalPengadaan = DB::select("
            SELECT COUNT(*) AS total
            FROM pengadaan
        ")[0]->total;

        // Menghitung jumlah transaksi penerimaan
        $totalPenerimaan = DB::select("
            SELECT COUNT(*) AS total
            FROM penerimaan
        ")[0]->total;

        // Menghitung jumlah transaksi retur ke vendor
        $totalRetur = DB::select("
            SELECT COUNT(*) AS total
            FROM retur
        ")[0]->total;

        // Menghitung jumlah transaksi dan omzet penjualan
        $ringkasanPenjualan = DB::select("
            SELECT
                COUNT(*) AS total_transaksi,
                COALESCE(SUM(total_nilai), 0) AS total_penjualan
            FROM v_penjualan
        ")[0];

        // Mengambil riwayat penjualan terbaru
        $penjualanTerbaru = DB::select("
            SELECT
                idpenjualan,
                created_at,
                nama_petugas,
                total_nilai
            FROM v_penjualan
            ORDER BY idpenjualan DESC
            LIMIT 5
        ");

        // Mengambil stok terbaru setiap barang.
        // Function fn_stok_sekarang membaca kartu stok.
        $stokBarang = DB::select("
            SELECT
                b.idbarang,
                b.nama AS nama_barang,
                fn_stok_sekarang(b.idbarang) AS stok
            FROM barang b
            ORDER BY stok ASC, b.nama ASC
            LIMIT 5
        ");

        // Menghitung barang dengan stok rendah (<= 5 unit)
        $stokRendah = DB::select("
            SELECT COUNT(*) AS total
            FROM barang b
            WHERE fn_stok_sekarang(b.idbarang) <= 5
        ")[0]->total;

        return view('admin.dashboard', [
            'totalBarang' => $totalBarang,
            'totalVendor' => $totalVendor,
            'totalPengadaan' => $totalPengadaan,
            'totalPenerimaan' => $totalPenerimaan,
            'totalRetur' => $totalRetur,
            'ringkasanPenjualan' => $ringkasanPenjualan,
            'penjualanTerbaru' => $penjualanTerbaru,
            'stokBarang' => $stokBarang,
            'stokRendah' => $stokRendah
        ]);
    }
}
