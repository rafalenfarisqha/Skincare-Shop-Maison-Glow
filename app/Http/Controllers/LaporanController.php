<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // Menampilkan laporan bisnis
    public function index(Request $request)
    {
        // Hanya Admin dan Manajer yang dapat melihat laporan
        $idrole = (int) $request->session()->get('idrole');

        if (!in_array($idrole, [1, 5], true)) {
            abort(403, 'Anda tidak memiliki akses laporan.');
        }

        // Validasi periode laporan
        $request->validate([
            'tanggal_awal' => 'nullable|date_format:Y-m-d',
            'tanggal_akhir' => 'nullable|date_format:Y-m-d'
        ]);

        // Menentukan periode laporan
        $tanggalAwal = $request->filled('tanggal_awal')
            ? $request->input('tanggal_awal')
            : now()->startOfMonth()->toDateString();

        $tanggalAkhir = $request->filled('tanggal_akhir')
            ? $request->input('tanggal_akhir')
            : now()->endOfMonth()->toDateString();

        // Memastikan tanggal akhir tidak sebelum tanggal awal
        if ($tanggalAkhir < $tanggalAwal) {
            return back()
                ->withErrors([
                    'tanggal_akhir' =>
                        'Tanggal akhir tidak boleh sebelum tanggal awal.'
                ])
                ->withInput();
        }

        // RINGKASAN PENJUALAN
        $ringkasanPenjualan = DB::selectOne("
            SELECT
                COUNT(*) AS total_transaksi,
                COALESCE(SUM(subtotal_nilai), 0) AS subtotal,
                COALESCE(SUM(ppn), 0) AS total_ppn,
                COALESCE(SUM(total_nilai), 0) AS total_omzet
            FROM v_penjualan
            WHERE DATE(created_at) BETWEEN ? AND ?
        ", [$tanggalAwal, $tanggalAkhir]);

        // PENJUALAN HARIAN
        $penjualanHarian = DB::select("
            SELECT
                DATE(created_at) AS tanggal,
                COUNT(*) AS jumlah_transaksi,
                COALESCE(SUM(total_nilai), 0) AS total_penjualan
            FROM v_penjualan
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            ORDER BY tanggal ASC
        ", [$tanggalAwal, $tanggalAkhir]);

        // DAFTAR TRANSAKSI PENJUALAN
        $laporanPenjualan = DB::select("
            SELECT
                idpenjualan,
                created_at,
                nama_petugas,
                subtotal_nilai,
                ppn,
                total_nilai
            FROM v_penjualan
            WHERE DATE(created_at) BETWEEN ? AND ?
            ORDER BY idpenjualan DESC
        ", [$tanggalAwal, $tanggalAkhir]);

        // 5 PRODUK TERLARIS
        $produkTerlaris = DB::select("
            SELECT
                idbarang,
                nama_barang,
                SUM(jumlah) AS total_terjual,
                SUM(subtotal) AS total_nilai
            FROM v_detail_penjualan
            WHERE idpenjualan IN (
                SELECT idpenjualan
                FROM v_penjualan
                WHERE DATE(created_at) BETWEEN ? AND ?
            )
            GROUP BY idbarang, nama_barang
            ORDER BY total_terjual DESC, nama_barang ASC
            LIMIT 5
        ", [$tanggalAwal, $tanggalAkhir]);

        // RINGKASAN PENGADAAN
        $ringkasanPengadaan = DB::selectOne("
            SELECT
                COUNT(*) AS total_pengadaan,
                COALESCE(SUM(total_nilai), 0) AS nilai_pengadaan
            FROM v_pengadaan
            WHERE DATE(`timestamp`) BETWEEN ? AND ?
        ", [$tanggalAwal, $tanggalAkhir]);

        // DAFTAR TRANSAKSI PENGADAAN
        $laporanPengadaan = DB::select("
            SELECT
                idpengadaan,
                `timestamp`,
                nama_vendor,
                username,
                subtotal_nilai,
                ppn,
                total_nilai
            FROM v_pengadaan
            WHERE DATE(`timestamp`) BETWEEN ? AND ?
            ORDER BY idpengadaan DESC
        ", [$tanggalAwal, $tanggalAkhir]);

        // JUMLAH TRANSAKSI PENERIMAAN
        $totalPenerimaan = DB::selectOne("
            SELECT
                COUNT(DISTINCT idpenerimaan) AS total
            FROM v_penerimaan
            WHERE DATE(created_at) BETWEEN ? AND ?
        ", [$tanggalAwal, $tanggalAkhir])->total;

        // JUMLAH TRANSAKSI RETUR
        $totalRetur = DB::selectOne("
            SELECT
                COUNT(*) AS total
            FROM v_retur
            WHERE DATE(created_at) BETWEEN ? AND ?
        ", [$tanggalAwal, $tanggalAkhir])->total;

        // DAFTAR TRANSAKSI RETUR
        $laporanRetur = DB::select("
            SELECT
                idretur,
                created_at,
                idpenerimaan,
                idpengadaan,
                nama_vendor,
                nama_petugas
            FROM v_retur
            WHERE DATE(created_at) BETWEEN ? AND ?
            ORDER BY idretur DESC
        ", [$tanggalAwal, $tanggalAkhir]);

        // PERSEDIAAN BARANG AKTIF SAAT INI
        $stokBarang = DB::select("
            SELECT
                idbarang,
                nama_barang,
                stok
            FROM v_ringkasan_stok
            WHERE status = 1
            ORDER BY stok ASC, nama_barang ASC
        ");

        // JUMLAH BARANG DENGAN STOK RENDAH SAAT INI
        $stokRendah = DB::selectOne("
            SELECT
                COUNT(*) AS total
            FROM v_ringkasan_stok
            WHERE status = 1
              AND stok <= 5
        ")->total;

        // MENAMPILKAN HALAMAN LAPORAN
        return view('laporan.index', [
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'ringkasanPenjualan' => $ringkasanPenjualan,
            'penjualanHarian' => $penjualanHarian,
            'laporanPenjualan' => $laporanPenjualan,
            'produkTerlaris' => $produkTerlaris,
            'ringkasanPengadaan' => $ringkasanPengadaan,
            'laporanPengadaan' => $laporanPengadaan,
            'totalPenerimaan' => $totalPenerimaan,
            'totalRetur' => $totalRetur,
            'laporanRetur' => $laporanRetur,
            'stokBarang' => $stokBarang,
            'stokRendah' => $stokRendah
        ]);
    }
}
