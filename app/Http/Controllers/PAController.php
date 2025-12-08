<?php

namespace App\Http\Controllers;

use App\Models\mt_kode_header;
use App\Models\ts_layanan_header;
use App\Models\ts_layanan_detail;
use App\Models\mt_pasien_donor;

use App\Models\assesmenawal_dokter;
use App\Models\tb_stok_darah;
use App\Models\tb_tampungan_label;
use App\Models\ts_retur_header;
use App\Models\ts_upload_hasil_pa;


use App\Models\ts_retur_detail;
use App\Models\ts_layanan_detail_tambahan;
use Mike42\Escpos\EscposImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\ImagickEscposImage;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;

use Mike42\Escpos\Printer;
use Fpdf;
use Carbon\Carbon;
use simitsdk\phpjasperxml\PHPJasperXML;
use PHPJasper\PHPJasper;
use Illuminate\Support\Facades\Http;
use mysqli;


class PAController extends Controller
{
    public function index()
    {
        $unit = auth()->user()->unit;
        $user = auth()->user()->username;
        $now = Carbon::now()->format('Y-m-d');
        $tgl_masuk_x = date('Y-m-d', strtotime('-2 days', strtotime($now)));
        $pasiend = DB::connection('mysql2')->select('SELECT * FROM mt_pasien_donor');
        $stok = DB::select('SELECT 
        a.nomor_kantong,
        a.goldar,
        a.stock_current,
        a.jenis,
        a.stock_in,
        a.stock_out,
        a.tanggal_exp
        FROM tb_stok_darah a
        ');
        $pasienkunjunganrs = DB::select(
            'SELECT * FROM (
                     SELECT
                           a.tgl_masuk,
                           a.kelas,
                           b.kelas_unit,
                           a.kode_kunjungan,
                           fc_nama_unit1(a.kode_unit) AS nama_unit,
                           a.no_rm,
                           fc_nama_px(a.no_rm) AS nama_px,
                           fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dokter,
                           a.kode_paramedis,
                           a.kode_penjamin,
                           fc_NAMA_PENJAMIN2(a.kode_penjamin) AS nama_penjamin,
                           fc_alamat4(a.no_rm) AS alamat,
                           d.diag_00 AS DIAGX,
                           c.jenis_kelamin,
                           a.counter,
                           a.status_kunjungan,
                           0 AS orderan
                            FROM ts_kunjungan a
                            INNER JOIN mt_unit b ON b.kode_unit = a.kode_unit
                            INNER JOIN mt_pasien c ON c.no_rm = a.no_rm
                            INNER JOIN di_pasien_diagnosa_frunit d ON d.kode_kunjungan = a.kode_kunjungan
                            WHERE DATE(a.tgl_masuk) BETWEEN ? AND ?
                            AND a.status_kunjungan NOT IN (8,11,2)
                            
                            UNION 
                            
                            SELECT
                           a.tgl_masuk,
                           a.kelas,
                           b.kelas_unit,
                           a.kode_kunjungan,
                           fc_nama_unit1(a.kode_unit) AS nama_unit,
                           a.no_rm,
                           fc_nama_px(a.no_rm) AS nama_px,
                           fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dokter,
                           a.kode_paramedis,
                           a.kode_penjamin,
                           fc_NAMA_PENJAMIN2(a.kode_penjamin) AS nama_penjamin,
                           fc_alamat4(a.no_rm) AS alamat,
                           d.diag_00 AS DIAGX,
                           c.jenis_kelamin,
                           a.counter,
                           a.status_kunjungan,
                           1 AS orderan
                            FROM ts_kunjungan a
                            INNER JOIN mt_unit b ON b.kode_unit = a.kode_unit
                            INNER JOIN mt_pasien c ON c.no_rm = a.no_rm
                            INNER JOIN di_pasien_diagnosa_frunit d ON d.kode_kunjungan = a.kode_kunjungan
                            INNER JOIN ts_layanan_header_order e ON e.kode_kunjungan = a.kode_kunjungan AND e.kode_unit = ?
                            WHERE DATE(a.tgl_masuk) BETWEEN ? AND ?
                            AND a.status_kunjungan NOT IN (8,11)
                            AND e.status_order = 1
                            
                            UNION 
                            
                            SELECT
                           a.tgl_masuk,
                           a.kelas,
                           b.kelas_unit,
                           a.kode_kunjungan,
                           fc_nama_unit1(a.kode_unit) AS nama_unit,
                           a.no_rm,
                           fc_nama_px(a.no_rm) AS nama_px,
                           fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dokter,
                           a.kode_paramedis,
                           a.kode_penjamin,
                           fc_NAMA_PENJAMIN2(a.kode_penjamin) AS nama_penjamin,
                           fc_alamat4(a.no_rm) AS alamat,
                           IFNULL(diag_00,"-") AS DIAGX,
                           c.jenis_kelamin,
                           a.counter,
                           a.status_kunjungan,
                           0 AS orderan
                            FROM ts_kunjungan a
                            INNER JOIN mt_unit b ON b.kode_unit = a.kode_unit
                            INNER JOIN mt_pasien c ON c.no_rm = a.no_rm
                            LEFT OUTER JOIN di_pasien_diagnosa_frunit d ON d.kode_kunjungan = a.kode_kunjungan
                            WHERE a.status_kunjungan = 1
                            
                            )q
                            ORDER BY orderan DESC ,kelas_unit,nama_px',
            [$now, $now, $unit, $now, $now]
        );

        // $pasienorderbnd = DB::select("CALL SP_RIWAYAT_LAYANAN_LABORATORIUM('3011','$now','$now','');");
        $pasienorderpa = DB::select("CALL SP_RIWAYAT_LAYANAN_LABORATORIUM('3020','$now','$now','');");


        return view('pa.index', [
            'title' => 'SIRAMAH | PATOLOGI ANATOMI',
            'unit' => $unit,
            'pasienkunjunganrs' => $pasienkunjunganrs,
            'pasienorderpa' => $pasienorderpa,
            'pasiend' => $pasiend,

            'user' => $user,
            'stok' => $stok



        ]);
        # code...

    }
    public function riwayatpasienpat(Request $request)
    {
        $riwayat = DB::select("CALL SP_RIWAYAT_LAYANAN_RADIOLOGI_PASIEN('3020','$request->norm')");
        return view('pa.riwayatpasien', [
            'riwayat' => $riwayat
        ]);
    }

