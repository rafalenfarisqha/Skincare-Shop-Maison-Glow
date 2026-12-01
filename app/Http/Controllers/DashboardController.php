<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // menampilkan dashboard berdasarkan role
    public function index()
    {
        return match ((int) session('idrole')) {
            1 => $this->admin(),
            2 => $this->kasir(),
            5 => $this->manajer(),
            default => abort(403)
        };
    }

    // menampilkan dashboard admin
    public function admin()
    {
        // menghitung jumlah barang
        $totalBarang = DB::select("
            SELECT COUNT(*) AS total
            FROM v_barang
        ")[0]->total;

        // menghitung jumlah vendor
        $totalVendor = DB::select("
            SELECT COUNT(*) AS total
            FROM v_vendor
        ")[0]->total;

        // menghitung jumlah pengadaan
        $totalPengadaan = DB::select("
            SELECT COUNT(*) AS total
            FROM v_pengadaan
        ")[0]->total;

        // menghitung jumlah penerimaan
        $totalPenerimaan = DB::select("
            SELECT COUNT(DISTINCT idpenerimaan) AS total
            FROM v_penerimaan
        ")[0]->total;

        // menghitung jumlah retur
        $totalRetur = DB::select("
            SELECT COUNT(*) AS total
            FROM v_retur
        ")[0]->total;

        // menghitung ringkasan penjualan
        $ringkasanPenjualan = DB::select("
            SELECT
                COUNT(*) AS total_transaksi,
                COALESCE(SUM(total_nilai), 0) AS total_penjualan
            FROM v_penjualan
        ")[0];

        // mengambil lima penjualan terbaru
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

        // mengambil lima barang dengan stok terendah
        $stokBarang = DB::select("
            SELECT
                idbarang,
                nama_barang,
                stok
            FROM v_ringkasan_stok
            WHERE status = 1
            ORDER BY stok ASC, nama_barang ASC
            LIMIT 5
        ");

        // menghitung barang aktif dengan stok rendah
        $stokRendah = DB::select("
            SELECT COUNT(*) AS total
            FROM v_ringkasan_stok
            WHERE status = 1
              AND stok <= 5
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

    // menampilkan dashboard kasir
    public function kasir()
    {
        // mengambil id kasir yang sedang login
        $iduser = (int) session('iduser');
        $username = session('username');

        // menghitung transaksi dan omzet hari ini
        $penjualanHariIni = DB::select("
            SELECT
                COUNT(*) AS total_transaksi,
                COALESCE(SUM(total_nilai), 0) AS total_omzet
            FROM v_penjualan
            WHERE iduser = ?
              AND DATE(created_at) = CURDATE()
        ", [$iduser])[0];

        // menghitung seluruh transaksi kasir
        $totalPenjualan = DB::select("
            SELECT COUNT(*) AS total
            FROM v_penjualan
            WHERE iduser = ?
        ", [$iduser])[0]->total;

        // mengambil lima transaksi terbaru kasir
        $penjualanTerbaru = DB::select("
            SELECT
                idpenjualan,
                created_at,
                nama_petugas,
                total_nilai
            FROM v_penjualan
            WHERE iduser = ?
            ORDER BY idpenjualan DESC
            LIMIT 5
        ", [$iduser]);

        return view('kasir.dashboard', [
            'penjualanHariIni' => $penjualanHariIni,
            'totalPenjualan' => $totalPenjualan,
            'penjualanTerbaru' => $penjualanTerbaru,
            'username' => $username
        ]);
    }

    // menampilkan dashboard manajer
    public function manajer()
    {
        // menghitung transaksi dan omzet keseluruhan
        $ringkasanPenjualan = DB::select("
            SELECT
                COUNT(*) AS total_transaksi,
                COALESCE(SUM(total_nilai), 0) AS total_omzet
            FROM v_penjualan
        ")[0];

        // menghitung jumlah pengadaan
        $totalPengadaan = DB::select("
            SELECT COUNT(*) AS total
            FROM v_pengadaan
        ")[0]->total;

        // menghitung jumlah penerimaan
        $totalPenerimaan = DB::select("
            SELECT COUNT(DISTINCT idpenerimaan) AS total
            FROM v_penerimaan
        ")[0]->total;

        // menghitung jumlah retur
        $totalRetur = DB::select("
            SELECT COUNT(*) AS total
            FROM v_retur
        ")[0]->total;

        // mengambil lima transaksi penjualan terbaru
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

        // mengambil lima barang aktif dengan stok terendah
        $stokBarang = DB::select("
            SELECT
                idbarang,
                nama_barang,
                stok
            FROM v_ringkasan_stok
            WHERE status = 1
            ORDER BY stok ASC, nama_barang ASC
            LIMIT 5
        ");

        // menghitung barang aktif dengan stok rendah
        $stokRendah = DB::select("
            SELECT COUNT(*) AS total
            FROM v_ringkasan_stok
            WHERE status = 1
              AND stok <= 5
        ")[0]->total;

        // mengambil penjualan selama tujuh hari terakhir
        $penjualanHarian = DB::select("
            SELECT
                DATE(created_at) AS tanggal,
                COUNT(*) AS jumlah_transaksi,
                COALESCE(SUM(total_nilai), 0) AS total_penjualan
            FROM v_penjualan
            WHERE created_at >= CURDATE() - INTERVAL 6 DAY
              AND created_at < CURDATE() + INTERVAL 1 DAY
            GROUP BY DATE(created_at)
            ORDER BY tanggal ASC
        ");

        return view('manajer.dashboard', [
            'ringkasanPenjualan' => $ringkasanPenjualan,
            'totalPengadaan' => $totalPengadaan,
            'totalPenerimaan' => $totalPenerimaan,
            'totalRetur' => $totalRetur,
            'penjualanTerbaru' => $penjualanTerbaru,
            'stokBarang' => $stokBarang,
            'stokRendah' => $stokRendah,
            'penjualanHarian' => $penjualanHarian
        ]);
    }
}
