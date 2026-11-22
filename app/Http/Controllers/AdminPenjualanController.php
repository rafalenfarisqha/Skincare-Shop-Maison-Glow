<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class AdminPenjualanController extends Controller
{
    // seluruh data penjualan ditampilkan di index inii
    public function index()
    {
        // Mengambil data dari View penjualan
        $penjualan = DB::select("
            SELECT *
            FROM v_penjualan
            ORDER BY idpenjualan DESC
        ");

        // Menghitung ringkasan penjualan
        $ringkasan = DB::select("
            SELECT
                COUNT(*) AS jumlah_transaksi,
                COALESCE(SUM(subtotal_nilai), 0) AS total_subtotal,
                COALESCE(SUM(ppn), 0) AS total_ppn,
                COALESCE(SUM(total_nilai), 0) AS total_penjualan
            FROM v_penjualan
        ");

        return view('admin.penjualan.index', [
            'penjualan' => $penjualan,
            'ringkasan' => $ringkasan[0]
        ]);
    }

    // untuk nampilin detail untuk 1 penjualan tertentu, misal idpenjualan = 1, 2, 3, dst
    public function show(int $id)
    {
        // Mengambil data penjualan berdasarkan ID
        $hasil = DB::select("
            SELECT *
            FROM v_penjualan
            WHERE idpenjualan = ?
        ", [$id]);

        // Menampilkan halaman 404 jika tidak ditemukan
        if (empty($hasil)) {
            abort(404, 'Data penjualan tidak ditemukan.');
        }

        $penjualan = $hasil[0];

        // Mengambil daftar barang yang terjual
        $detail = DB::select("
            SELECT *
            FROM v_detail_penjualan
            WHERE idpenjualan = ?
            ORDER BY iddetail_penjualan ASC
        ", [$id]);

        return view('admin.penjualan.show', [
            'penjualan' => $penjualan,
            'detail' => $detail
        ]);
    }
}
