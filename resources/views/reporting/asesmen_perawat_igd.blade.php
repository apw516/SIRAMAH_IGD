<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Asesmen Keperawatan IGD</title>
    <style>
        @page {
            margin: 10mm 8mm 10mm 8mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 9.5pt;
            line-height: 1.25;
            color: #000;
            margin: 0;
            padding: 0;
        }

        .page-break {
            page-break-after: always;
        }

        .form-code {
            text-align: right;
            font-weight: bold;
            font-size: 9.5pt;
            margin-bottom: 2px;
        }

        .main-box {
            border: 1px solid #000;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            vertical-align: top;
            padding: 2px 4px;
        }

        .border-all td,
        .border-all th {
            border: 1px solid #000;
        }

        .border-bottom {
            border-bottom: 1px solid #000;
        }

        .border-right {
            border-right: 1px solid #000;
        }

        .border-top {
            border-top: 1px solid #000;
        }

        .section-header {
            font-weight: bold;
            background-color: #f2f2f2;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 3px 5px;
            font-size: 9.5pt;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
        }

        .checkbox {
            display: inline-block;
            width: 9px;
            height: 9px;
            border: 1px solid #000;
            text-align: center;
            line-height: 8px;
            font-size: 8pt;
            font-family: DejaVu Sans, sans-serif;
            margin-right: 3px;
            vertical-align: middle;
        }

        .opt-item {
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 2px;
        }

        .header-rs-title {
            font-size: 11pt;
            font-weight: bold;
        }

        .header-rs-sub {
            font-size: 8.5pt;
        }

        .doc-title {
            font-weight: bold;
            font-size: 10.5pt;
            text-align: center;
            border-top: 1px solid #000;
            padding: 3px 0;
        }
    </style>
</head>

