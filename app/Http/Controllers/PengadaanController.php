<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaan = DB::select("
            SELECT
                pg.*,
                COALESCE(s.total_pesan, 0) AS total_pesan,
                COALESCE(s.total_diterima, 0) AS total_diterima,
                COALESCE(s.total_sisa, 0) AS total_sisa,
                CASE
                    WHEN COALESCE(s.total_pesan, 0) = 0
                        THEN 'Belum Diterima'
                    WHEN COALESCE(s.total_sisa, 0) = 0
                        THEN 'Selesai'
                    WHEN COALESCE(s.total_diterima, 0) = 0
                        THEN 'Belum Diterima'
                    ELSE 'Diterima Sebagian'
                END AS progres
            FROM v_pengadaan pg
            LEFT JOIN (
                SELECT
                    idpengadaan,
                    SUM(jumlah_pesan) AS total_pesan,
                    SUM(jumlah_sudah_terima) AS total_diterima,
                    SUM(sisa_terima) AS total_sisa
                FROM v_sisa_penerimaan
                GROUP BY idpengadaan
            ) s ON s.idpengadaan = pg.idpengadaan
            ORDER BY pg.idpengadaan DESC
        ");

        return view('admin.pengadaan.index', [
            'pengadaan' => $pengadaan
        ]);
    }

    public function show(int $id)
    {
        $pengadaan = DB::selectOne("
            SELECT *
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (!$pengadaan) {
            abort(404, 'Pengadaan tidak ditemukan.');
        }

        $detail = DB::select("
            SELECT
                idbarang,
                nama_barang,
                jumlah_pesan,
                jumlah_sudah_terima,
                sisa_terima,
                harga_satuan,
                sub_total
            FROM v_sisa_penerimaan
            WHERE idpengadaan = ?
            ORDER BY idbarang ASC
        ", [$id]);

        $ringkasan = DB::selectOne("
            SELECT
                COALESCE(SUM(jumlah_pesan), 0) AS total_pesan,
                COALESCE(SUM(jumlah_sudah_terima), 0) AS total_diterima,
                COALESCE(SUM(sisa_terima), 0) AS total_sisa
            FROM v_sisa_penerimaan
            WHERE idpengadaan = ?
        ", [$id]);

        $totalPesan = (int) $ringkasan->total_pesan;
        $totalDiterima = (int) $ringkasan->total_diterima;
        $totalSisa = (int) $ringkasan->total_sisa;

        $persentase = $totalPesan > 0
            ? min(100, round($totalDiterima * 100 / $totalPesan, 1))
            : 0;

        if ($totalPesan === 0 || $totalDiterima === 0) {
            $progres = 'Belum Diterima';
        } elseif ($totalSisa === 0) {
            $progres = 'Selesai';
        } else {
            $progres = 'Diterima Sebagian';
        }

        $dataPenerimaan = DB::select("
            SELECT
                idpenerimaan,
                created_at,
                username,
                nama_barang,
                jumlah_terima
            FROM v_penerimaan
            WHERE idpengadaan = ?
            ORDER BY idpenerimaan DESC, idbarang ASC
        ", [$id]);

        $riwayat = [];

        foreach ($dataPenerimaan as $item) {
            $idPenerimaan = (int) $item->idpenerimaan;

            if (!isset($riwayat[$idPenerimaan])) {
                $riwayat[$idPenerimaan] = [
                    'idpenerimaan' => $idPenerimaan,
                    'tanggal' => $item->created_at,
                    'petugas' => $item->username,
                    'barang' => [],
                    'jumlah' => 0
                ];
            }

            $riwayat[$idPenerimaan]['barang'][] = [
                'nama' => $item->nama_barang,
                'jumlah' => (int) $item->jumlah_terima
            ];

            $riwayat[$idPenerimaan]['jumlah'] +=
                (int) $item->jumlah_terima;
        }

        return view('admin.pengadaan.show', [
            'pengadaan' => $pengadaan,
            'detail' => $detail,
            'riwayat' => $riwayat,
            'totalPesan' => $totalPesan,
            'totalDiterima' => $totalDiterima,
            'totalSisa' => $totalSisa,
            'persentase' => $persentase,
            'progres' => $progres
        ]);
    }

    public function create(Request $request)
    {
        $iduser = (int) $request->session()->get('iduser');

        if (
            !$iduser ||
            (int) $request->session()->get('idrole') !== 1
        ) {
            abort(403, 'Akses khusus Admin.');
        }

        $vendor = DB::select("
            SELECT *
            FROM vendor
            WHERE status = 1
            ORDER BY nama_vendor ASC
        ");

        $barang = DB::select("
            SELECT
                vb.*,
                b.idbarang AS idbarang,
                b.nama AS nama_barang,
                b.harga AS harga_beli
            FROM v_barang vb
            JOIN barang b
                ON vb.`Nomor Barang` = b.idbarang
            WHERE b.status = 1
            ORDER BY b.nama ASC
        ");

        return view('admin.pengadaan.create', [
            'iduser' => $iduser,
            'username' => $request->session()->get('username'),
            'vendor' => $vendor,
            'barang' => $barang
        ]);
    }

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
            'idvendor' => 'required|integer|exists:vendor,idvendor',
            'detail_barang' => 'required|array|min:1',
            'detail_barang.*.idbarang' =>
                'required|integer|distinct|exists:barang,idbarang',
            'detail_barang.*.jumlah' =>
                'required|integer|min:1'
        ]);

        $persen_ppn = config('maison.ppn_rate', 11);

        DB::transaction(function () use (
            $data,
            $iduser,
            $persen_ppn
        ) {
            $vendor = DB::selectOne("
                SELECT idvendor
                FROM vendor
                WHERE idvendor = ?
                  AND status = 1
            ", [$data['idvendor']]);

            if (!$vendor) {
                throw ValidationException::withMessages([
                    'idvendor' =>
                        'Vendor tidak tersedia atau tidak aktif.'
                ]);
            }

            foreach ($data['detail_barang'] as $detail) {
                $barang = DB::selectOne("
                    SELECT idbarang
                    FROM barang
                    WHERE idbarang = ?
                      AND status = 1
                    FOR UPDATE
                ", [$detail['idbarang']]);

                if (!$barang) {
                    throw ValidationException::withMessages([
                        'detail_barang' =>
                            'Terdapat barang yang tidak tersedia atau tidak aktif.'
                    ]);
                }
            }

            $hasil = DB::select(
                'CALL sp_tambah_pengadaan(?, ?)',
                [
                    $iduser,
                    $data['idvendor']
                ]
            );

            if (!isset($hasil[0]->idpengadaan)) {
                throw ValidationException::withMessages([
                    'detail_barang' =>
                        'Gagal membuat data pengadaan.'
                ]);
            }

            $idpengadaan = (int) $hasil[0]->idpengadaan;

            foreach ($data['detail_barang'] as $detail) {
                $hasilDetail = DB::select(
                    'CALL sp_tambah_detail_pengadaan(?, ?, ?, ?)',
                    [
                        $idpengadaan,
                        $detail['idbarang'],
                        $detail['jumlah'],
                        $persen_ppn
                    ]
                );

                $status = $hasilDetail[0]->status ?? null;

                switch ($status) {
                    case 'BERHASIL':
                        break;

                    case 'PENGADAAN_TIDAK_DITEMUKAN':
                        throw ValidationException::withMessages([
                            'detail_barang' =>
                                'Data pengadaan tidak ditemukan.'
                        ]);

                    case 'BARANG_TIDAK_DITEMUKAN':
                        throw ValidationException::withMessages([
                            'detail_barang' =>
                                'Barang tidak ditemukan.'
                        ]);

                    case 'INPUT_TIDAK_VALID':
                        throw ValidationException::withMessages([
                            'detail_barang' =>
                                'Jumlah atau persentase PPN tidak valid.'
                        ]);

                    default:
                        throw ValidationException::withMessages([
                            'detail_barang' =>
                                'Gagal menyimpan detail pengadaan.'
                        ]);
                }
            }
        });

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', 'Data pengadaan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $pengadaan = DB::selectOne("
            SELECT *
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (!$pengadaan) {
            abort(404, 'Data pengadaan tidak ditemukan.');
        }

        $penerimaan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM penerimaan
            WHERE idpengadaan = ?
        ", [$id]);

        if ($penerimaan->total > 0) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->with(
                    'error',
                    'Pengadaan tidak dapat diedit karena sudah memiliki penerimaan.'
                );
        }

        $vendor = DB::select("
            SELECT *
            FROM vendor
            WHERE status = 1
               OR idvendor = ?
            ORDER BY nama_vendor ASC
        ", [$pengadaan->idvendor]);

        $ringkasan = DB::selectOne("
            SELECT
                subtotal_nilai,
                ppn,
                total_nilai
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        return view('admin.pengadaan.edit', [
            'pengadaan' => $pengadaan,
            'vendor' => $vendor,
            'username' => $pengadaan->username,
            'ringkasan' => $ringkasan
        ]);
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:0,1',
            'idvendor' => 'required|integer|exists:vendor,idvendor'
        ]);

        $pengadaan = DB::selectOne("
            SELECT *
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (!$pengadaan) {
            abort(404, 'Data pengadaan tidak ditemukan.');
        }

        $penerimaan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM penerimaan
            WHERE idpengadaan = ?
        ", [$id]);

        if ($penerimaan->total > 0) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->with(
                    'error',
                    'Pengadaan tidak dapat diperbarui karena sudah memiliki penerimaan.'
                );
        }

        $vendor = DB::selectOne("
            SELECT idvendor
            FROM vendor
            WHERE idvendor = ?
              AND (
                  status = 1
                  OR idvendor = ?
              )
        ", [
            $data['idvendor'],
            $pengadaan->idvendor
        ]);

        if (!$vendor) {
            throw ValidationException::withMessages([
                'idvendor' => 'Vendor yang dipilih tidak aktif.'
            ]);
        }

        $petugas = DB::selectOne("
            SELECT iduser
            FROM pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (!$petugas) {
            abort(404, 'Data pengadaan tidak ditemukan.');
        }

        DB::statement(
            'CALL sp_update_pengadaan(?, ?, ?, ?)',
            [
                $id,
                $data['status'],
                $petugas->iduser,
                $data['idvendor']
            ]
        );

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', 'Data pengadaan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $pengadaan = DB::selectOne("
            SELECT idpengadaan
            FROM v_pengadaan
            WHERE idpengadaan = ?
        ", [$id]);

        if (!$pengadaan) {
            abort(404, 'Data pengadaan tidak ditemukan.');
        }

        $penerimaan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM penerimaan
            WHERE idpengadaan = ?
        ", [$id]);

        if ($penerimaan->total > 0) {
            return redirect()
                ->route('admin.pengadaan.index')
                ->with(
                    'error',
                    'Pengadaan tidak dapat dihapus karena sudah memiliki penerimaan.'
                );
        }

        DB::transaction(function () use ($id) {
            DB::statement(
                'CALL sp_hapus_pengadaan(?)',
                [$id]
            );
        });

        return redirect()
            ->route('admin.pengadaan.index')
            ->with('success', 'Data pengadaan berhasil dihapus.');
    }
}
