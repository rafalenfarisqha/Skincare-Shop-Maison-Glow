<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturController extends Controller
{
    // menampilkan daftar retur
    public function index()
    {
        // Mengambil data retur dari View
        $retur = DB::select("
            SELECT *
            FROM v_retur
            ORDER BY idretur DESC
        ");

        return view('admin.retur.index', [
            'retur' => $retur
        ]);
    }

    // ==========================================
    // MENAMPILKAN FORM TAMBAH RETUR
    // ==========================================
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

        // Mengambil daftar penerimaan beserta vendor
        $penerimaan = DB::select("
            SELECT
                p.idpenerimaan,
                p.created_at,
                v.nama_vendor
            FROM penerimaan p
            JOIN pengadaan pg
                ON p.idpengadaan = pg.idpengadaan
            JOIN vendor v
                ON pg.idvendor = v.idvendor
            ORDER BY p.idpenerimaan DESC
        ");

        // Mengambil detail barang yang masih dapat diretur
        $idpenerimaan = $request->query('idpenerimaan');
        $barang = [];

        if (
            $idpenerimaan !== null &&
            ctype_digit((string) $idpenerimaan)
        ) {
            $barang = DB::select("
                SELECT *
                FROM v_barang_retur
                WHERE idpenerimaan = ?
                  AND sisa_bisa_retur > 0
                ORDER BY nama_barang ASC
            ", [$idpenerimaan]);
        }

        return view('admin.retur.create', [
            'penerimaan' => $penerimaan,
            'barang' => $barang,
            'idpenerimaan' => $idpenerimaan,
            'iduser' => $iduser,
            'username' => $username
        ]);
    }

    // ==========================================
    // MENYIMPAN TRANSAKSI RETUR
    // ==========================================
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

        // Validasi data retur
        // iduser tidak lagi diambil dari form
        $request->validate([
            'idpenerimaan' =>
                'required|integer|exists:penerimaan,idpenerimaan',

            'detail' =>
                'required|array|min:1',

            'detail.*.iddetail_penerimaan' =>
                'required|integer|distinct|exists:detail_penerimaan,iddetail_penerimaan',

            'detail.*.jumlah' =>
                'required|integer|min:1',

            'detail.*.alasan' =>
                'required|string|max:200'
        ]);

        // Transaksi retur dan perubahan stok
        // disimpan dalam satu transaksi database
        DB::transaction(function () use ($request, $iduser) {

            // Mengumpulkan rincian retur
            $detailValid = [];
            $jumlahPerBarang = [];

            foreach ($request->detail as $item) {

                // Mengambil barang dari View Retur
                $hasil = DB::select("
                    SELECT *
                    FROM v_barang_retur
                    WHERE iddetail_penerimaan = ?
                      AND idpenerimaan = ?
                ", [
                    $item['iddetail_penerimaan'],
                    $request->idpenerimaan
                ]);

                $barang = $hasil[0] ?? null;

                if (!$barang) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Barang tidak sesuai dengan penerimaan.'
                    ]);
                }

                $idbarang = (int) $barang->idbarang;

                $detailValid[] = [
                    'iddetail_penerimaan' =>
                        (int) $item['iddetail_penerimaan'],

                    'idbarang' => $idbarang,

                    'jumlah' => (int) $item['jumlah'],

                    'alasan' => $item['alasan']
                ];

                // Menjumlahkan retur untuk setiap barang
                if (!isset($jumlahPerBarang[$idbarang])) {
                    $jumlahPerBarang[$idbarang] = 0;
                }

                $jumlahPerBarang[$idbarang] +=
                    (int) $item['jumlah'];
            }

            // ==========================================
            // MENGUNCI BARANG SELAMA PEMERIKSAAN STOK
            // ==========================================
            $ids = array_keys($jumlahPerBarang);
            sort($ids);

            foreach ($ids as $idbarang) {
                DB::select("
                    SELECT idbarang
                    FROM barang
                    WHERE idbarang = ?
                    FOR UPDATE
                ", [$idbarang]);
            }

            // ==========================================
            // MEMERIKSA SISA JUMLAH YANG DAPAT DIRETUR
            // ==========================================
            foreach ($detailValid as $item) {

                $hasil = DB::select("
                    SELECT sisa_bisa_retur
                    FROM v_barang_retur
                    WHERE iddetail_penerimaan = ?
                ", [
                    $item['iddetail_penerimaan']
                ]);

                $sisa = (int) (
                    $hasil[0]->sisa_bisa_retur ?? 0
                );

                if ($item['jumlah'] > $sisa) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Jumlah retur melebihi sisa barang yang dapat diretur.'
                    ]);
                }
            }

            // ==========================================
            // MEMERIKSA STOK AKTUAL PER BARANG
            // ==========================================
            foreach ($jumlahPerBarang as $idbarang => $jumlah) {

                $hasilStok = DB::select("
                    SELECT fn_stok_sekarang(?) AS stok
                ", [$idbarang]);

                $stok = (int) $hasilStok[0]->stok;

                if ($jumlah > $stok) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Stok barang tidak mencukupi untuk retur.'
                    ]);
                }
            }

            // ==========================================
            // MEMBUAT HEADER RETUR MELALUI SP
            // ==========================================
            // Parameter:
            // 1. ID penerimaan
            // 2. ID Admin dari session login

            $hasilRetur = DB::select(
                'CALL sp_tambah_retur(?, ?)',
                [
                    $request->idpenerimaan,
                    $iduser
                ]
            );

            // Mengambil ID retur yang baru dibuat
            $idretur = (int) $hasilRetur[0]->idretur;

            // ==========================================
            // MENYIMPAN DETAIL RETUR MELALUI SP
            // ==========================================
            foreach ($detailValid as $item) {

                DB::statement(
                    'CALL sp_tambah_detail_retur(?, ?, ?, ?)',
                    [
                        $item['jumlah'],
                        $item['alasan'],
                        $idretur,
                        $item['iddetail_penerimaan']
                    ]
                );
            }

            // Trigger trg_stok_keluar_retur
            // otomatis mencatat pengurangan stok
        });

        return redirect()
            ->route('admin.retur.index')
            ->with(
                'success',
                'Data retur berhasil ditambahkan.'
            );
    }
}