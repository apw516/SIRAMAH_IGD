<section class="content">
    <div class="container-fluid">
        <button class="btn btn-danger mb-2" onclick="location.reload()">Kembali</button>
        <div class="row ermperawatview1">
            <div class="col-md-2">
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <div class="text-center">
                            @if ($jk == 'L')
                                <img class="profile-user-img img-fluid img-circle"
                                    src="{{ asset('public/adminlte/dist/img/avatar.png') }}" alt="User profile picture">
                            @else
                                <img class="profile-user-img img-fluid img-circle"
                                    src="{{ asset('public/adminlte/dist/img/avatar3.png') }}"
                                    alt="User profile picture">
                            @endif
                        </div>
                        <h4 class=" text-center">{{ $namapx }}</h4>
                        <h3 class="text-center">{{ $norm }}</h3>
                        <input type="text" name="norm" id="norm" value="{{ $norm }}" hidden>
                        <input type="text" name="kj" id="kj" value="{{ $kj }}" hidden>
                        <input type="text" name="tglmasuk" id="tglmasuk" value="{{ $tglmasuk }}" hidden>
                        <style>
                            .ttv-grid {
                                display: grid;
                                grid-template-columns: repeat(2, minmax(0, 1fr));
                                /* Selalu 2 kolom menyamping per baris */
                                gap: 10px;
                            }

                            .ttv-item {
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                                padding: 8px 12px;
                                border: 1px solid #dee2e6;
                                border-radius: 6px;
                                background-color: #fff;
                                font-size: 13px;
                            }

                            .ttv-label {
                                font-weight: 600;
                                color: #495057;
                                margin-right: 8px;
                            }

                            .ttv-value {
                                font-weight: 500;
                                color: #212529;
                                text-align: right;
                                white-space: nowrap;
                            }

                            @media (max-width: 480px) {
                                .ttv-grid {
                                    grid-template-columns: 1fr;
                                }
                            }
                        </style>
                        @php
                            $dataTtv = null;
                            $labelBaris6 = 'Usia';
                            $nilaiBaris6 = '';
                            $satuanBaris6 = 'Th';
                            $nilaiGcs = '';
                            $nilaiSpo2 = '';

                            if ($unit == '1002') {
                                if (!empty($ttv) && isset($ttv[0])) {
                                    $dataTtv = $ttv[0];
                                    $nilaiBaris6 = $dataTtv->umur ?? '';
                                    $nilaiGcs = $dataTtv->GCS ?? '';
                                    $nilaiSpo2 = $dataTtv->spo2 ?? '';
                                }
                            } else {
                                if (!empty($ttvb) && isset($ttvb[0])) {
                                    $dataTtv = $ttvb[0];
                                    $labelBaris6 = 'Tinggi Badan';
                                    $nilaiBaris6 = $dataTtv->tinggi_badan ?? '';
                                    $satuanBaris6 = 'cm';
                                    $nilaiGcs = $dataTtv->GCS ?? '';
                                    $nilaiSpo2 = $dataTtv->SPO2 ?? '';
                                } elseif (!empty($ttvc) && isset($ttvc[0])) {
                                    $dataTtv = $ttvc[0];
                                    $nilaiBaris6 = $dataTtv->umur ?? '';
                                    $nilaiGcs = $dataTtv->gcs ?? '';
                                    $nilaiSpo2 = $dataTtv->spo2 ?? '';
                                }
                            }

                            $itemsTtv = [
                                ['label' => 'TD', 'value' => $dataTtv->tekanan_darah ?? '', 'unit' => 'mmhg'],
                                ['label' => 'Nadi', 'value' => $dataTtv->frekuensi_nadi ?? '', 'unit' => 'x/menit'],
                                [
                                    'label' => 'Frekuensi Pernafasan',
                                    'value' => $dataTtv->frekuensi_nafas ?? '',
                                    'unit' => 'x/menit',
                                ],
                                ['label' => 'Suhu', 'value' => $dataTtv->suhu ?? '', 'unit' => '°C'],
                                ['label' => 'Berat badan', 'value' => $dataTtv->berat_badan ?? '', 'unit' => 'Kg'],
                                ['label' => $labelBaris6, 'value' => $nilaiBaris6, 'unit' => $satuanBaris6],
                                ['label' => 'Keadaan Umum', 'value' => $dataTtv->keadaan_umum ?? '', 'unit' => ''],
                                ['label' => 'Kesadaran', 'value' => $dataTtv->kesadaran ?? '', 'unit' => ''],
                                ['label' => 'GCS', 'value' => $nilaiGcs, 'unit' => ''],
                                ['label' => 'SPO2', 'value' => $nilaiSpo2, 'unit' => ''],
                            ];
                        @endphp
                        <p class="text-muted text-center mb-2">PASIEN INSTALASI GAWAT DARURAT</p>
                        <div class="ttv-grid mb-3">
                            @foreach ($itemsTtv as $item)
                                <div class="ttv-item">
                                    <span class="ttv-label">{{ $item['label'] }}</span>
                                    <span class="ttv-value">
                                        {{ $item['value'] }}
                                        @if ($item['unit'] !== '')
                                            <small class="text-muted">{{ $item['unit'] }}</small>
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <a href="#" class="btn btn-primary btn-block riwayatcpptperawat"><b>Catatan
                                Medis</b></a>
                    </div>

                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pemeriksaan Pasien</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <ul class="nav nav-pills flex-column">
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link cpptperawat">
                                    <i class="fas fa-male mr-2"></i>Asesmen Awal Perawat
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link pemantauan">
                                    <i class="fas fa-male mr-2"></i>Pemantauan Tanda Vital Pasien
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link transferpasien">
                                    <i class="fas fa-book mr-2"></i>Catatan Transfer Pasien
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link rencanaplg">
                                    <i class="fas fa-filter mr-2"></i>Rencana Pemulangan Pasien
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link sri">
                                    <i class="fas fa-filter mr-2"></i>Surat Rujukan Intern
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link upload">
                                    <i class="fas fa-filter mr-2"></i>Upload Dokumen
                                </a>
                            </li>
                            @if ($unit == '1023')
                                <li class="nav-item" id="pemeriksaan">
                                    <a href="#" class="nav-link orderlabkebidanan">
                                        <i class="fas fa-filter mr-2"></i>ORDER LAB (PROGRESS)
                                    </a>
                                </li>
                            @else
                            @endif
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link resumecpptdokter">
                                    <i class="fas fa-filter mr-2"></i>Resume
                                </a>
                            </li>

                        </ul>
                    </div>
                    <!-- /.card-body -->
                </div>


            </div>
            <div class="col-md-10">
                <div class="scroll">
                    <div class="card">
                        <div class="card card-info formermperawat">
                            @if ($cek == null)
                                <h1 style="margin-left:10px" class="text-danger">Tidak Ada Hasil Cppt </h1>
                            @else
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-header bg-info">
                                             Catatan Perkembangan Pasien Terintegrasi
                                            {{-- <a class=" btn btn-info btn-sm" id="hasillabo">
                                                <i class="bi bi-journal-text"></i>
                                                Hasil laboratorium
                                            </a>
                                            <a class=" btn btn-info btn-sm " id="hasilradio">
                                                <i class="bi bi-journal-text "></i>
                                                Hasil Radiologi
                                            </a>
                                            <a class=" btn btn-info btn-sm hasilcppt " id="hasilpa" href="#">
                                                <i class="bi bi-journal-text"></i>
                                                Hasil Lab PA
                                            </a> --}}
                                        </div>
                                    </div>

                                </div>
                                <div class="card-body hasil">
                                    <!-- hasillab -->
                                    <div id="hasillab" class="modal">

                                        <!-- Modal content -->
                                        <div class="modal-content" style="margin-bottom: 30px">
                                            <span class="close float-right">&times;</span>
                                            @if ($cek1 == null)
                                                <h4>Tidak ada Hasil Laboratorium</h4>
                                            @else
                                                @foreach ($cek1 as $c)
                                                    <div class="card">
                                                        <div class="card-header"></div>
                                                        <div class="card-body">
                                                            <iframe
                                                                src="//192.168.2.74/smartlab_waled/his/his_report?hisno={{ $c->kode_layanan_header }}"
                                                                width="1350px" height="650px"></iframe>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>

                                    </div>
                                    <!-- hasilradiologi -->
                                    <div id="hasilradioo" class="modall">

                                        <!-- Modal content -->
                                        <div class="modal-content" style="margin-bottom: 30px">

                                            <span class="closee float-right">&times;</span>
                                            @if ($cekr == null)
                                                <h4>Tidak ada Hasil Radiologi</h4>
                                            @else
                                                @foreach ($cekr as $c)
                                                    <div class="card">
                                                        <div class="card-header"></div>
                                                        <div class="card-body">
                                                            <iframe
                                                                src="http://192.168.10.17/ZFP?mode=proxy&lights=on&titlebar=on#View&ris_exam_id={{ $c->acc_number }}&un=radiologi&pw=YnanEegSoQr0lxvKr59DTyTO44qTbzbn9koNCrajqCRwHCVhfQAddGf%2f4PNjqOaV"
                                                                width="1100px" height="1000px"></iframe>
                                                            <iframe
                                                                src="http://192.168.10.17/ZFP?mode=proxy&lights=on&titlebar=on#View&ris_pat_id={{ $c->no_rm }}&un=radiologi&pw=YnanEegSoQr0lxvKr59DTyTO44qTbzbn9koNCrajqCRwHCVhfQAddGf%2f4PNjqOaV"
                                                                width="100%" height="600px"></iframe>

                                                            <iframe
                                                                src="https://192.168.2.233/expertise/cetak0.php?IDs={{ $c->id_header }}&IDd={{ $c->id_detail }}&tgl_cetak={{ $c->tanggalnya }}"
                                                                width="1000px" height="600px"></iframe>

                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                        </div>

                                    </div>
                                    <!-- hasillapa -->
                                    <div id="hasillabpa" class="modalll">

                                        <!-- Modal content -->
                                        <div class="modal-content" style="margin-bottom: 30px">

                                            <span class="closeee float-right">&times;</span>
                                            @if ($cekpa == null)
                                                <h4>Tidak ada Hasil Lab PA </h4>
                                            @else
                                                @foreach ($cekpa as $pa => $p)
                                                    <div class="card card-primary card-outline">
                                                        <div class="card-header">
                                                            <h3 class="card-title">Hasil Expertise Patologi Anatomi
                                                                {{ $p->tgl_baca }}
                                                            </h3>
                                                        </div>

                                                        <div class="card-body">
                                                            <div class="note-editable card-block"
                                                                contenteditable="true" role="textbox"
                                                                aria-multiline="true" spellcheck="true"
                                                                autocorrect="true">
                                                                <h1><u>{{ $p->nama_px }}
                                                                    </u></h1>
                                                                <h4>{{ $p->kode_header }}</h4>
                                                                <p>{{ $p->hasil }}</p>
                                                                <ul>
                                                                    <li>{{ $p->tipe }}</li>
                                                                    <li>{{ $p->diagnostik_klinik }}</li>
                                                                    <li>{{ $p->diagnostik_pasca_bedah }}</li>
                                                                </ul>
                                                                <p>Dokter Baca</p>
                                                                <p>{{ $p->nama_dokter }}</p>
                                                            </div>
                                                        </div>



                                                    </div>
                                                @endforeach

                                            @endif

                                        </div>

                                    </div>
                                </div>
                                @foreach ($cek as $k)
                                    <div class="box box-solid collapsed-box">
                                        <div class="card-header "
                                            style="margin-top: 10px; margin-left:10px; margin-right:10px;background-color: rgba(110, 245, 137, 0.745)"">
                                            <div>

                                                <h3 class=" card-title"> {{ $k->nama_unit }} </h3>
                                                <h5> {{ $k->tgl_kunjungan }}</h5>
                                            </div>
                                            <div class="card-tools pull-right">
                                                <button class="btn btn-default btn-sm" data-widget="collapse"><i
                                                        class="fa fa-plus"></i></button>
                                            </div>
                                        </div>
                                        <div style="display: none;" class="box-body">
                                            <div class="mailbox-read-message">
                                                <p style="font-weight: bolder;">1. SUBJEK</p>
                                                <table class="table text-sm">

                                                    <tbody>
                                                        <tr>
                                                            <td class="text-bold font-italic">Sumber Data</td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->sumber_data }}">

                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Keluhan Pasien</td>
                                                            <td rowspan="4">
                                                                <textarea class="form-control" rows="3">{{ $k->keluhan_pasien }}</textarea>

                                                            </td>
                                                        </tr>

                                                    </tbody>

                                                </table>

                                                <table class="table text-sm">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="4" class="text-center bg-secondary">Tanda
                                                                -
                                                                Tanda Vital</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-bold font-italic">Tekanan Darah</td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->tekanan_darah }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text"
                                                                            id="basic-addon2">mmHg</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-bold font-italic">Frekuensi Nadi</td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Frekuensi nadi pasien ..."
                                                                        id="frekuensinadi" name="frekuensinadi"
                                                                        aria-label="Recipient's username"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->frekuensi_nadi }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text"
                                                                            id="basic-addon2">x/menit</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Frekuensi Nafas</td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Frekuensi Nafas Pasien ..."
                                                                        name="frekuensinafas" id="frekuensinafas"
                                                                        aria-label="Recipient's username"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->frekuensi_nafas }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text"
                                                                            id="basic-addon2">x/menit</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-bold font-italic">Suhu</td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Suhu tubuh pasien ..."
                                                                        aria-label="Suhu tubuh pasien"
                                                                        name="suhutubuh" id="suhutubuh"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->suhu_tubuh }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text"
                                                                            id="basic-addon2">°C</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Berat Badan</td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Berat badan Pasien ..."
                                                                        name="beratbadan" id="beratbadan"
                                                                        aria-label="Recipient's username"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->beratbadan }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text"
                                                                            id="basic-addon2">kg</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-bold font-italic">Umur</td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Umur pasien ..."
                                                                        aria-label="Suhu tubuh pasien" name="usia"
                                                                        id="usia" aria-describedby="basic-addon2"
                                                                        value="{{ $k->umur }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text"
                                                                            id="basic-addon2">Thn</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>

                                                <table class="table text-sm">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="4" class="text-center bg-secondary">
                                                                Riwayat Kesehatan</th>
                                                        </tr>
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-bold font-italic">Riwayat Kelahiran (bagi
                                                                pasien anak)</td>
                                                            <td>
                                                                <div class="input-group">
                                                                    @if ($k->riwyat_kelahiran_pasien_anak == 'NULL')
                                                                        <input type="text" class="form-control"
                                                                            aria-label="Recipient's username"
                                                                            id="tekanandarah" name="tekanandarah"
                                                                            aria-describedby="basic-addon2"
                                                                            value="Tidak ada">
                                                                    @else
                                                                        <input type="text" class="form-control"
                                                                            aria-label="Recipient's username"
                                                                            id="tekanandarah" name="tekanandarah"
                                                                            aria-describedby="basic-addon2"
                                                                            value="{{ $k->riwyat_kelahiran_pasien_anak }}">
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Riwayat Kehamilan (bagi
                                                                pasien wanita)</td>
                                                            <td>
                                                                @if ($k->riwayat_kehamilan_pasien_wanita == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->riwayat_kehamilan_pasien_wanita }}">
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Riwayat Penyakit Sekarang
                                                            </td>
                                                            <td>
                                                                @if ($k->riwyat_penyakit_sekarang == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->riwyat_penyakit_sekarang }}">
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>

                                                </table>
                                                <table class="table text-sm">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="4" class="text-center bg-secondary">
                                                                Riwayat Penyakit Dahulu</th>
                                                        </tr>
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-bold font-italic">Hipertensi </td>
                                                            <td>
                                                                <div class="input-group">
                                                                    @if ($k->hipertensi == 'NULL')
                                                                        <input type="text" class="form-control"
                                                                            aria-label="Recipient's username"
                                                                            id="tekanandarah" name="tekanandarah"
                                                                            aria-describedby="basic-addon2"
                                                                            value="Tidak ada">
                                                                    @else
                                                                        <input type="text" class="form-control"
                                                                            aria-label="Recipient's username"
                                                                            id="tekanandarah" name="tekanandarah"
                                                                            aria-describedby="basic-addon2"
                                                                            value="{{ $k->hipertensi }}">
                                                                    @endif
                                                                </div>
                                                            </td>
                                                            <td class="text-bold font-italic">Kencing Manis </td>
                                                            <td>
                                                                <div class="input-group">
                                                                    @if ($k->kencingmanis == 'NULL')
                                                                        <input type="text" class="form-control"
                                                                            aria-label="Recipient's username"
                                                                            id="tekanandarah" name="tekanandarah"
                                                                            aria-describedby="basic-addon2"
                                                                            value="Tidak ada">
                                                                    @else
                                                                        <input type="text" class="form-control"
                                                                            aria-label="Recipient's username"
                                                                            id="tekanandarah" name="tekanandarah"
                                                                            aria-describedby="basic-addon2"
                                                                            value="{{ $k->kencingmanis }}">
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Jantung</td>
                                                            <td>
                                                                @if ($k->jantung == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->jantung }}">
                                                                @endif
                                                            </td>
                                                            <td class="text-bold font-italic">Stroke</td>
                                                            <td>
                                                                @if ($k->stroke == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->stroke }}">
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Hepatitis</td>
                                                            <td>
                                                                @if ($k->hepatitis == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->hepatitis }}">
                                                                @endif
                                                            </td>
                                                            <td class="text-bold font-italic">Ashma</td>
                                                            <td>
                                                                @if ($k->asthma == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->asthma }}">
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Ginjal</td>
                                                            <td>
                                                                @if ($k->ginjal == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->ginjal }}">
                                                                @endif
                                                            </td>
                                                            <td class="text-bold font-italic">Ashma</td>
                                                            <td>
                                                                @if ($k->tbparu == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->tbparu }}">
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Lainya</td>
                                                            <td>
                                                                @if ($k->riwayatlain == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->riwayatlain }}">
                                                                @endif
                                                            </td>
                                                            <td class="text-bold font-italic">Lain</td>
                                                            <td>
                                                                <input type="text" class="form-control"
                                                                    aria-label="Recipient's username"
                                                                    id="tekanandarah" name="tekanandarah"
                                                                    aria-describedby="basic-addon2" value="">

                                                            </td>
                                                        </tr>
                                                    </tbody>

                                                </table>
                                                <table class="table text-sm">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="2" class="text-center bg-secondary">
                                                                Pemeriksaan Fisik</th>
                                                        </tr>
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="2">
                                                                <p style="font-weight: bolder;">
                                                                    {{ $k->pemeriksaan_fisik }}
                                                                </p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Kesadaran</td>
                                                            <td>
                                                                <div class="input-group">
                                                                    @if ($k->kesadaran == 'NULL')
                                                                        <input type="text" class="form-control"
                                                                            aria-label="Recipient's username"
                                                                            id="tekanandarah" name="tekanandarah"
                                                                            aria-describedby="basic-addon2"
                                                                            value="Tidak ada">
                                                                    @else
                                                                        <input type="text" class="form-control"
                                                                            aria-label="Recipient's username"
                                                                            id="tekanandarah" name="tekanandarah"
                                                                            aria-describedby="basic-addon2"
                                                                            value="{{ $k->kesadaran }}">
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Diagnosa Kerja</td>
                                                            <td>
                                                                @if ($k->diagnosakerja == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->diagnosakerja }}">
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Diagnosa Banding</td>
                                                            <td>
                                                                @if ($k->diagnosabanding == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->diagnosabanding }}">
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold font-italic">Rencana Kerja</td>
                                                            <td>
                                                                @if ($k->rencanakerja == 'NULL')
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="tidak ada">
                                                                @else
                                                                    <input type="text" class="form-control"
                                                                        aria-label="Recipient's username"
                                                                        id="tekanandarah" name="tekanandarah"
                                                                        aria-describedby="basic-addon2"
                                                                        value="{{ $k->rencanakerja }}">
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>

                                                </table>
                                                <table class="table text-sm">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="2" class="text-center bg-secondary">Hasil
                                                                Pemeriksaan Khusus</th>
                                                        </tr>
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="2">
                                                                @if ($k->pemeriksaan_khusus == 'NULL')
                                                                    <p style="font-weight: bolder;">TIDAK ADA
                                                                        PEMERIKSAAN KHUSUS</p>
                                                                @else
                                                                    <p style="font-weight: bolder;">
                                                                        {{ $k->pemeriksaan_khusus }}
                                                                        {{ $k->pemeriksaan_khusus_2 }}
                                                                    </p>
                                                                @endif
                                                            </td>
                                                        </tr>




                                                    </tbody>

                                                </table>
                                                <p>Thanks,<br>Jane</p>
                                            </div>
                                        </div><!-- /.box-body -->
                                    </div><!-- /.box -->
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<script>
    $("[data-widget='collapse']").click(function() {
        //Find the box parent
        var box = $(this).parents(".box").first();
        //Find the body and the footer
        var bf = box.find(".box-body, .box-footer");
        if (!box.hasClass("collapsed-box")) {
            box.addClass("collapsed-box");
            bf.slideUp();
        } else {
            box.removeClass("collapsed-box");
            bf.slideDown();
        }
    });

    $(".orderlabkebidanan").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()
        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('orderlabkebidanan') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".pemantauan").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('pemantauan') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".transferpasien").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('transferpasien') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".riwayatcpptperawat").click(function() {
        spinner = $('#loader2');
        spinner.show();
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm

            },
            url: '<?= route('riwayatcpptperawat') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".cpptperawat").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('formermperawat') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".rencanaplg").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('rencanaplg') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".sri").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('sri') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".upload").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('upload') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".resumecpptdokter").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                kj,
                norm

            },
            url: '<?= route('resumecpptdokter') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });

    var modal = document.getElementById("hasillab");

    // Get the button that opens the modal
    var btn = document.getElementById("hasillabo");

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks the button, open the modal
    btn.onclick = function() {
        modal.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }


    //hasil radiologi
    // Get the modal
    var modall = document.getElementById("hasilradioo");

    // Get the button that opens the modal
    var btn = document.getElementById("hasilradio");

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("closee")[0];

    // When the user clicks the button, open the modal
    btn.onclick = function() {
        modall.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modall.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modall) {
            modall.style.display = "none";
        }
    }

    //hasil lab pa
    // Get the modal
    var modalll = document.getElementById("hasillabpa");

    // Get the button that opens the modal
    var btn = document.getElementById("hasilpa");

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("closeee")[0];

    // When the user clicks the button, open the modal
    btn.onclick = function() {
        modalll.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modalll.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modalll) {
            modalll.style.display = "none";
        }
    }
</script>
