<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    
    // menampilkan daftar penjualan milik kasir yang sedang login
    public function index(Request $request)
    {
        // Mengambil ID Kasir dari session login
        $iduser = (int) $request->session()->get('iduser');

        // Mengambil transaksi milik Kasir yang login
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

    // tampilan form tambah penjualan untuk kasir
    public function create(Request $request)
    {
        // Mengambil identitas Kasir dari session login
        $iduser = (int) $request->session()->get('iduser');
        $username = $request->session()->get('username');

        // Memastikan pengguna adalah Kasir
        if (!$iduser || (int) $request->session()->get('idrole') !== 2) {
            abort(403, 'Akses transaksi khusus Kasir.');
        }

        // Mengambil barang dengan stok tersedia
        // Harga jual dihitung melalui Function pada View
        $barang = DB::select("
            SELECT *
            FROM v_harga_jual_barang
            WHERE stok > 0
            ORDER BY nama_barang ASC
        ");

        // Mengambil margin penjualan yang aktif
        $margin = DB::select("
            SELECT idmargin_penjualan, persen
            FROM margin_penjualan
            WHERE status = '1'
            ORDER BY idmargin_penjualan DESC
            LIMIT 1
        ");

        // Menampilkan form penjualan Kasir
        return view('kasir.penjualan.create', [
            'iduser' => $iduser,
            'username' => $username,
            'barang' => $barang,
            'margin' => $margin[0] ?? null,
            'persen_ppn' => config('app.ppn_rate', 11)
        ]);
    }

    // nyimpen transaksi penjualan baru beserta detailnya
    public function store(Request $request)
    {
        // Mengambil ID Kasir dari session login
        // Bukan dari input form
        $iduser = (int) $request->session()->get('iduser');

        // Memastikan pengguna yang melakukan transaksi
        // memiliki role Kasir
        if (!$iduser || (int) $request->session()->get('idrole') !== 2) {
            abort(403, 'Akses transaksi khusus Kasir.');
        }

        // Validasi input detail penjualan
        $request->validate([
            'detail' => 'required|array|min:1',

            'detail.*.idbarang' =>
                'required|integer|distinct|exists:barang,idbarang',

            'detail.*.jumlah' =>
                'required|integer|min:1'
        ]);

        // Mengambil PPN dari konfigurasi Laravel
        $persen_ppn = (float) config('app.ppn_rate', 11);

        // Menyimpan transaksi dan detail
        // dalam satu transaksi database
        DB::transaction(function () use (
            $request,
            $persen_ppn,
            $iduser
        ) {

            $detailValid = [];
            $idmargin = null;

            // memeriksa stok barang dan konsistensi margin penjualan
            foreach ($request->detail as $item) {

                // Mengambil harga dan stok dari View
                $hasilBarang = DB::select("
                    SELECT
                        idbarang,
                        harga_jual,
                        stok,
                        idmargin_penjualan
                    FROM v_harga_jual_barang
                    WHERE idbarang = ?
                ", [
                    $item['idbarang']
                ]);

                $barang = $hasilBarang[0] ?? null;

                // Memastikan barang tersedia
                // dan jumlah tidak melebihi stok
                if (
                    !$barang ||
                    (int) $barang->stok < (int) $item['jumlah']
                ) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Barang tidak tersedia atau stok tidak mencukupi.'
                    ]);
                }

                // Memastikan margin setiap barang sama
                if ($idmargin === null) {

                    $idmargin = (int) $barang->idmargin_penjualan;

                } elseif (
                    $idmargin !== (int) $barang->idmargin_penjualan
                ) {

                    throw ValidationException::withMessages([
                        'detail' =>
                            'Margin penjualan tidak konsisten.'
                    ]);
                }

                // Menyiapkan data detail penjualan
                // Harga satuan berasal dari database
                $detailValid[] = [
                    'idbarang' => (int) $barang->idbarang,
                    'jumlah' => (int) $item['jumlah'],
                    'harga_satuan' => (int) $barang->harga_jual
                ];
            }

            // MENAMBAHKAN PENJUALAN
            $hasil = DB::select(
                'CALL sp_tambah_penjualan(?, ?)',
                [
                    $iduser,
                    $idmargin
                ]
            );

            // Mengambil ID penjualan yang baru dibuat
            $idpenjualan = (int) $hasil[0]->idpenjualan;

            // MENAMBAHKAN DETAIL PENJUALAN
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

                // Memeriksa keberhasilan penyimpanan
                if (
                    !isset($hasilDetail[0]->berhasil) ||
                    (int) $hasilDetail[0]->berhasil !== 1
                ) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Transaksi tidak dapat disimpan. Periksa stok barang.'
                    ]);
                }

                // Trigger trg_stok_keluar_penjualan
                // otomatis mencatat pengurangan stok
                // pada tabel kartu_stok
            }

        });

        // ==========================================
        // KEMBALI KE HALAMAN PENJUALAN
        // ==========================================

        return redirect()
            ->route('kasir.penjualan.index')
            ->with(
                'success',
                'Data penjualan berhasil ditambahkan.'
            );
    }


    // ==========================================
    // MENAMPILKAN DETAIL PENJUALAN KASIR
    // ==========================================
    public function show(Request $request, int $id)
    {
        // Mengambil identitas Kasir yang sedang login
        $iduser = (int) $request->session()->get('iduser');

        // Memastikan pengguna memiliki role Kasir
        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 2
        ) {
            abort(403, 'Akses khusus Kasir.');
        }

        // Mengambil transaksi berdasarkan ID Penjualan
        // sekaligus memastikan transaksi milik Kasir
        $hasil = DB::select("
            SELECT *
            FROM v_penjualan
            WHERE idpenjualan = ?
              AND iduser = ?
        ", [$id, $iduser]);

        // Jika transaksi tidak ditemukan atau bukan miliknya
        if (empty($hasil)) {
            abort(404, 'Transaksi penjualan tidak ditemukan.');
        }

        $penjualan = $hasil[0];

        // Mengambil seluruh barang dalam transaksi tersebut
        $detail = DB::select("
            SELECT *
            FROM v_detail_penjualan
            WHERE idpenjualan = ?
            ORDER BY iddetail_penjualan ASC
        ", [$id]);

        return view('kasir.penjualan.show', [
            'penjualan' => $penjualan,
            'detail' => $detail
        ]);
    }

}