<body>

    @php
        // Helper kecil untuk menampilkan centang
        $chk = function ($condition) {
            return '<span class="checkbox">' . ($condition ? '✓' : '&nbsp;') . '</span>';
        };
    @endphp

    <!-- ==================== HALAMAN 1 ==================== -->
    <div class="form-code">RM.04.01.1-IGD/REV.02/19</div>
    <div class="main-box">
        <!-- HEADER -->
        <table>
            <tr>
                <td style="width: 52%; padding: 0;" class="border-right">
                    <table>
                        <tr>
                            <td style="width: 55px; text-align: center; vertical-align: middle;">
                                <img src="{{ public_path('img/rsss.png') }}" style="width: 48px; height: auto;">
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                <div class="header-rs-title">PEMERINTAH KABUPATEN CIREBON</div>
                                <div class="header-rs-title">RUMAH SAKIT UMUM DAERAH WALED</div>
                                <div class="header-rs-sub">Jl. Prabu Kiansantang No. 4</div>
                                <div class="header-rs-sub">Telp. 0231 - 661126 Fax. 0231 - 664091 Cirebon</div>
                            </td>
                        </tr>
                    </table>
                    <div class="doc-title">ASESMEN KEPERAWATAN IGD</div>
                </td>
                <td style="width: 48%; vertical-align: middle;">
                    <table>
                        <tr>
                            <td style="width: 75px;">Nama</td>
                            <td style="width: 10px;">:</td>
                            <td class="text-bold">{{ $pasien->nama_px ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Tgl Lahir</td>
                            <td>:</td>
                            <td>{{ $tgllahir }}</td>
                        </tr>
                        <tr>
                            <td>No. RM</td>
                            <td>:</td>
                            <td class="text-bold">{{ $pasien->no_rm ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>NIK</td>
                            <td>:</td>
                            <td>{{ $pasien->nik_bpjs ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- INFO KUNJUNGAN -->
        <table class="border-top">
            <tr>
                <td style="width: 52%;">
                    <table>
                        <tr>
                            <td style="width: 110px;">Tanggal Kunjungan</td>
                            <td style="width: 10px;">:</td>
                            <td>{{ $tglmasuk }} &nbsp;&nbsp; Jam : {{ $jammasuk }} WIB</td>
                        </tr>
                        <tr>
                            <td>Sumber Data</td>
                            <td>:</td>
                            <td>
                                <span class="opt-item">{!! $chk(($assesper->sumber_data ?? '') == 'Pasien Sendiri') !!} Pasien Sendiri</span>
                                <span class="opt-item">{!! $chk(($assesper->sumber_data ?? '') == 'Keluarga') !!} Keluarga / Alloanamnese</span>
                            </td>
                        </tr>
                        <tr>
                            <td>Asal Masuk</td>
                            <td>:</td>
                            <td>
                                <span class="opt-item">{!! $chk(($assesper->asal_masuk ?? '') == 'Non Rujukan') !!} Non Rujukan</span>
                                <span class="opt-item">{!! $chk(($assesper->asal_masuk ?? '') == 'Rujukan') !!} Rujukan</span>
                            </td>
                        </tr>
                        <tr>
                            <td>Cara Masuk</td>
                            <td>:</td>
                            <td>
                                <span class="opt-item">{!! $chk(($assesper->cara_masuk ?? '') == 'Jalan Kaki') !!} Jalan Kaki</span>
                                <span class="opt-item">{!! $chk(($assesper->cara_masuk ?? '') == 'Kursi Roda') !!} Kursi Roda</span>
                                <span class="opt-item">{!! $chk(($assesper->cara_masuk ?? '') == 'Brankar') !!} Brankar</span>
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width: 48%;">
                    <table>
                        <tr>
                            <td style="width: 110px;">Tanggal Asesmen</td>
                            <td style="width: 10px;">:</td>
                            <td>{{ $tglassp }} &nbsp;&nbsp; Jam : {{ $jamassp }} WIB</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- SUBJEKTIF -->
        <table class="border-top">
            <tr>
                <td style="width: 85px;" class="border-right text-bold">SUBJEKTIF<br><span
                        style="font-weight: normal;">(Anamnesa)</span></td>
                <td style="height: 30px;">{{ $assesper->keluhan_utama ?? '-' }}</td>
            </tr>
        </table>

        <!-- OBJEKTIF -->
        <table class="border-top">
            <tr>
                <td style="width: 85px; vertical-align: middle;" class="border-right text-bold">OBJEKTIF</td>
                <td style="padding: 0;">
                    <table>
                        <tr>
                            <td style="width: 34%;">Keadaan Umum : {{ $ttv->keadaan_umum ?? '-' }}</td>
                            <td style="width: 34%;">Kesadaran : {{ $ttv->kesadaran ?? '-' }}</td>
                            <td style="width: 32%;">Berat Badan : {{ $ttv->berat_badan ?? '-' }} KG</td>
                        </tr>
                        <tr>
                            <td>Tekanan Darah : {{ $ttv->tekanan_darah ?? '-' }} mm/Hg</td>
                            <td>Frekuensi Nadi : {{ $ttv->frekuensi_nadi ?? '-' }} x / menit</td>
                            <td>Tinggi Badan : {{ $ttv->tinggi_badan ?? '-' }} cm</td>
                        </tr>
                        <tr>
                            <td>Frekuensi Nafas : {{ $ttv->frekuensi_nafas ?? '-' }} x / menit</td>
                            <td>Suhu : {{ $ttv->suhu ?? '-' }} &deg;C</td>
                            <td>SpO2 : {{ $ttv->SPO2 ?? '-' }} %</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- PEMERIKSAAN FISIK -->
        <div class="section-header">PEMERIKSAAN FISIK</div>
        <table>
            <tr>
                <td style="width: 135px;">- Tekanan Intrakranial</td>
                <td style="width: 10px;">:</td>
                <td>
                    <span class="opt-item">{!! $chk(($assesper->tekanan_intrakranial ?? '') == 'Sakit Kepala') !!} Sakit Kepala</span>
                    <span class="opt-item">{!! $chk(($assesper->tekanan_intrakranial_1 ?? '') == 'Muntah') !!} Muntah</span>
                    <span class="opt-item">{!! $chk(($assesper->tekanan_intrakranial_2 ?? '') == 'Pusing') !!} Pusing</span>
                    <span class="opt-item">{!! $chk(($assesper->tekanan_intrakranial_3 ?? '') == 'Bingung') !!} Bingung</span>
                    <span class="opt-item">{!! $chk(($assesper->tekanan_intrakranial_4 ?? '') == 'Hypertensi') !!} Hypertensi</span>
                    <span class="opt-item">{!! $chk(($assesper->tekanan_intrakranial_5 ?? '') == 'Hipotensi') !!} Hipotensi</span>
                    <span class="opt-item">{!! $chk(($assesper->tekanan_intrakranial_6 ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                </td>
            </tr>
            <tr>
                <td>- Pupil</td>
                <td>:</td>
                <td>
                    <span class="opt-item">{!! $chk(($assesper->pupil ?? '') == 'Normal') !!} Normal</span>
                    <span class="opt-item">{!! $chk(($assesper->pupil_1 ?? '') == 'Miosis') !!} Miosis</span>
                    <span class="opt-item">{!! $chk(($assesper->pupil_2 ?? '') == 'Midriasis') !!} Midriasis</span>
                    <span class="opt-item">{!! $chk(($assesper->pupil_3 ?? '') == 'Isokor') !!} Isokor</span>
                    <span class="opt-item">{!! $chk(($assesper->pupil_4 ?? '') == 'Anisokor') !!} Anisokor</span>
                    <span class="opt-item">{!! $chk(($assesper->pupil_5 ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                </td>
            </tr>
            <tr>
                <td>- Neuro Sensorik /<br>&nbsp;&nbsp;Muskuloskeletal</td>
                <td>:</td>
                <td>
                    <div>
                        <span class="opt-item">{!! $chk(($assesper->neuro_sensorik ?? '') == 'Spasme otot') !!} Spasme otot</span>
                        <span class="opt-item">{!! $chk(($assesper->neuro_sensorik_1 ?? '') == 'Perubahan Sensorik') !!} Perubahan Sensorik</span>
                        <span class="opt-item">{!! $chk(($assesper->neuro_sensorik_2 ?? '') == 'Perubahan Motorik') !!} Perubahan Motorik</span>
                        <span class="opt-item">{!! $chk(($assesper->neuro_sensorik_3 ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                    </div>
                    <div>
                        <span class="opt-item">{!! $chk(($assesper->muskolo_skletal ?? '') == 'Kerusakan Jaringan / Luka') !!} Kerusakan Jaringan / Luka</span>
                        <span class="opt-item">{!! $chk(($assesper->muskolo_skletal_1 ?? '') == 'Perubahan Ekstremitas') !!} Perubahan Ekstremitas</span>
                        <span class="opt-item">{!! $chk(($assesper->muskolo_skletal_2 ?? '') == 'Penurunan Tingkat Kesadaran') !!} Penurunan Tingkat Kesadaran</span>
                        <span class="opt-item">{!! $chk(($assesper->muskolo_skletal_3 ?? '') == 'Fraktur / Dislokasi / Luksasio') !!} Fraktur / Dislokasi / Luksasio</span>
                    </div>
                </td>
            </tr>
            <tr>
                <td>- Integumen</td>
                <td>:</td>
                <td>
                    <span class="opt-item">{!! $chk(($assesper->integumen ?? '') == 'Luka Bakar') !!} Luka Bakar</span>
                    <span class="opt-item">{!! $chk(($assesper->integumen_1 ?? '') == 'Luka Robek') !!} Luka Robek</span>
                    <span class="opt-item">{!! $chk(($assesper->integumen_2 ?? '') == 'Lecet') !!} Lecet</span>
                    <span class="opt-item">{!! $chk(($assesper->integumen_3 ?? '') == 'Luka Dekubitus') !!} Luka Dekubitus</span>
                    <span class="opt-item">{!! $chk(($assesper->integumen_4 ?? '') == 'Luka gangren') !!} Luka gangren</span>
                    <span class="opt-item">{!! $chk(($assesper->integumen_5 ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                </td>
            </tr>
            <tr>
                <td>- Turgor Kulit</td>
                <td>:</td>
                <td>
                    <span class="opt-item">{!! $chk(($assesper->turgor_kulit ?? '') == 'Baik') !!} Baik</span>
                    <span class="opt-item">{!! $chk(($assesper->turgor_kulit_1 ?? '') == 'Menurun') !!} Menurun</span>
                    <span class="opt-item">{!! $chk(($assesper->turgor_kulit_2 ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                </td>
            </tr>
            <tr>
                <td>- Edema</td>
                <td>:</td>
                <td>
                    <span class="opt-item">{!! $chk(($assesper->edema ?? '') == 'Ekstremitas') !!} Ekstremitas</span>
                    <span class="opt-item">{!! $chk(($assesper->edema_1 ?? '') == 'Seluruh tubuh') !!} Seluruh tubuh</span>
                    <span class="opt-item">{!! $chk(($assesper->edema_2 ?? '') == 'Ascites') !!} Ascites</span>
                    <span class="opt-item">{!! $chk(($assesper->edema_3 ?? '') == 'Palpebra') !!} Palpebra</span>
                    <span class="opt-item">{!! $chk(($assesper->edema_4 ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                </td>
            </tr>
            <tr>
                <td>- Mukosa Mulut</td>
                <td>:</td>
                <td>
                    <span class="opt-item">{!! $chk(($assesper->mukosa_mulut ?? '') == 'Kering') !!} Kering</span>
                    <span class="opt-item">{!! $chk(($assesper->mukosa_mulut_1 ?? '') == 'Lembab') !!} Lembab</span>
                    <span class="opt-item">{!! $chk(($assesper->mukosa_mulut_2 ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                </td>
            </tr>
            <tr>
                <td>- Pendarahan</td>
                <td>:</td>
                <td>Jumlah : {{ $assesper->jumlah_pendarahan ?? '-' }}</td>
            </tr>
            <tr>
                <td>- Intoksikasi</td>
                <td>:</td>
                <td>
                    <span class="opt-item">{!! $chk(($assesper->introksikasi ?? '') == 'Makanan') !!} Makanan</span>
                    <span class="opt-item">{!! $chk(($assesper->introksikasi_1 ?? '') == 'Gigitan Binatang') !!} Gigitan Binatang</span>
                    <span class="opt-item">{!! $chk(($assesper->introksikasi_2 ?? '') == 'Zat Kimia') !!} Zat Kimia</span>
                    <span class="opt-item">{!! $chk(($assesper->introksikasi_3 ?? '') == 'Gas') !!} Gas</span>
                    <span class="opt-item">{!! $chk(($assesper->introksikasi_4 ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                </td>
            </tr>
            <tr>
                <td>- Eliminasi</td>
                <td>:</td>
                <td>
                    <div>BAB : Frekuensi : {{ $assesper->bab_frekuensi ?? '-' }} X &nbsp;&nbsp; Konsistensi :
                        {{ $assesper->bab_konsistensi ?? '-' }} &nbsp;&nbsp; Warna : {{ $assesper->bab_warna ?? '-' }}
                    </div>
                    <div>BAK : Frekuensi : {{ $assesper->bak_frekuensi ?? '-' }} X &nbsp;&nbsp; Konsistensi :
                        {{ $assesper->bak_konsistensi ?? '-' }} &nbsp;&nbsp; Warna : {{ $assesper->bak_warna ?? '-' }}
                    </div>
                </td>
            </tr>
        </table>

        <!-- PSIKOSOSIAL -->
        <div class="section-header">PSIKOSOSIAL, EKONOMI DAN SPIRITUAL</div>
        <table>
            <tr>
                <td style="width: 135px;">Kecemasan</td>
                <td style="width: 10px;">:</td>
                <td>
                    <span class="opt-item">{!! $chk(($assesper->kecemasan ?? '') == 'Sedang') !!} Sedang</span>
                    <span class="opt-item">{!! $chk(($assesper->kecemasan ?? '') == 'Berat') !!} Berat</span>
                    <span class="opt-item">{!! $chk(($assesper->kecemasan ?? '') == 'Panik') !!} Panik</span>
                    <span class="opt-item">{!! $chk(($assesper->kecemasan ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                </td>
            </tr>
            <tr>
                <td>Koping Mekanisme</td>
                <td>:</td>
                <td>
                    <span class="opt-item">{!! $chk(($assesper->koping_mekanisme ?? '') == 'Merusak Diri') !!} Merusak Diri</span>
                    <span class="opt-item">{!! $chk(($assesper->koping_mekanisme ?? '') == 'Menarik Diri / Isolasi Sosial') !!} Menarik Diri / Isolasi Sosial</span>
                    <span class="opt-item">{!! $chk(($assesper->koping_mekanisme ?? '') == 'Perilaku Kekerasan') !!} Perilaku Kekerasan</span>
                    <span class="opt-item">{!! $chk(($assesper->koping_mekanisme ?? '') == 'Tidak Ada') !!} Tidak Ada</span>
                </td>
            </tr>
            <tr>
                <td>Pekerjaan</td>
                <td>:</td>
                <td>{{ $assesper->pekerjaan ?? '-' }}</td>
            </tr>
            <tr>
                <td>Agama</td>
                <td>:</td>
                <td>{{ $assesper->agama ?? '-' }}</td>
            </tr>
        </table>

        <!-- SKRINING NYERI -->
        <div class="section-header">SKRINING NYERI</div>
        <div style="padding: 3px 5px;" class="border-bottom">
            Apakah Terdapat Keluhan nyeri ?? &nbsp;&nbsp; <strong>{{ $assesper->keluhan_nyeri ?? '-' }}</strong>
        </div>
        <table class="border-bottom">
            <tr>
                <td style="width: 45%; text-align: center;" class="border-right">
                    <div style="font-style: italic; font-size: 8.5pt; text-align: left;">Catatan : Beri Tanda &#10003;
                        pada &#9744; Pilihan</div>
                    <div class="text-bold">Lokasi Nyeri</div>
                    <div style="font-size: 8.5pt;">(Beri Tanda Arsiran)</div>
                    <div style="margin-top: 4px;">
                        @if (!empty($assesper->penandaan_gambar))
                            <img src="{{ $assesper->penandaan_gambar }}"
                                style="width: 210px; height: 105px; object-fit: contain;">
                        @else
                            <img src="{{ public_path('img/gambar_nyeri.png') }}"
                                style="width: 210px; height: 105px; object-fit: contain;">
                        @endif
                    </div>
                </td>
                <td style="width: 55%; padding: 0;">
                    <table class="border-all" style="border: none;">
                        <tr>
                            <td style="border-top: none; border-left: none; border-right: none;">Apakah Nyeri nya
                                berpindah dari tempat satu ke tempat lainnya??
                                <strong>{{ $assesper->keluhan_nyeri ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="border-left: none; border-right: none;">Berapa Lama Nyeri ini??
                                <strong>{{ $assesper->lamanya_nyeri ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="border-left: none; border-right: none;">Rasa Nyeri :
                                <strong>{{ $assesper->rasa_nyeri ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="border-left: none; border-right: none;">Seberapa sering anda mengalami nyeri
                                ini? berapa lama? setiap : <strong>{{ $assesper->sering_nyeri ?? '-' }}</strong> Selama
                                : <strong>{{ $assesper->serring_nyeri ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="border-bottom: none; border-left: none; border-right: none;">Apa yang membuat
                                nyeri berkurang atau bertambah parah?<br>Aktivitas dikurangi / bertambah :
                                <strong>{{ $assesper->berkurang_nyeri ?? '-' }}</strong></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- SKALA NYERI (DEWASA / ANAK) -->
        @if (($assesper->penilaian_resiko_dewasa ?? '') == 'Pasien dewasa menggunakan skala morse falls scale')
            <div style="padding: 2px 5px; font-weight: bold;">*) Pasien Dewasa Menggunakan Numeric Rating Scale</div>
            <table class="border-all">
                <tr>
                    <td style="width: 50%; text-align: center; vertical-align: middle;">
                        <img src="{{ public_path('img/numeric.jpg') }}" style="width: 100%; max-height: 60px;">
                    </td>
                    <td style="width: 50%; padding: 0;">
                        <table>
                            <tr>
                                <td class="border-bottom">{{ $assesper->scale_nyeri ?? '-' }} &nbsp;&nbsp;
                                    <strong>score = {{ $assesper->scale_nyeri1 ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td style="border: none; font-size: 8.5pt;">
                                    <strong>Keterangan Skor Nyeri</strong><br>
                                    Skor 0 : Tidak Nyeri | Skor 1-3 : Nyeri Ringan<br>
                                    Skor 4-6 : Nyeri Sedang | Skor 7-10 : Nyeri Berat
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        @else
            <div style="padding: 2px 5px; font-weight: bold; font-style: italic;">*) Pasien Anak - anak Menggunakan
                Wong Baker Scale</div>
            <table class="border-all">
                <tr>
                    <td style="width: 50%; text-align: center; vertical-align: middle;">
                        <img src="{{ public_path('img/wongbaker.jpg') }}" style="width: 100%; max-height: 75px;">
                    </td>
                    <td style="width: 50%; padding: 0;">
                        <table>
                            <tr>
                                <td class="border-bottom">{{ $assesper->scale_nyeri ?? '-' }} &nbsp;&nbsp;
                                    <strong>score = {{ $assesper->scale_nyeri1 ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td style="border: none; font-size: 8pt;">
                                    Tidak Nyeri = Skor 0 | Sedikit Nyeri = 1 - 2<br>
                                    Sedikit Lebih Nyeri = 3 - 4 | Lebih Nyeri = 5 - 6<br>
                                    Sangat Nyeri = 7 - 8 | Nyeri Sangat Hebat = 9 - 10
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        @endif

        <!-- PENILAIAN RESIKO JATUH -->
        <div class="section-header text-center">PENILAIAN RESIKO JATUH</div>
        <table>
            <tr>
                <!-- KOLOM KIRI: DEWASA (MORSE FALLS SCALE) -->
                <td style="width: 50%; padding: 3px;" class="border-right">
                    <div class="text-center text-bold" style="margin-bottom: 3px; font-size: 8.5pt;">Pasien dewasa
                        menggunakan skala morse falls scale</div>
                    <table class="border-all" style="font-size: 8pt;">
                        <thead>
                            <tr style="background: #f2f2f2;">
                                <th style="width: 24%;">Faktor Resiko</th>
                                <th style="width: 52%;">Skala</th>
                                <th style="width: 12%;">Poin</th>
                                <th style="width: 12%;">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td rowspan="2">Riwayat Jatuh</td>
                                <td>Ya</td>
                                <td class="text-center">25</td>
                                <td rowspan="2" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->riwayat_jatuh ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Tidak</td>
                                <td class="text-center">0</td>
                            </tr>
                            <tr>
                                <td rowspan="2">Diagnosis sekunder (&ge; 2 diagnosis medis)</td>
                                <td>Ya</td>
                                <td class="text-center">15</td>
                                <td rowspan="2" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->diagnosis_sekunder ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Tidak</td>
                                <td class="text-center">0</td>
                            </tr>
                            <tr>
                                <td rowspan="3">Alat Bantu</td>
                                <td>Berpegangan pada perabot</td>
                                <td class="text-center">30</td>
                                <td rowspan="3" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->alat_bantu ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Kruk / tongkat / walker</td>
                                <td class="text-center">15</td>
                            </tr>
                            <tr>
                                <td>Tidak ada / kursi roda / perawat / tirah baring</td>
                                <td class="text-center">0</td>
                            </tr>
                            <tr>
                                <td rowspan="2">Terpasang infuse</td>
                                <td>Ya</td>
                                <td class="text-center">20</td>
                                <td rowspan="2" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->terpasang_infuse ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Tidak</td>
                                <td class="text-center">0</td>
                            </tr>
                            <tr>
                                <td rowspan="3">Gaya Berjalan</td>
                                <td>Terganggu</td>
                                <td class="text-center">20</td>
                                <td rowspan="3" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->gaya_berjalan ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Lemah</td>
                                <td class="text-center">10</td>
                            </tr>
                            <tr>
                                <td>Normal / tirah baring / imobilisasi</td>
                                <td class="text-center">0</td>
                            </tr>
                            <tr>
                                <td rowspan="2">Status Mental</td>
                                <td>Sering Lupa / Keterbatasan daya ingat</td>
                                <td class="text-center">15</td>
                                <td rowspan="2" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->status_mental ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Orientasi sesuai kemampuan diri</td>
                                <td class="text-center">0</td>
                            </tr>
                            <tr>
                                <td class="text-bold">Keterangan Skor</td>
                                <td>
                                    @php $totDewasa = $assesper->total_resiko_dewasa ?? 0; @endphp
                                    @if ($totDewasa <= 24)
                                        Resiko jatuh rendah
                                    @elseif($totDewasa <= 44)
                                        Resiko jatuh sedang
                                    @else
                                        Resiko jatuh Tinggi
                                    @endif
                                </td>
                                <td class="text-bold text-center">TOTAL</td>
                                <td class="text-bold text-center">{{ $assesper->total_resiko_dewasa ?? '' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </td>

                <!-- KOLOM KANAN: ANAK (HUMPTY DUMPTY) -->
                <td style="width: 50%; padding: 3px;">
                    <div class="text-center text-bold" style="margin-bottom: 3px; font-size: 8.5pt;">Pasien anak
                        menggunakan skala Humpty dumpty</div>
                    <table class="border-all" style="font-size: 7.5pt;">
                        <thead>
                            <tr style="background: #f2f2f2;">
                                <th style="width: 24%;">Faktor Resiko</th>
                                <th style="width: 52%;">Skala</th>
                                <th style="width: 12%;">Poin</th>
                                <th style="width: 12%;">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td rowspan="4">Umur</td>
                                <td>Kurang Dari 3 Tahun</td>
                                <td class="text-center">4</td>
                                <td rowspan="4" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->umur_resiko ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>3 tahun - 7 tahun</td>
                                <td class="text-center">3</td>
                            </tr>
                            <tr>
                                <td>7 tahun - 13 tahun</td>
                                <td class="text-center">2</td>
                            </tr>
                            <tr>
                                <td>Lebih dari 13 tahun</td>
                                <td class="text-center">1</td>
                            </tr>

                            <tr>
                                <td rowspan="2">Jenis Kelamin</td>
                                <td>Laki - laki</td>
                                <td class="text-center">2</td>
                                <td rowspan="2" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->jk_resiko ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Wanita</td>
                                <td class="text-center">1</td>
                            </tr>

                            <tr>
                                <td rowspan="4">Diagnosa</td>
                                <td>Neurologi</td>
                                <td class="text-center">4</td>
                                <td rowspan="4" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->diagnosa_resiko ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Respiratori, dehidrasi, anemia, anorexia, syncope</td>
                                <td class="text-center">3</td>
                            </tr>
                            <tr>
                                <td>Perilaku</td>
                                <td class="text-center">2</td>
                            </tr>
                            <tr>
                                <td>Lain - lain</td>
                                <td class="text-center">1</td>
                            </tr>

                            <tr>
                                <td rowspan="3">Gangguan Kognitif</td>
                                <td>Keterbatasan daya pikir</td>
                                <td class="text-center">3</td>
                                <td rowspan="3" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->kognitif_resiko ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Pelupa berkurangnya orientasi sekitar</td>
                                <td class="text-center">2</td>
                            </tr>
                            <tr>
                                <td>Dapat menggunakan daya pikir tanpa hambatan</td>
                                <td class="text-center">1</td>
                            </tr>

                            <tr>
                                <td rowspan="4">Faktor Lingkungan</td>
                                <td>Riwayat jatuh / Bayi-balita di tempat tidur</td>
                                <td class="text-center">4</td>
                                <td rowspan="4" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->lingkungan_resiko ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Menggunakan alat bantu / bayi-balita dalam ayunan</td>
                                <td class="text-center">3</td>
                            </tr>
                            <tr>
                                <td>Pasien di tempat tidur standar</td>
                                <td class="text-center">2</td>
                            </tr>
                            <tr>
                                <td>Area Pasien dirawat</td>
                                <td class="text-center">1</td>
                            </tr>

                            <tr>
                                <td rowspan="3">Respon pembedahan, sedasi &amp; anestesi</td>
                                <td>Dalam 24 jam</td>
                                <td class="text-center">3</td>
                                <td rowspan="3" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->respon_resiko ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Dalam 48 jam</td>
                                <td class="text-center">2</td>
                            </tr>
                            <tr>
                                <td>Lebih dari 48 jam / tidak ada respon</td>
                                <td class="text-center">1</td>
                            </tr>

                            <tr>
                                <td rowspan="3">Penggunaan obat-obatan</td>
                                <td>Sedative, barbiturate, anti depresan, diuretik, narkotik</td>
                                <td class="text-center">3</td>
                                <td rowspan="3" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->obat_resiko ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Salah satu dari obat diatas</td>
                                <td class="text-center">2</td>
                            </tr>
                            <tr>
                                <td>Obat-obatan lainnya / tanpa obat</td>
                                <td class="text-center">1</td>
                            </tr>

                            <tr>
                                <td class="text-bold">Keterangan Skor</td>
                                <td>
                                    @if (($assesper->total_resiko_anak ?? 0) <= 9)
                                        Resiko jatuh rendah
                                    @else
                                        Resiko jatuh Tinggi
                                    @endif
                                </td>
                                <td class="text-bold text-center">TOTAL</td>
                                <td class="text-bold text-center">{{ $assesper->total_resiko_anak ?? '' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <div class="page-break"></div>

    <!-- ==================== HALAMAN 2: SKRINING NUTRISI ==================== -->
    <div class="form-code">RM.04.01.2-IGD/REV.02/19</div>
    <div class="main-box">
        <table>
            <tr>
                <td style="width: 52%; padding: 0;" class="border-right">
                    <table>
                        <tr>
                            <td style="width: 55px; text-align: center; vertical-align: middle;">
                                <img src="{{ public_path('img/rsss.png') }}" style="width: 48px; height: auto;">
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                <div class="header-rs-title">PEMERINTAH KABUPATEN CIREBON</div>
                                <div class="header-rs-title">RUMAH SAKIT UMUM DAERAH WALED</div>
                                <div class="header-rs-sub">Jl. Prabu Kiansantang No. 4</div>
                                <div class="header-rs-sub">Telp. 0231 - 661126 Fax. 0231 - 664091 Cirebon</div>
                            </td>
                        </tr>
                    </table>
                    <div class="doc-title">ASESMEN KEPERAWATAN IGD</div>
                </td>
                <td style="width: 48%; vertical-align: middle;">
                    <table>
                        <tr>
                            <td style="width: 85px;">Nama</td>
                            <td style="width: 10px;">:</td>
                            <td class="text-bold">{{ $pasien->nama_px ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Tgl. Lahir</td>
                            <td>:</td>
                            <td>{{ $tgllahir }}</td>
                        </tr>
                        <tr>
                            <td>No. RM</td>
                            <td>:</td>
                            <td class="text-bold">{{ $pasien->no_rm ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Jenis Kelamin</td>
                            <td>:</td>
                            <td>{{ $pasien->jk ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>NIK</td>
                            <td>:</td>
                            <td>{{ $pasien->nik_bpjs ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="section-header">SKRINING NUTRISI</div>
        <table>
            <tr>
                <!-- NUTRISI DEWASA (MST) -->
                <td style="width: 50%; padding: 4px;" class="border-right">
                    <div class="text-center text-bold" style="margin-bottom: 4px;">Pasien dewasa menggunakan
                        Malnutrition Screening Tools (MST)</div>
                    <table class="border-all" style="font-size: 8.5pt;">
                        <thead>
                            <tr style="background: #f2f2f2;">
                                <th style="width: 8%;">No</th>
                                <th style="width: 68%;">Parameter</th>
                                <th style="width: 12%;">Nilai</th>
                                <th style="width: 12%;">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td rowspan="8" class="text-center text-bold">1</td>
                                <td>Apakah pasien mengalami penurunan berat badan yang tidak direncanakan?</td>
                                <td></td>
                                <td rowspan="8" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->penurunan_bb ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>a. Tidak (tidak terjadi penurunan dalam 6 bulan terakhir)</td>
                                <td class="text-center">0</td>
                            </tr>
                            <tr>
                                <td>b. Tidak yakin (tanyakan apakah baju / celana terasa longgar)</td>
                                <td class="text-center">2</td>
                            </tr>
                            <tr>
                                <td>c. Ya, berapakah penurunan berat badan tersebut?</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>&nbsp;&nbsp;&nbsp;&#9675; 1 - 5 Kg</td>
                                <td class="text-center">1</td>
                            </tr>
                            <tr>
                                <td>&nbsp;&nbsp;&nbsp;&#9675; 6 - 10 Kg</td>
                                <td class="text-center">2</td>
                            </tr>
                            <tr>
                                <td>&nbsp;&nbsp;&nbsp;&#9675; 11 - 15 Kg</td>
                                <td class="text-center">3</td>
                            </tr>
                            <tr>
                                <td>&nbsp;&nbsp;&nbsp;&#9675; &gt; 15 Kg</td>
                                <td class="text-center">4</td>
                            </tr>

                            <tr>
                                <td rowspan="3" class="text-center text-bold">2</td>
                                <td>Apakah asupan makanan pasien buruk akibat nafsu makan yang menurun **? (misalnya
                                    asupan makan hanya &frac14; dari biasanya)</td>
                                <td></td>
                                <td rowspan="3" class="text-center" style="vertical-align: middle;">
                                    {{ $assesper->asupan ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>a. Tidak</td>
                                <td class="text-center">0</td>
                            </tr>
                            <tr>
                                <td>b. Ya</td>
                                <td class="text-center">1</td>
                            </tr>

                            <tr>
                                <td colspan="3" class="text-bold">Total Skor</td>
                                <td class="text-center text-bold">{{ $assesper->total_nutrisi_dws ?? '' }}</td>
                            </tr>

                            <tr>
                                <td rowspan="3" class="text-center text-bold">3</td>
                                <td>Sakit berat **)</td>
                                <td></td>
                                <td rowspan="3" class="text-center"></td>
                            </tr>
                            <tr>
                                <td>Tidak</td>
                                <td class="text-center">0</td>
                            </tr>
                            <tr>
                                <td>Ya</td>
                                <td class="text-center">2</td>
                            </tr>

                            <tr>
                                <td colspan="3" class="text-bold">Total Skor Keseluruhan</td>
                                <td class="text-center text-bold">{{ $assesper->total_nutrisi_dws ?? '' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </td>

                <!-- NUTRISI ANAK (STRONG KIDS) -->
                <td style="width: 50%; padding: 4px;">
                    <div class="text-center text-bold" style="margin-bottom: 4px;">Pasien anak menggunakan Strong Kids
                    </div>
                    <table class="border-all" style="font-size: 8.5pt;">
                        <thead>
                            <tr style="background: #f2f2f2;">
                                <th style="width: 8%;">NO</th>
                                <th style="width: 64%;">PERTANYAAN</th>
                                <th style="width: 14%;">NILAI</th>
                                <th style="width: 14%;">KET</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center text-bold">1</td>
                                <td>Apakah pasien tampak Kurus?</td>
                                <td class="text-center">{{ $assesper->tampak_kurus ?? '' }}</td>
                                <td class="text-center">
                                    @if (($assesper->tampak_kurus ?? '') === '1')
                                        YA
                                    @elseif(($assesper->tampak_kurus ?? '') === '0')
                                        TIDAK
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-bold">2</td>
                                <td>Apakah ada penurunan BB selama satu bulan terakhir (berdasarkan penilaian objektif
                                    data BB bila ada / penilaian subjektif dari orang tua pasien ATAU untuk bayi &lt; 1
                                    tahun : BB tidak naik selama 3 bulan terakhir)?</td>
                                <td class="text-center">{{ $assesper->bb_sebulan ?? '' }}</td>
                                <td class="text-center">
                                    @if (($assesper->bb_sebulan ?? '') === '1')
                                        YA
                                    @elseif(($assesper->bb_sebulan ?? '') === '0')
                                        TIDAK
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-bold">3</td>
                                <td>
                                    Apakah terdapat salah satu dari kondisi berikut?<br>
                                    - Diare &gt; 5 kali/hari dan atau muntah &gt; 3 kali/hari dalam seminggu
                                    terakhir<br>
                                    - Asupan makanan berkurang selama 1 minggu terakhir
                                </td>
                                <td class="text-center">{{ $assesper->kondisi ?? '' }}</td>
                                <td class="text-center">
                                    @if (($assesper->kondisi ?? '') === '1')
                                        YA
                                    @elseif(($assesper->kondisi ?? '') === '0')
                                        TIDAK
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center text-bold">4</td>
                                <td>Apakah terdapat penyakit atau keadaan yang mengakibatkan pasien berisiko mengalami
                                    malnutrisi?</td>
                                <td class="text-center">{{ $assesper->kondisi ?? '' }}</td>
                                <td class="text-center">
                                    @if (($assesper->kondisi ?? '') === '2')
                                        YA
                                    @elseif(($assesper->kondisi ?? '') === '0')
                                        TIDAK
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" class="text-bold">Total Skor</td>
                                <td class="text-center text-bold">{{ $assesper->total_nutrisi_ank ?? '' }}</td>
                                <td class="text-center" style="font-size: 7.5pt;">
                                    @php $totAnakNut = $assesper->total_nutrisi_ank ?? 0; @endphp
                                    @if ($totAnakNut == 0)
                                        Beresiko Rendah
                                    @elseif($totAnakNut >= 1 && $totAnakNut <= 3)
                                        Beresiko Menengah
                                    @else
                                        Beresiko tinggi, dilaporkan ke DPJP
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <div class="page-break"></div>

    <!-- ==================== HALAMAN 3: DIAGNOSA, RENCANA, TINDAKAN & TTD ==================== -->
    <div class="main-box">
        <!-- DIAGNOSA KEPERAWATAN -->
        <div class="section-header" style="border-top: none;">DIAGNOSA KEPERAWATAN</div>
        <div style="padding: 5px 8px;">
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat1)) !!} Aktual / Risiko bersihan jalan nafas tidak
                efektif</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat2)) !!} Aktual / Risiko pola nafas tidak efektif</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat3)) !!} Aktual / Risiko gangguan pertukaran gas</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat4)) !!} Aktual / Risiko gangguan sirkulasi</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat5)) !!} Aktual / Risiko gangguan perfusi jaringan /
                cerebral</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat6)) !!} Hipertermia</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat7)) !!} Aktual / Risiko gangguan keseimbangan cairan
            </div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat8)) !!} Aktual / Risiko gangguan integritas kulit</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat9)) !!} Aktual / Risiko cemas / Takut</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat10)) !!} Risiko Penyebaran Toksik</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat11)) !!} Risiko cedera / Jatuh</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat12)) !!} Nyeri</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->diagnosa_perawat)) !!}
                {{ $assesper->diagnosa_perawat ?? 'Lainnya : ................................................' }}</div>
        </div>

        <!-- RENCANA ASUHAN KEPERAWATAN -->
        <div class="section-header">RENCANA ASUHAN KEPERAWATAN</div>
        <div style="padding: 5px 8px;">
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->rencana_asuhan1)) !!} Kaji keadaan umum pasien</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->rencana_asuhan2)) !!} Monitor tanda - tanda vital</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->rencana_asuhan2)) !!} Kolaborasi dengan tim medis</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->rencana_asuhan3)) !!} Berikan edukasi kepada pasien dan keluarga</div>
            <div style="margin-bottom: 3px;">{!! $chk(!empty($assesper->rencana_asuhan)) !!}
                {{ !empty($assesper->rencana_asuhan) ? $assesper->rencana_asuhan : 'Lainnya' }}</div>
        </div>

        <!-- TINDAKAN KEPERAWATAN DAN EVALUASI -->
        <div class="section-header">TINDAKAN KEPERAWATAN DAN EVALUASI</div>
        <table class="border-all" style="border-left: none; border-right: none;">
            <thead>
                <tr style="background: #f9f9f9;">
                    <th style="width: 24%; border-left: none;">Tanggal &amp; Jam</th>
                    <th style="width: 76%; border-right: none;">Tindakan Keperawatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tindakanp as $t)
                    <tr>
                        <td style="border-left: none;">{{ $t->tgl_plan }}, {{ $t->waktu_tindakan }} WIB</td>
                        <td style="border-right: none;">{{ $t->tindakan_keperawatan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td style="border-left: none; height: 25px;">-</td>
                        <td style="border-right: none;">-</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- KOLABORASI -->
        <div class="section-header" style="border-top: none;">KOLABORASI</div>
        <table style="margin: 4px 0;">
            <tr>
                <td style="width: 20%;">{!! $chk(!empty($assesper->kolaborasi_1)) !!} Infus / IVFD</td>
                <td style="width: 20%;">{!! $chk(!empty($assesper->kolaborasi_2)) !!} Oksigenasi</td>
                <td style="width: 20%;">{!! $chk(!empty($assesper->kolaborasi_3)) !!} NGT</td>
                <td style="width: 20%;">{!! $chk(!empty($assesper->kolaborasi_4)) !!} Defibrilasi</td>
                <td style="width: 20%;">{!! $chk(!empty($assesper->kolaborasi_5)) !!} Suction</td>
            </tr>
            <tr>
                <td>{!! $chk(!empty($assesper->kolaborasi_6)) !!} LAB</td>
                <td>{!! $chk(!empty($assesper->kolaborasi_7)) !!} Nebulizer</td>
                <td>{!! $chk(!empty($assesper->kolaborasi_8)) !!} Mengumbah Lambung</td>
                <td>{!! $chk(!empty($assesper->kolaborasi_9)) !!} Mayo</td>
                <td>{!! $chk(!empty($assesper->kolaborasi_10)) !!} Explorasi / Irigasi</td>
            </tr>
            <tr>
                <td>{!! $chk(!empty($assesper->kolaborasi_11)) !!} EKG</td>
                <td>{!! $chk(!empty($assesper->kolaborasi_12)) !!} Saturasi Oksigen</td>
                <td>{!! $chk(!empty($assesper->kolaborasi_13)) !!} Kateter</td>
                <td>{!! $chk(!empty($assesper->kolaborasi_14)) !!} ETT</td>
                <td>{!! $chk(!empty($assesper->kolaborasi_15)) !!} Obat</td>
            </tr>
        </table>

        <!-- TANDA TANGAN -->
        <div class="section-header text-center">Yang Melakukan Asesmen</div>
        <table class="border-all" style="border: none;">
            <tr>
                <th style="width: 33.3%; border-left: none; border-top: none;">Tanggal dan Jam selesai Asesmen</th>
                <th style="width: 33.3%; border-top: none;">Nama Perawat</th>
                <th style="width: 33.3%; border-right: none; border-top: none;">Tanda Tangan</th>
            </tr>
            <tr>
                <td
                    style="height: 65px; text-align: center; vertical-align: middle; border-left: none; border-bottom: none;">
                    {{ $assesper->tgl_plg ?? '-' }}
                </td>
                <td style="text-align: center; vertical-align: middle; border-bottom: none;">
                    {{ ($assesper->nama_perawat ?? '') . ' ' . ($assesper->nama_perawat1 ?? '') }}
                </td>
                <td style="text-align: center; vertical-align: middle; border-right: none; border-bottom: none;">
                    @if (!empty($qrCodeBase64))
                        <img src="data:image/png;base64,{{ $qrCodeBase64 }}" style="width: 55px; height: 55px;">
                    @endif
                </td>
            </tr>
        </table>
    </div>

</body>

</html>