    public function caritanggalpat(Request $request)
    {
        $unit = auth()->user()->unit;

        $pasienorderpat = DB::select("CALL SP_RIWAYAT_LAYANAN_LABORATORIUM('$unit','$request->tgl_entry','$request->tgl_entry1','$request->no_rm');");

        return view('pa.ordertable', [
            'title' => 'SIRAMAH | BANK PATOLOGI ANATOMI',
            'pasienorderpat' => $pasienorderpat,
            'unit' => $unit,
        ]);
    }
    public function caripasienpendaftaranpat(Request $request)
    {
        $unit = auth()->user()->unit;
        $pasienkunjunganrs = DB::select(
            'SELECT * FROM (
                SELECT
                      a.tgl_masuk,
                      a.kelas,
                      b.kelas_unit,
                      a.kode_kunjungan,
                      fc_nama_unit1(a.kode_unit) AS nama_unit,
                      a.no_rm,
                      fc_nama_px(a.no_rm) AS nama_px,
                      fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dokter,
                      a.kode_paramedis,
                      a.kode_penjamin,
                      fc_NAMA_PENJAMIN2(a.kode_penjamin) AS nama_penjamin,
                      fc_alamat4(a.no_rm) AS alamat,
                      d.diag_00 AS DIAGX,
                      c.jenis_kelamin,
                      a.counter,
                      a.status_kunjungan,
                      0 AS orderan
                       FROM ts_kunjungan a
                       INNER JOIN mt_unit b ON b.kode_unit = a.kode_unit
                       INNER JOIN mt_pasien c ON c.no_rm = a.no_rm
                       INNER JOIN di_pasien_diagnosa_frunit d ON d.kode_kunjungan = a.kode_kunjungan
                       WHERE DATE(a.tgl_masuk) BETWEEN ? AND ?
                       AND b.kelas_unit NOT IN(4,2)
                       AND a.status_kunjungan NOT IN (8,11,2)
                       
                       UNION 
                       
                       SELECT
                      a.tgl_masuk,
                      a.kelas,
                      b.kelas_unit,
                      a.kode_kunjungan,
                      fc_nama_unit1(a.kode_unit) AS nama_unit,
                      a.no_rm,
                      fc_nama_px(a.no_rm) AS nama_px,
                      fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dokter,
                      a.kode_paramedis,
                      a.kode_penjamin,
                      fc_NAMA_PENJAMIN2(a.kode_penjamin) AS nama_penjamin,
                      fc_alamat4(a.no_rm) AS alamat,
                      d.diag_00 AS DIAGX,
                      c.jenis_kelamin,
                      a.counter,
                      a.status_kunjungan,
                      1 AS orderan
                       FROM ts_kunjungan a
                       INNER JOIN mt_unit b ON b.kode_unit = a.kode_unit
                       INNER JOIN mt_pasien c ON c.no_rm = a.no_rm
                       INNER JOIN di_pasien_diagnosa_frunit d ON d.kode_kunjungan = a.kode_kunjungan
                       INNER JOIN ts_layanan_header_order e ON e.kode_kunjungan = a.kode_kunjungan AND e.kode_unit = ?
                       WHERE DATE(a.tgl_masuk) BETWEEN ? AND ?
                       AND b.kelas_unit NOT IN(4,2)
                       AND a.status_kunjungan NOT IN (8,11)
                       AND e.status_order = 1
                       
                       UNION 
                       
                       SELECT
                      a.tgl_masuk,
                      a.kelas,
                      b.kelas_unit,
                      a.kode_kunjungan,
                      fc_nama_unit1(a.kode_unit) AS nama_unit,
                      a.no_rm,
                      fc_nama_px(a.no_rm) AS nama_px,
                      fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dokter,
                      a.kode_paramedis,
                      a.kode_penjamin,
                      fc_NAMA_PENJAMIN2(a.kode_penjamin) AS nama_penjamin,
                      fc_alamat4(a.no_rm) AS alamat,
                      IFNULL(diag_00,"-") AS DIAGX,
                      c.jenis_kelamin,
                      a.counter,
                      a.status_kunjungan,
                      0 AS orderan
                       FROM ts_kunjungan a
                       INNER JOIN mt_unit b ON b.kode_unit = a.kode_unit
                       INNER JOIN mt_pasien c ON c.no_rm = a.no_rm
                       LEFT OUTER JOIN di_pasien_diagnosa_frunit d ON d.kode_kunjungan = a.kode_kunjungan
                       WHERE
                       b.kelas_unit = 2
                       AND a.status_kunjungan = 1
                       
                       )q
                       ORDER BY orderan DESC ,kelas_unit,nama_px',
            [$request->tgl_kunjungann, $request->tgl_kunjungan, $unit, $request->tgl_kunjungann, $request->tgl_kunjungan]
        );
        $tgl = $request->tgl_kunjungan;


