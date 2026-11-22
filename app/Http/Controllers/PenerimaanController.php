<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenerimaanController extends Controller
{
    // menampilkan daftar penerimaan
    public function index()
    {
        // Mengambil daftar penerimaan dari View
        $penerimaan = DB::select("
            SELECT *
            FROM v_penerimaan
            ORDER BY idpenerimaan DESC
        ");

        return view('admin.penerimaan.index', [
            'penerimaan' => $penerimaan
        ]);
    }

    // menampilkan form tambah penerimaan
    public function create(Request $request)
    {
        // Mengambil identitas Admin dari session login
        $iduser = (int) $request->session()->get('iduser');
        $username = $request->session()->get('username');

        // Memastikan pengguna memiliki role Admin
        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Mengambil pengadaan yang masih aktif
        $pengadaan = DB::select("
            SELECT *
            FROM v_pengadaan
            WHERE status = '1'
            ORDER BY idpengadaan DESC
        ");

        // Mengambil barang yang masih aktif
        $barang = DB::select("
            SELECT *
            FROM barang
            WHERE status = '1'
            ORDER BY nama ASC
        ");

        return view('admin.penerimaan.create', [
            'pengadaan' => $pengadaan,
            'barang' => $barang,
            'iduser' => $iduser,
            'username' => $username
        ]);
    }

    // menyimpan penerimaan baru
    public function store(Request $request)
    {
        // Mengambil ID Admin yang sedang login
        $iduser = (int) $request->session()->get('iduser');

        // Memastikan pengguna memiliki role Admin
        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Validasi input penerimaan
        // ID petugas tidak lagi diambil dari form
        $request->validate([
            'idpengadaan' =>
                'required|integer|exists:pengadaan,idpengadaan',

            'detail' =>
                'required|array|min:1',

            'detail.*.idbarang' =>
                'required|integer|distinct|exists:barang,idbarang',

            'detail.*.jumlah_terima' =>
                'required|integer|min:1',

            'detail.*.harga_satuan_terima' =>
                'required|integer|min:0'
        ]);

        // Menyimpan header dan detail penerimaan
        // dalam satu transaksi database
        DB::transaction(function () use ($request, $iduser) {

            // mastiin pengadaan yang dipilih masih aktif
            $hasilPengadaan = DB::select("
                SELECT idpengadaan
                FROM pengadaan
                WHERE idpengadaan = ?
                  AND status = '1'
            ", [
                $request->idpengadaan
            ]);

            if (empty($hasilPengadaan)) {
                throw ValidationException::withMessages([
                    'idpengadaan' =>
                        'Pengadaan tidak ditemukan atau sudah tidak aktif.'
                ]);
            }

            // mastiin barang yang dipilih berasal dari pengadaan yang dipilih
            foreach ($request->detail as $item) {

                $hasilBarang = DB::select("
                    SELECT b.idbarang
                    FROM detail_pengadaan dp
                    JOIN barang b
                      ON b.idbarang = dp.idbarang
                    WHERE dp.idpengadaan = ?
                      AND dp.idbarang = ?
                      AND b.status = '1'
                    LIMIT 1
                ", [
                    $request->idpengadaan,
                    $item['idbarang']
                ]);

                if (empty($hasilBarang)) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Barang penerimaan harus berasal dari pengadaan yang dipilih dan masih aktif.'
                    ]);
                }
            }

            // inii buat header penerimaan melalui SP, detailnya nanti di loop
            // Urutan parameter:
            // 1. ID Pengadaan
            // 2. ID Admin dari session

            $hasil = DB::select(
                'CALL sp_tambah_penerimaan(?, ?)',
                [
                    $request->idpengadaan,
                    $iduser
                ]
            );

            // Mengambil ID penerimaan yang baru dibuat
            $idpenerimaan = (int) $hasil[0]->idpenerimaan;

            // menyimpan detail penerimaan melalui SP
            foreach ($request->detail as $item) {

                DB::statement(
                    'CALL sp_tambah_detail_penerimaan(?, ?, ?, ?)',
                    [
                        $idpenerimaan,
                        $item['idbarang'],
                        $item['jumlah_terima'],
                        $item['harga_satuan_terima']
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.penerimaan.index')
            ->with(
                'success',
                'Data penerimaan berhasil ditambahkan.'
            );
    }

    // mengambil detail pengadaan untuk ditampilkan di form penerimaan
    public function getDetailPengadaan(
        Request $request,
        int $id
    ) {
        // Memastikan pengguna adalah Admin
        if (
            !(int) $request->session()->get('iduser') ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Mengambil detail barang melalui View
        $detail = DB::select("
            SELECT *
            FROM v_detail_pengadaan
            WHERE idpengadaan = ?
            ORDER BY iddetail_pengadaan ASC
        ", [$id]);

        return response()->json($detail);
    }
}