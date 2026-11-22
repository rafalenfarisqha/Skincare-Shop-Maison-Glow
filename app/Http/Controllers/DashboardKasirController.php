<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardKasirController extends Controller
{
    // Menampilkan dashboard untuk Kasir
    public function index(Request $request)
    {
        // Mengambil identitas Kasir dari session login
        $iduser = (int) $request->session()->get('iduser');
        $username = $request->session()->get('username');

        // Memastikan pengguna memiliki role Kasir
        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 2
        ) {
            abort(403, 'Akses khusus Kasir.');
        }

        // ringkasan penjualan Kasir
        $ringkasan = DB::select("
            SELECT
                COUNT(*) AS jumlah_transaksi,
                COALESCE(SUM(total_nilai), 0) AS total_penjualan
            FROM v_penjualan
            WHERE iduser = ?
        ", [$iduser])[0];

        // ringkasan penjualan hari ini
        $hariIni = DB::select("
            SELECT
                COUNT(*) AS jumlah_transaksi,
                COALESCE(SUM(total_nilai), 0) AS total_penjualan
            FROM v_penjualan
            WHERE iduser = ?
              AND DATE(created_at) = CURDATE()
        ", [$iduser])[0];

        // lima transaksi penjualan terbaru milik Kasir yang login
        $penjualanTerbaru = DB::select("
            SELECT
                idpenjualan,
                created_at,
                nama_petugas,
                subtotal_nilai,
                ppn,
                total_nilai
            FROM v_penjualan
            WHERE iduser = ?
            ORDER BY idpenjualan DESC
            LIMIT 5
        ", [$iduser]);

        // Mengirim data ke halaman Dashboard Kasir
        return view('kasir.dashboard', [
            'username' => $username,
            'ringkasan' => $ringkasan,
            'hariIni' => $hariIni,
            'penjualanTerbaru' => $penjualanTerbaru
        ]);
    }
}