        $orderpoli = DB::select('SELECT
        a.*
        ,fc_nama_px(no_rm) AS nama_pasien
        ,fc_NAMA_PENJAMIN2(kode_penjaminx) AS penjamin
        FROM ts_layanan_header_order a
        WHERE DATE(a.tgl_entry) = ? AND a.status_layanan = 1 AND a.kode_unit = ?', [$tgl, $unit]);
        return view('pa.tablependaftaran', [
            'title' => 'SIRAMAH | BANK PATOLOGI ANATOMI',
            'pasienkunjunganrs' => $pasienkunjunganrs,
            'orderpoli' => $orderpoli
        ]);
    }
    public function caripasienscan(Request $request)
    {
        $unit = auth()->user()->unit;
        $norm = $request->norm;

        $p = DB::select('SELECT * FROM mt_pasien WHERE no_rm = ?', [$norm]);
        // $s = DB::connection('mysql2')->select('SELECT * FROM ts_upload_hasil_pa WHERE no_rm = ?', [$norm]);
        $s = DB::select('SELECT * FROM ts_upload_hasil_pa WHERE no_rm = ?', [$norm]);

        return view('pa.pasienscan', [
            'title' => 'SIRAMAH | PATOLOGI ANATOMI',
            'p' => $p,
            's' => $s


        ]);
    }

    public function caririwayatexpat(Request $request)
    {
        $unit = auth()->user()->unit;

        $riwayat = DB::select('SELECT a.kode_header,a.id_detail,a.id_header,a.kode_kunjungan,a.unit_asal,a.validasi,fc_nama_px(a.no_rm) AS nama_pasien, a.no_rm  FROM ts_hasil_expertisi_pa a WHERE tgl_baca BETWEEN ? AND ?', [$request->tgl_ex, $request->tgl_ex1]);
        return view('pa.riwayatexpat', [
            'title' => 'SIRAMAH |  PATOLOGI ANATOMI',
            'riwayat' => $riwayat,
            'unit' => $unit,
        ]);
    }
    public function terpilihpasienpat(Request $request)

