<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenerimaanController extends Controller
{
    // Menampilkan daftar penerimaan
    public function index(Request $request)
    {
        if (
            !(int) $request->session()->get('iduser') ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        $penerimaan = DB::select("
            SELECT *
            FROM v_penerimaan
            ORDER BY idpenerimaan DESC
        ");

        return view('admin.penerimaan.index', [
            'penerimaan' => $penerimaan
        ]);
    }

    // Menampilkan form tambah penerimaan
    public function create(Request $request)
    {
        $iduser = (int) $request->session()->get('iduser');

        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Mengambil pengadaan aktif yang masih memiliki sisa
        $pengadaan = DB::select("
            SELECT *
            FROM v_pengadaan pg
            WHERE pg.status_label = 'Aktif'
              AND EXISTS (
                  SELECT 1
                  FROM v_sisa_penerimaan sp
                  WHERE sp.idpengadaan = pg.idpengadaan
                    AND sp.sisa_terima > 0
              )
            ORDER BY pg.idpengadaan DESC
        ");

        return view('admin.penerimaan.create', [
            'pengadaan' => $pengadaan,
            'iduser' => $iduser,
            'username' => $request->session()->get('username')
        ]);
    }

    // Menyimpan penerimaan beserta detail barang
    public function store(Request $request)
    {
        $iduser = (int) $request->session()->get('iduser');

        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        $data = $request->validate([
            'idpengadaan' =>
                'required|integer|exists:pengadaan,idpengadaan',

            'detail' =>
                'required|array|min:1',

            'detail.*.idbarang' =>
                'required|integer|distinct|exists:barang,idbarang',

            'detail.*.jumlah_terima' =>
                'required|integer|min:1',

            'detail.*.harga_satuan_terima' =>
                'nullable|integer|min:0'
        ]);

        DB::transaction(function () use ($data, $iduser) {

            // Mengunci pengadaan
            $pengadaan = DB::selectOne("
                SELECT idpengadaan
                FROM pengadaan
                WHERE idpengadaan = ?
                  AND status = 1
                FOR UPDATE
            ", [$data['idpengadaan']]);

            if (!$pengadaan) {
                throw ValidationException::withMessages([
                    'idpengadaan' =>
                        'Pengadaan tidak ditemukan atau tidak aktif.'
                ]);
            }

            $detailValid = [];

            foreach ($data['detail'] as $item) {

                // Mengambil barang dan sisa penerimaan
                $barang = DB::selectOne("
                    SELECT
                        sp.idbarang,
                        sp.nama_barang,
                        sp.harga_satuan,
                        sp.sisa_terima
                    FROM v_sisa_penerimaan sp
                    JOIN v_barang b
                        ON b.`Nomor Barang` = sp.idbarang
                    WHERE sp.idpengadaan = ?
                      AND sp.idbarang = ?
                      AND b.`Status` = 1
                ", [
                    $data['idpengadaan'],
                    $item['idbarang']
                ]);

                if (!$barang) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Barang tidak sesuai pengadaan atau tidak aktif.'
                    ]);
                }

                $sisa = (int) $barang->sisa_terima;
                $jumlah = (int) $item['jumlah_terima'];

                if ($sisa <= 0 || $jumlah > $sisa) {
                    throw ValidationException::withMessages([
                        'detail' =>
                            'Penerimaan ' . $barang->nama_barang .
                            ' melebihi sisa pesanan. Sisa: ' .
                            max(0, $sisa) . '.'
                    ]);
                }

                $detailValid[] = [
                    'idbarang' => (int) $barang->idbarang,
                    'jumlah_terima' => $jumlah,
                    'harga_satuan_terima' =>
                        (int) $barang->harga_satuan
                ];
            }

            // Menyimpan header melalui Stored Procedure
            $hasil = DB::select(
                'CALL sp_tambah_penerimaan(?, ?)',
                [
                    $data['idpengadaan'],
                    $iduser
                ]
            );

            if (!isset($hasil[0]->idpenerimaan)) {
                throw new \RuntimeException(
                    'Gagal membuat transaksi penerimaan.'
                );
            }

            $idpenerimaan = (int) $hasil[0]->idpenerimaan;

            // Menyimpan detail melalui Stored Procedure
            foreach ($detailValid as $item) {

                DB::statement(
                    'CALL sp_tambah_detail_penerimaan(?, ?, ?, ?)',
                    [
                        $idpenerimaan,
                        $item['idbarang'],
                        $item['jumlah_terima'],
                        $item['harga_satuan_terima']
                    ]
                );

                // Trigger trg_stok_masuk mencatat stok masuk
            }
        });

        return redirect()
            ->route('admin.penerimaan.index')
            ->with(
                'success',
                'Data penerimaan berhasil ditambahkan.'
            );
    }

    // Menampilkan form edit penerimaan
    public function edit(Request $request, int $id)
    {
        if (
            !(int) $request->session()->get('iduser') ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Mengambil informasi penerimaan dari VIEW
        $penerimaan = DB::selectOne("
            SELECT *
            FROM v_penerimaan
            WHERE idpenerimaan = ?
        ", [$id]);

        if (!$penerimaan) {
            abort(404, 'Data penerimaan tidak ditemukan.');
        }

        // Mengambil detail barang untuk diedit
        $detail = DB::select("
            SELECT
                dp.iddetail_penerimaan,
                dp.idpenerimaan,
                dp.idbarang,
                b.nama AS nama_barang,
                dp.jumlah_terima,
                dp.harga_satuan_terima
            FROM detail_penerimaan dp
            JOIN barang b
                ON dp.idbarang = b.idbarang
            WHERE dp.idpenerimaan = ?
            ORDER BY dp.iddetail_penerimaan ASC
        ", [$id]);

        return view('admin.penerimaan.edit', [
            'penerimaan' => $penerimaan,
            'detail' => $detail
        ]);
    }

    // Mengubah jumlah penerimaan
    public function update(Request $request, int $id)
    {
        if (
            !(int) $request->session()->get('iduser') ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        $data = $request->validate([
            'iddetail_penerimaan' =>
                'required|integer|exists:detail_penerimaan,iddetail_penerimaan',

            'jumlah_terima' =>
                'required|integer|min:1|max:2147483647'
        ]);

        DB::transaction(function () use ($data, $id) {

            $detail = DB::selectOne("
                SELECT
                    dp.iddetail_penerimaan,
                    dp.idpenerimaan,
                    dp.idbarang,
                    p.idpengadaan
                FROM detail_penerimaan dp
                JOIN penerimaan p
                    ON dp.idpenerimaan = p.idpenerimaan
                WHERE dp.iddetail_penerimaan = ?
                AND dp.idpenerimaan = ?
            ", [
                $data['iddetail_penerimaan'],
                $id
            ]);

            if (!$detail) {
                throw ValidationException::withMessages([
                    'iddetail_penerimaan' =>
                        'Barang tidak sesuai dengan penerimaan.'
                ]);
            }

            // Mengunci pengadaan asal
            $pengadaan = DB::selectOne("
                SELECT idpengadaan
                FROM pengadaan
                WHERE idpengadaan = ?
                FOR UPDATE
            ", [$detail->idpengadaan]);

            if (!$pengadaan) {
                throw ValidationException::withMessages([
                    'iddetail_penerimaan' =>
                        'Pengadaan asal tidak ditemukan.'
                ]);
            }

            // Mengunci penerimaan
            $penerimaan = DB::selectOne("
                SELECT idpenerimaan
                FROM penerimaan
                WHERE idpenerimaan = ?
                AND idpengadaan = ?
                FOR UPDATE
            ", [$id, $detail->idpengadaan]);

            if (!$penerimaan) {
                throw ValidationException::withMessages([
                    'iddetail_penerimaan' =>
                        'Penerimaan tidak ditemukan.'
                ]);
            }

            // Mengunci detail penerimaan
            $detailTerkunci = DB::selectOne("
                SELECT iddetail_penerimaan
                FROM detail_penerimaan
                WHERE iddetail_penerimaan = ?
                AND idpenerimaan = ?
                AND idbarang = ?
                FOR UPDATE
            ", [
                $data['iddetail_penerimaan'],
                $id,
                $detail->idbarang
            ]);

            if (!$detailTerkunci) {
                throw ValidationException::withMessages([
                    'iddetail_penerimaan' =>
                        'Detail penerimaan telah berubah.'
                ]);
            }

            // Mengunci barang
            $barang = DB::selectOne("
                SELECT idbarang
                FROM barang
                WHERE idbarang = ?
                FOR UPDATE
            ", [$detail->idbarang]);

            if (!$barang) {
                throw ValidationException::withMessages([
                    'iddetail_penerimaan' =>
                        'Barang tidak ditemukan.'
                ]);
            }

            // Memanggil Stored Procedure
            $hasil = DB::select(
                'CALL sp_update_detail_penerimaan(?, ?)',
                [
                    $data['iddetail_penerimaan'],
                    $data['jumlah_terima']
                ]
            );

            $status = $hasil[0]->status ?? 'GAGAL';

            if (
                !isset($hasil[0]->berhasil) ||
                (int) $hasil[0]->berhasil !== 1
            ) {
                $pesan = match ($status) {
                    'JUMLAH_TIDAK_VALID' =>
                        'Jumlah penerimaan minimal 1.',

                    'DETAIL_TIDAK_DITEMUKAN' =>
                        'Detail penerimaan tidak ditemukan.',

                    'MELEBIHI_JUMLAH_PESANAN' =>
                        'Jumlah penerimaan melebihi jumlah pesanan.',

                    'BARANG_SUDAH_DIRETUR' =>
                        'Jumlah penerimaan tidak boleh kurang dari jumlah barang yang sudah diretur.',

                    'STOK_TIDAK_CUKUP' =>
                        'Stok barang tidak mencukupi untuk koreksi penerimaan.',

                    default =>
                        'Gagal memperbarui detail penerimaan.'
                };

                throw ValidationException::withMessages([
                    'jumlah_terima' => $pesan
                ]);
            }

            // Trigger otomatis mencatat koreksi stok
        });

        return redirect()
            ->route('admin.penerimaan.index')
            ->with(
                'success',
                'Jumlah penerimaan berhasil diperbarui.'
            );
    }
    
    // Mengambil detail pengadaan untuk form tambah
    public function getDetailPengadaan(Request $request, int $id)
    {
        if (
            !(int) $request->session()->get('iduser') ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        // Memastikan pengadaan masih aktif
        $pengadaan = DB::selectOne("
            SELECT idpengadaan
            FROM v_pengadaan
            WHERE idpengadaan = ?
              AND status_label = 'Aktif'
        ", [$id]);

        if (!$pengadaan) {
            return response()->json([], 404);
        }

        $detail = DB::select("
            SELECT *
            FROM v_sisa_penerimaan
            WHERE idpengadaan = ?
            ORDER BY iddetail_pengadaan ASC
        ", [$id]);

        return response()->json($detail);
    }
}