    {
        $all = $request->all();
        $unit = auth()->user()->unit;
        $diagx = $request->diagx;
        $pasienkunjungan = DB::select('SELECT DISTINCT 
        a.no_rm,
        fc_nama_px(a.no_rm) AS nama_px,
        fc_nama_unit1(a.kode_unit) AS nama_unit,
        a.kode_unit,
        b.KELAS_UNIT,
        a.kelas,
        a.kode_kunjungan,
        a.kode_penjamin,
        fc_alamat4(a.no_rm) AS alamat,
        fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_paramedis,
        a.kode_paramedis AS Dokter,
        fc_umur(a.no_rm) AS Umur,
        fc_NAMA_PENJAMIN2(a.kode_penjamin) AS nama_penjamin
        FROM ts_kunjungan a
        INNER JOIN mt_unit b ON b.kode_unit = a.kode_unit
        LEFT OUTER JOIN di_pasien_diagnosa_frunit d ON d.no_rm = a.no_rm
        WHERE a.kode_kunjungan = ?
        AND a.status_kunjungan = 1', [$request->kode_kunjungan]);

        $layananpat = DB::select('SELECT b.kode_tarif_detail AS kode, a.nama_tarif AS Tindakan, b.tarif_penunjang AS tarif FROM mt_tarif_header a INNER JOIN mt_tarif_detail b ON b.kode_tarif_header = a.kode_tarif_header WHERE a.USER_INPUT_ID ="1" AND  a.kelompok_tarif_id IN (56) AND b.tarif_penunjang <> 0 AND b.act = 1 AND b.kelas_tarif = ?', [$request->kelas]);


        return view('pa.pasienpilihan', [
            'title' => 'SIRAMAH | BANK DARAH',
            'layananpat' => $layananpat,
            'index' => $request->index,
            'pasienkunjungan' => $pasienkunjungan,

            'diagx' => $diagx,
            'unit' => $unit,
        ]);
    }

    public function sendResponse($message, $data, $code = 200)
    {
        $response = [
            'response' => $data,
            'metadata' => [
                'message' => $message,
                'code' => $code,
            ],
        ];
        return response()->json($response, $code);
    }
    public function sendError($error, $code = 404)
    {
        $response = [
            'metadata' => [
                'message' => $error,
                'code' => $code,
            ],
        ];
        return response()->json($response, $code);
    }
    public function returorderpat(Request $request)
    {
        $dt = Carbon::now()->timezone('Asia/Jakarta');

        $date = $dt->toDateString();
        $time = $dt->toTimeString();
        $now = $date . ' ' . $time;
        $cek = $request->all();
        $total = $request->totallayanan;
        $gt = $request->gt;
        $sisatotal = $total - $gt;
        $sisaqty = $request->qty - 1;
        $total_retur = $request->gt - $sisaqty;

        $kode_header = $this->createReturHeader('RETPAT');
        $header = mt_kode_header::create([
            'kode_header' => $kode_header,
            'tgl_header' => date('Y-m-d')
        ]);
        $data_layanan_header = [
            'kode_kunjungan' => $request->kodekunjungan,
            'kode_retur_header' => $kode_header,
            'kode_layanan_header' => $request->kodeheader,
            'tgl_retur' => $now,
            'total_retur' => $request->gt,
            'alasan_retur' => 'RETUR',
            'status_retur' => 'CLS',
            'pic' => 1226,
        ];
        $head = ts_retur_header::create($data_layanan_header);
        // $get = DB::select("CALL GET_NOMOR_LAYANAN_HEADER_RETUR('3003')");
        $cekidret = DB::select('Select ID from TS_RETUR_HEADER WHERE kode_kunjungan = ?	AND kode_retur_header =  ?	AND kode_layanan_header =  ?', [$head['kode_kunjungan'], $head['kode_retur_header'], $head['kode_layanan_header']]);

        $id_detail = $this->createReturdetail('DET');

        $savedetail = [
            'kode_retur_detail' => $id_detail,
            'tgl_retur_detail' => $now,
            'kode_retur_header' => $head['kode_retur_header'],
            'id_layanan_detail' => $request->idlayanandetail,
            'qty_Awal' => 1,
            'qty_retur' => 1,
            'qty_sisa' => $sisaqty,
            'tarif_layanan' => $request->gt,
            'total_retur_detail' => $request->gt, //tarif layanan * qty sisa
            'status_retur_detail' => 'CLS',
            'row_id_header' => $request->idhed

        ];
        $ts_retur_detail = ts_retur_detail::create($savedetail);
        $statuslayanan = 'CCL';
        $updatedet = DB::connection('mysql2')->select('UPDATE ts_layanan_detail SET status_layanan_detail = "CCL", tagihan_pribadi = 0,tagihan_penjamin = 0 WHERE id = ?', array($request->iddet));

        $hitung = DB::connection('mysql2')->select('SELECT IFNULL (SUM(tagihan_pribadi),0) AS TAGPRI,IFNULL(SUM(tagihan_penjamin),0) AS TAGPEN FROM ts_layanan_detail WHERE row_id_header = ? AND status_layanan_detail = ?', [$request->idhed, 'OPN']);
        $tagpri = $hitung[0]->TAGPRI;
        $tagpen = $hitung[0]->TAGPEN;
        if ($tagpri == 0) {
            $sisatotal = $tagpen;
        } elseif ($tagpen == 0) {
            $sisatotal = $tagpri;
        }
        $updatehed = DB::connection('mysql2')->select('UPDATE ts_layanan_header	SET total_layanan = ?, tagihan_pribadi = ? ,tagihan_penjamin = ?	WHERE ID = ?', [$sisatotal, $tagpri, $tagpen, $request->idhed]);

        $cektag = DB::connection('mysql2')->select('SELECT 
            tagihan_pribadi + tagihan_penjamin AS tagihan
            FROM ts_layanan_header
            WHERE id = ?', [$request->idhed]);
        $hasil = $cektag[0]->tagihan;
        if ($hasil == NULL) {
            $updatehead = DB::connection('mysql2')->select('UPDATE ts_layanan_header SET status_layanan = 3  WHERE id = ?', array($request->idhed));
        }

        $back = [
            'kode' => 200,
            'message' => 'Retur Berhasil'
        ];
        echo json_encode($back);
        die;
    }
    public function datapasienpat()
    {
        $now = Carbon::now()->format('Ymd');
        $unit = auth()->user()->unit;

        $pasienkunjungan = DB::select("CALL SP_PANGGIL_PASIEN_PENUNJANG_BARU('','','','$now')");
        $orderpoli = DB::select('SELECT
        a.*
        ,fc_nama_px(no_rm) AS nama_pasien
        ,fc_NAMA_PENJAMIN2(kode_penjaminx) AS penjamin
        FROM ts_layanan_header_order a
        WHERE DATE(a.tgl_entry) = ? AND a.status_layanan = 1 AND a.kode_unit = ?', [$now, $unit]);


        return view('pa.tablependaftaran', [
            'pasienkunjungan' => $pasienkunjungan,
            'orderpoli' => $orderpoli,


        ]);
    }
    public function ambildatapat()
    {
        $unit = auth()->user()->unit;
        $now = Carbon::now()->format('Ymd');

        $pasienorderpat = DB::select("CALL SP_RIWAYAT_LAYANAN_LABORATORIUM('$unit','$now','$now','');");

        return view('pa.ordertable', [
            'title' => 'SIRAMAH | BANK PATOLOGI ANATOMI',
            'pasienorderpat' => $pasienorderpat,
            'unit' => $unit,



        ]);
    }
    public function caridokterpat(Request $request)
    {
        $namadokter = $request->namadokter;
        $dokter = DB::select("CALL sp_cari_dokter_rajal_nama_ad('$namadokter')");

        return view('pa.detaildokter', [
            'title' => 'SIRAMAH | BANK PATOLOGI ANATOMI',
            'dokter' => $dokter
        ]);
        # code...

    }
    public function simpanhasilpa(Request $request)
    {

        $dt = Carbon::now()->timezone('Asia/Jakarta');
        $date = $dt->toDateString();
        $time = $dt->toTimeString();
        $now = $date . ' ' . $time;
        $norm = $request->norm;
        $data = json_decode($_POST['data'], true);
        foreach ($data as $nama) {
            $index =  $nama['name'];
            $value =  $nama['value'];
            $dataSet[$index] = $value;
            if ($index == 'hasilpa') {
                $arrayindex[] = $dataSet;
            }
        }
        $norm = $dataSet['norm'];

        //upload foto
        $file = $request->file('file');
        $filename = $norm . '_'  . '_' . 'PAT' . '_' . $file->getClientOriginalName();

        $location = '../hasilpa';

        // Upload file
        $file->move($location, $filename);

        // File path
        $filepath = url('../../hasilpa/' . $filename);

        $insert = [
            'no_rm' => $dataSet['norm'],
            'tanggal_hasil' => $dataSet['tanggal_hasil'],
            'path_file' => $filename,
            'tanggal_upload' => $now
        ];
        $hasil = ts_upload_hasil_pa::create($insert);

        // $update = DB::table(' UPDATE erm_cppt_perawat
        // SET hasil_ekg = ? WHERE kode_kunjungan = ?', [$filepath,$kj]);
        // $update = DB::table('erm_cppt_perawat')
        //     ->where('kode_kunjungan', $kj)
        //     ->update(['hasil_ekg' => $filename]);


        // $request->file('$bukti')->store('public/images');
        // $foto = new mt_pasien();
        // $foto->save();

        $back = [
            'kode' => 200,
            'message' => ''
        ];
        echo json_encode($back);
        die;
    }
    public function simpanorderpat(Request $request)
    {
        $kodepenjamin = $request->kodepenjamin;
        $kelasunit = $request->kelasunit;
        $norm  = $request->norm;
        $namaunit = $request->namaunit;
        $unit = auth()->user()->unit;
        $idsimrs = auth()->user()->id_simrs;
        $kelas = $request->kelas;
        $kodeunit = $request->kodeunit;

        $ukirim = $kodeunit . ' | ' . $namaunit . ' | ' . $kelas;

        $sp = 'OPN';
        $dt = Carbon::now()->timezone('Asia/Jakarta');
        $date = $dt->toDateString();
        $time = $dt->toTimeString();
        $now = $date . ' ' . $time;
        $data = json_decode($_POST['data'], true);
        foreach ($data as $nama) {
            $index = $nama['name'];
            $value = $nama['value'];
            $dataSet[$index] = $value;
            if ($index == 'cyto') {
                $arrayindex[] = $dataSet;
            }
        }
        $count = count($arrayindex);
        $sum = 0;
        foreach ($arrayindex as $arr) {
            if ($arr['cyto'] == 1) {
                $cyt = $arr['tarif'] * (10 / 100);
            } else {
                $cyt = 0;
            }
            if ($arr['disc'] == 0) {
                $disc = 0;
            } else {
                $disc = ($arr['tarif'] * $arr['disc'] / 100);
            }
            $ttl = ($arr['tarif'] * $arr['qty']) + $cyt - $disc;
            $trf = array($ttl);
            $gt =
                $sum += array_sum($trf);
        }
        try {
            // $kode_header = DB::select("CALL GET_NOMOR_LAYANAN_HEADER('3011')");
            // $kode_header  = $kode_header[0]->no_trx_layanan;
            $kode_header = $this->createOrderHeader('PAT');
            $header = mt_kode_header::create([
                'kode_header' => $kode_header,
                'tgl_header' => date('Y-m-d')
            ]);


            if ($kodepenjamin == 'P01') {
                if ($kelasunit == '2') {
                    $data_layanan_header = [
                        'kode_layanan_header' => $kode_header,
                        'tgl_entry' => $now,
                        'kode_kunjungan' => $request->kodekunjungan,
                        'qty_header' => $dataSet['qty'],
                        'keterangan' => 'PENDING',
                        'unit_pengirim' => $ukirim,
                        'diagnosa' => $request->diagnosa,
                        'dok_kirim' => $request->dokter,
                        'total_layanan' => $gt,
                        'tagihan_pribadi' => $gt,
                        'diskon_global' => $dataSet['disc'],
                        'status_pembayaran' => $sp,
                        'status_layanan' => 1,
                        'kode_unit' => 3020,
                        'kode_tipe_transaksi' => 2,
                        'kode_penjaminx' => $request->kodepenjamin,
                        'pic' => $idsimrs,
                    ];
                    $head = ts_layanan_header::create($data_layanan_header);
                    $id_detail = $this->createLayanandetail();
                    foreach ($arrayindex as $arr) {

                        if ($arr['cyto'] == 1) {
                            $cyt = $arr['tarif'] * (50 / 100);
                        } else {
                            $cyt = 0;
                        }
                        if ($arr['disc'] == 0) {
                            $disc = 0;
                        } else {
                            $disc = ($arr['tarif'] * $arr['disc'] / 100);
                        }
                        $savedetail = [
                            'id_layanan_detail' => $id_detail,
                            'kode_layanan_header' => $kode_header,
                            'kode_tarif_detail' =>  $arr['kodelayanan'],
                            'total_tarif' => $arr['tarif'],
                            'jumlah_layanan' => $arr['qty'],
                            'diskon_dokter' => $arr['disc'],
                            'cyto' => $arr['cyto'],
                            'total_layanan' => $arr['tarif'],
                            'grantotal_layanan' => ($arr['tarif'] * $arr['qty']) + $cyt - $disc,
                            'status_layanan_detail' => 'OPN',
                            'tgl_layanan_detail' => $arr['tarif'],
                            'tagihan_pribadi' => ($arr['tarif'] * $arr['qty']) + $cyt - $disc,
                            'tgl_layanan_detail_2' => $now,


                            'row_id_header' => $head['id']
                        ];
                        $ts_layanan_detail = ts_layanan_detail::create($savedetail);
                    }
                } else {

                    $data_layanan_header = [
                        'kode_layanan_header' => $kode_header,
                        'tgl_entry' => $now,
                        'kode_kunjungan' => $request->kodekunjungan,
                        'status_pembayaran' => $sp,
                        'keterangan' => 'PENDING',
                        'qty_header' => $dataSet['qty'],
                        'unit_pengirim' => $ukirim,
                        'diagnosa' => $request->diagnosa,
                        'dok_kirim' => $request->dokter,
                        'total_layanan' => $gt,
                        'tagihan_pribadi' => $gt,
                        'diskon_global' => $dataSet['disc'],
                        'status_layanan' => 1,
                        'kode_unit' => 3020,
                        'kode_tipe_transaksi' => 1,
                        'kode_penjaminx' => $request->kodepenjamin,
                        'pic' => $idsimrs,
                    ];
                    $head = ts_layanan_header::create($data_layanan_header);
                    $id_detail = $this->createLayanandetail();
                    foreach ($arrayindex as $arr) {
                        if ($arr['cyto'] == 1) {
                            $cyt = $arr['tarif'] * (10 / 100);
                        } else {
                            $cyt = 0;
                        }
                        if ($arr['disc'] == 0) {
                            $disc = 0;
                        } else {
                            $disc = ($arr['tarif'] * $arr['disc'] / 100);
                        }
                        $savedetail = [
                            'id_layanan_detail' => $id_detail,
                            'kode_layanan_header' => $kode_header,
                            'kode_tarif_detail' =>  $arr['kodelayanan'],
                            'total_tarif' => $arr['tarif'],
                            'jumlah_layanan' => $arr['qty'],
                            'diskon_dokter' => $arr['disc'],
                            'cyto' => $arr['cyto'],
                            'total_layanan' => $arr['tarif'],
                            'grantotal_layanan' => ($arr['tarif'] * $arr['qty']) + $cyt - $disc,
                            'status_layanan_detail' => 'OPN',
                            'tgl_layanan_detail' => $now,
                            'tagihan_pribadi' => ($arr['tarif'] * $arr['qty']) + $cyt - $disc,
                            'tgl_layanan_detail_2' => $now,


                            'row_id_header' => $head['id']
                        ];
                        $ts_layanan_detail = ts_layanan_detail::create($savedetail);
                    }
                }
            } else {
                $data_layanan_header = [
                    'kode_layanan_header' => $kode_header,
                    'tgl_entry' => $now,
                    'kode_kunjungan' => $request->kodekunjungan,
                    'status_pembayaran' => $sp,
                    'keterangan' => 'PENDING',
                    'qty_header' => $dataSet['qty'],
                    'unit_pengirim' => $ukirim,
                    'diagnosa' => $request->diagnosa,
                    'dok_kirim' => $request->dokter,
                    'total_layanan' => $gt,
                    'tagihan_penjamin' => $gt,
                    'diskon_global' => $dataSet['disc'],
                    'status_layanan' => 2,
                    'kode_unit' => 3020,
                    'kode_tipe_transaksi' => 2,
                    'kode_penjaminx' => $request->kodepenjamin,
                    'pic' => $idsimrs,
                ];
                $head = ts_layanan_header::create($data_layanan_header);
                $id_detail = $this->createLayanandetail();
                foreach ($arrayindex as $arr) {
                    if ($arr['cyto'] == 1) {
                        $cyt = $arr['tarif'] * (10 / 100);
                    } else {
                        $cyt = 0;
                    }
                    if ($arr['disc'] == 0) {
                        $disc = 0;
                    } else {
                        $disc = ($arr['tarif'] * $arr['disc'] / 100);
                    }
                    $savedetail = [
                        'id_layanan_detail' => $id_detail,
                        'kode_layanan_header' => $kode_header,
                        'kode_tarif_detail' =>  $arr['kodelayanan'],
                        'total_tarif' => $arr['tarif'],
                        'jumlah_layanan' => $arr['qty'],
                        'diskon_dokter' => $arr['disc'],
                        'cyto' => $arr['cyto'],
                        'total_layanan' => $arr['tarif'],
                        'grantotal_layanan' => ($arr['tarif'] * $arr['qty']) + $cyt - $disc,
                        'status_layanan_detail' => 'OPN',
                        'tgl_layanan_detail' => $now,
                        'tagihan_penjamin' => ($arr['tarif'] * $arr['qty']) + $cyt - $disc,
                        'tgl_layanan_detail_2' => $now,

                        'row_id_header' => $head['id']
                    ];
                    $ts_layanan_detail = ts_layanan_detail::create($savedetail);
                }
            }

            $kode_header = $ts_layanan_detail['kode_layanan_header'];
            $idhed = $ts_layanan_detail['row_id_header'];
        } catch (\Exception $e) {
            $back = [
                'kode' => 200,
                'message' => $e->getMessage()
            ];
            echo json_encode($back);
            die;
        }



        // $receive_items = $this->cetakpdf($kode_header, $idhed);
        $back = [
            'kode' => 200,
            'idhed' => $idhed,
            'kode_header' => $kode_header,
        ];
        echo json_encode($back);
        die;


        $back = [
            'kode' => 200,
            'message' => ''
        ];
        echo json_encode($back);
        die;
    }


    public function createReturHeader($unit)
    {
        $q = DB::select('SELECT id,kode_header,RIGHT(kode_header,6) AS kd_max  FROM mt_kode_order_header
        WHERE DATE(tgl_header) = CURDATE()
        ORDER BY id DESC
        LIMIT 1');
        $kd = "";
        if (count($q) > 0) {
            foreach ($q as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%06s", $tmp);
            }
        } else {
            $kd = "000001";
        }
        date_default_timezone_set('Asia/Jakarta');
        return $unit . date('ymd') . $kd;
    }
    public function createOrderHeader($unit)
    {
        $q = DB::select('SELECT id,kode_header,RIGHT(kode_header,6) AS kd_max  FROM mt_kode_order_header
        WHERE DATE(tgl_header) = CURDATE()
        ORDER BY id DESC
        LIMIT 1');
        $kd = "";
        if (count($q) > 0) {
            foreach ($q as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%06s", $tmp);
            }
        } else {
            $kd = "000001";
        }
        date_default_timezone_set('Asia/Jakarta');
        return $unit . date('ymd') . $kd;
    }
    public function createReturdetail()
    {
        $q = DB::select('SELECT id,id_layanan_detail,RIGHT(id_layanan_detail,6) AS kd_max  FROM ts_layanan_detail
        WHERE DATE(tgl_layanan_detail) = CURDATE()
        ORDER BY id DESC
        LIMIT 1');
        $kd = "";
        if (count($q) > 0) {
            foreach ($q as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%06s", $tmp);
            }
        } else {
            $kd = "000001";
        }
        date_default_timezone_set('Asia/Jakarta');
        return 'RETDET' . date('ymd') . $kd;
    }
    public function createLayanandetail()
    {
        $q = DB::select('SELECT id,id_layanan_detail,RIGHT(id_layanan_detail,6) AS kd_max  FROM ts_layanan_detail
        WHERE DATE(tgl_layanan_detail) = CURDATE()
        ORDER BY id DESC
        LIMIT 1');
        $kd = "";
        if (count($q) > 0) {
            foreach ($q as $k) {
                $tmp = ((int) $k->kd_max) + 1;
                $kd = sprintf("%06s", $tmp);
            }
        } else {
            $kd = "000001";
        }
        date_default_timezone_set('Asia/Jakarta');
        return 'DET' . date('ymd') . $kd;
    }
    public function printulangbnd(Request $request)
    {
        $kode_header = $request->kodeheader;
        $idhed = $request->idhed;

        // $receive_items = $this->cetakpdf($kode_header, $idhed);
        $back = [
            'kode' => 200,
            'idhed' => $idhed,
            'kode_header' => $kode_header,
        ];
        echo json_encode($back);
        die;
    }
}
