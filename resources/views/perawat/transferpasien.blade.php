<div class="formcatatantf">

    <div class="card-header ">
        <h3 class="card-title">CATATAN TRANSFER PASIEN GAWAT DARURAT</h3>
    </div>
    <input hidden type="text" class="form-control" placeholder="Tekanan darah pasien ..." aria-label="Recipient's username" id="norm" name="norm" aria-describedby="basic-addon2" value="{{$norm}}">
    <input hidden type="text" class="form-control" placeholder="Tekanan darah pasien ..." aria-label="Recipient's username" id="kj" name="kj" aria-describedby="basic-addon2" value="{{$kj}}">

    @if ($tf != NULL)
    <div class="ml-2">
        <div id="form-container" class="formtransferpasien">
            {{-- form isi transfer --}}
            <div class="row mt-2">

                <div class="col-md-12">
                    <table class="table">
                        <tbody>

                            <tr>
                                <td class="text-bold font-italic">Keputusan Ke Ruang</td>

                                <td>
                                    <div class="row">

                                        <select class="form-control selectpoli" name="tinjutt" id="tinjutt">
                                            <option value="{{$tf[0]->pindah_ke}}">{{$tf[0]->pindah_ke}}
                                            </option>
                                            @foreach ($poli as $i => $p)
                                            <option value="{{ $p->nama_unit }}">{{ $p->nama_unit }}
                                            </option>
                                            @endforeach



                                        </select>


                                    </div>
                                </td>
                                <td class="text-bold font-italic">Tanggal dan Jam Transfer</td>
                                <td>
                                    <input class="form-control" type="datetime-local" value="{{$tf[0]->tgl_pindah}}" name="tgl_pindah" id="tgl_pindah">


                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Tanggal Penyerahan Transfer</td>
                                <td>
                                    <input class="form-control" type="datetime-local" value="{{$tf[0]->tgl_pengkajian_transfer}}" name="tgl_input_transfer" id="tgl_input_transfer">
                                    <input hidden type="text" class="form-control" placeholder="Tekanan darah pasien ..." aria-label="Recipient's username" id="norm" name="norm" aria-describedby="basic-addon2" value="{{$norm}}">
                                    <input hidden type="text" class="form-control" placeholder="Tekanan darah pasien ..." aria-label="Recipient's username" id="kj" name="kj" aria-describedby="basic-addon2" value="{{$kj}}">


                                </td>
                                <!-- <td class="text-bold font-italic">Tanggal Selesai Transfer</td>
                                <td>
                                    <input class="form-control" type="datetime-local" value="{{$tf[0]->tgl_selesai_transfer}}" name="tgl_selesai_transfer" id="tgl_selesai_transfer">


                                </td> -->
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Dokter yang merawat</td>

                                <td>
                                    <!-- <input class="form-control" type="text" value="" name="doktergp" id="doktergp"> -->
                                    <label>PILIH DOKTER</label><select class="form-control selectjp" id="doktergp" name="doktergp">
                                        <option value="{{$tf[0]->dokter_yang_merawat}}">{{$tf[0]->dokter_yang_merawat}}</option>
                                        @foreach ($dpjp as $i => $p)
                                        <option value="{{ $p->nama_paramedis }}">{{ $p->nama_paramedis }}</option>
                                        @endforeach
                                    </select>

                                </td>
                                <td>
                                    <label for="">Alasan di Rawat</label>
                                    <input class="form-control" type="text" value="{{$tf[0]->alasan_dirawat}}" name="alasan_rawat" id="alasan_rawat">

                                </td>
                                <td>
                                    <label for="">Alasan Pindah</label>

                                    <input class="form-control" type="text" value="{{$tf[0]->alasan_pindah}}" name="alasan_pindah" id="alasan_pindah">


                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">S (Situation)</td>

                                <td>
                                    <input class="form-control" type="text" value="{{$tf[0]->keluhan_pasien_terkini}}" name="situation" id="situation">

                                </td>
                                <td class="text-bold font-italic">B (Backgorund)</td>

                                <td>

                                    <input class="form-control" type="text" value="{{$tf[0]->keterangan_background
                                    }}" name="background" id="background">


                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <label for="">Kondisi Pasien saat Pindah : Kesadaran :</label>
                                </td>
                            </tr>

                            <tr>


                                <td>
                                    <div class="form-check form-check-inline">
                                        @if($tf[0]->kondisi_kesadaran == 'Compos Mentis')
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" checked value="Compos Mentis">
                                        <label class="form-check-label" for="inlineRadio1">Compos Mentis</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" value="Compos Mentis">
                                        <label class="form-check-label" for="inlineRadio1">Compos Mentis</label>

                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check form-check-inline">
                                        @if($tf[0]->kondisi_kesadaran == 'Apatis')
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" checked value="Apatis">
                                        <label class="form-check-label" for="inlineRadio1">Apatis</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" value="Apatis">
                                        <label class="form-check-label" for="inlineRadio1">Apatis</label>
                                        @endif

                                    </div>
                                </td>

                                <td>
                                    <div class="form-check form-check-inline">
                                        @if($tf[0]->kondisi_kesadaran == 'Delirium')
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" checked value="Delirium">
                                        <label class="form-check-label" for="inlineRadio1">Delirium</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" value="Delirium">
                                        <label class="form-check-label" for="inlineRadio1">Delirium</label>
                                        @endif

                                    </div>

                                </td>
                                <td>
                                    <div class="form-check form-check-inline">
                                        @if($tf[0]->kondisi_kesadaran == 'Sopor')
                                        <input class="form-check-input" type="checkbox" name="kesadaran" checked id="kesadaran" value="Sopor">
                                        <label class="form-check-label" for="inlineRadio1">Sopor</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" value="Sopor">
                                        <label class="form-check-label" for="inlineRadio1">Sopor</label>
                                        @endif

                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td>
                                    <label for="">GCS</label>
                                    <input class="form-control" type="text" value="" name="gcs" id="gcs">

                                </td>
                                <td>
                                    <label for="">E</label>
                                    <input class="form-control" type="text" value="{{$tf[0]->gcs_e}}" name="E" id="E">

                                </td>
                                <td>
                                    <label for="">M</label>
                                    <input class="form-control" type="text" value="{{$tf[0]->gcs_m}}" name="M" id="M">

                                </td>
                                <td>
                                    <label for="">V</label>
                                    <input class="form-control" type="text" value="{{$tf[0]->gcs_v}}" name="V" id="V">

                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-bold font-italic">Tekanan Darah</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Tekanan darah pasien ..." aria-label="Recipient's username" id="tekanandarah" name="tekanandarah" aria-describedby="basic-addon2" value="{{$tf[0]->tekanan_darah}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">mmHg</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-bold font-italic">Frekuensi Nadi</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Frekuensi nadi pasien ..." id="frekuensinadi" name="frekuensinadi" aria-label="Recipient's username" aria-describedby="basic-addon2" value="{{$tf[0]->nadi}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">x/menit</span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Frekuensi Nafas</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Frekuensi Nafas Pasien ..." name="frekuensinafas" id="frekuensinafas" aria-label="Recipient's username" aria-describedby="basic-addon2" value="{{$tf[0]->pernafasan}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">x/menit</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-bold font-italic">Suhu</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Suhu tubuh pasien ..." aria-label="Suhu tubuh pasien" name="suhutubuh" id="suhutubuh" aria-describedby="basic-addon2" value="{{$tf[0]->suhu}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">°C</span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Penggunaan Oksigen</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Penggunaan oksigen ..." name="oksigen" id="oksigen" aria-label="Recipient's username" aria-describedby="basic-addon2" value="{{$tf[0]->penggunaan_oksigen}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">L/menit</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-bold font-italic">Cairan Parental</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Cairan Parental ..." aria-label="Cairan Parental" name="parental" id="parental" aria-describedby="basic-addon2" value="{{$tf[0]->cairan_perenteral}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">ml/24 jam</span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Transfusi </td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="transfusi pasien ..." aria-label="Transfusi" name="transfusi" id="transfusi" aria-describedby="basic-addon2" value="{{$tf[0]->transfusi}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">ml</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <label for="">
                                        Penggunaan Cateter
                                    </label>
                                    <div class="form-check">
                                        @if($tf[0]->penggunaan_cateter == 'Ada')
                                        <input class="form-check-input" type="radio" name="cateter" checked id="cateter" value="Ada">
                                        <label class="form-check-label">Ada</label>
                                        @else
                                        <input class="form-check-input" type="radio" name="cateter" id="cateter" value="Ada">
                                        <label class="form-check-label">Ada</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->penggunaan_cateter == 'Tidak')
                                        <input class="form-check-input" type="radio" name="cateter" checked id="cateter" value="Tidak">
                                        <label class="form-check-label">Tidak</label>
                                        @else
                                        <input class="form-check-input" type="radio" name="cateter" id="cateter" value="Tidak">
                                        <label class="form-check-label">Tidak</label>
                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <label for="">
                                        Tanggal dan Jam Pemakaian
                                    </label>
                                    <input class="form-control" type="datetime-local" value="{{$tf[0]->tgl_pemakaian}}" name="tgl_cateter" id="tgl_cateter">

                                </td>
                            </tr>

                        </tbody>
                    </table>
                    <table class="table">
                        <tbody>

                            <tr>
                                <td class="text-bold font-italic">Hasil Pemeriksaan selama Dirawat (Pemeriksaan Fisik dan penunjang yang mendukung diagnosis)

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="hasil_pemeriksaan" id="hasil_pemeriksaan" value="{{$tf[0]->hasil_pemeriksaan_selama_dirawat}}">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Prosedur / Tindakan yang sudah dilakukan :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="prosedur" id="prosedur" value="{{$tf[0]->tindakan_yang_sudah_dilakukan}}">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Diagnosa medis :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="diagd" id="diagd" value="{{$tf[0]->diagnosa_medis}}">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Diagnosa Keperawatan :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="diagp" id="diagp" value="{{$tf[0]->diagnosa_keperawatan}}">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Prosedur / Tindakan yang belum dilakukan / saran untuk mengatasi masalah pasien :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="prosedur_tindakan" id="prosedur_tindakan" value="{{$tf[0]->tindakan_belum_dilakukan}}">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Diet :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="diet" id="diet" value="{{$tf[0]->diet}}">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Mobilisasi :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="Mobilisasi" id="Mobilisasi" value="{{$tf[0]->mobilisasi}}">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Edukasi :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="Edukasi" id="Edukasi" value="{{$tf[0]->edukasi}}">
                                    </div>
                                </td>

                            </tr>
                        </tbody>
                    </table>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-bold font-italic">Pengobatan yang di lanjutkan di rumah : </td>

                            </tr>
                            <tr>
                                <td>
                                    <table id="tableobatrekon" class="table">
                                        <thead>
                                            <th hidden>ID</th>
                                            <th>Nama Obat</th>
                                            <th>Dosis</th>
                                            <th>Aturan Pakai</th>
                                            <th>Instruksi Khusus</th>

                                            <th>Action</th>

                                        </thead>
                                        <tbody>
                                            @foreach ($obatplg as $ri => $r)
                                            <tr>
                                                <td class="id" hidden>{{$r->id}}</td>
                                                <td class="nama_obat">{{$r->nama_obat}}</td>
                                                <td class="dosis">{{$r->dosis}}</td>

                                                <td class="jam_pemberian">{{$r->jam_pemberian}}</td>
                                                <td class="instruksi_khusus">{{$r->instruksi_khusus}}</td>

                                                <td>
                                                    <button class="badge badge-danger returobatplg" id="returobatplg"> Hapus </button>

                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                    <form id="dynamic-form" class="formobatplg">
                                        <h5>Klik Tombol Tambah untuk menambahkan obat yang dibawa ke ruangan</h5>

                                        <div class="field_wrapperrr">
                                            <div class="row mt-2">


                                                <div class="col-md-2">
                                                    <a class="btn btn-success" href="javascript:void(0);" id="add_button" title="Add field">TAMBAH</a>
                                                </div>
                                            </div>

                                        </div>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-bold font-italic">Riwayat Alergi :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="ria" id="ria" value="{{$tf[0]->riwayat_alergi}}">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Riwayat Nyeri :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="rinye" id="rinye" value="{{$tf[0]->program_nyeri}}">
                                    </div>
                                </td>

                            </tr>
                        </tbody>
                    </table>
                    <table class="table" border="1">
                        <thead class="bg-secondary">
                            <th colspan="3"> Riwayat Hambatan</th>
                            <th colspan="4">Tingkat Kemampuan Fungsi</th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Penglihatan</td>
                                <td>Pendengaran</td>
                                <td>Komunikasi</td>
                                <td></td>
                                <td>M</td>
                                <td>PP</td>
                                <td>TM</td>


                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->penglihatan == 'Adekuat')
                                        <input class="form-check-input" type="checkbox" name="peng" checked id="peng" value="Adekuat">
                                        <label class="form-check-label">Adekuat</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="peng" id="peng" value="Adekuat">
                                        <label class="form-check-label">Adekuat</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->penglihatan == 'Kacamata')
                                        <input class="form-check-input" type="checkbox" name="peng" checked id="peng" value="Kacamata">
                                        <label class="form-check-label">Kacamata</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="peng" id="peng" value="Kacamata">
                                        <label class="form-check-label">Kacamata</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->penglihatan == 'Buta')
                                        <input class="form-check-input" type="checkbox" checked name="peng" id="peng" value="Buta">
                                        <label class="form-check-label">Buta</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="peng" id="peng" value="Buta">
                                        <label class="form-check-label">Buta</label>
                                        @endif

                                    </div>
                                </td>

                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->pendengaran == 'Earing Aid S/D')
                                        <input class="form-check-input" type="checkbox" name="pend" checked id="pend" value="Earing Aid S/D">
                                        <label class="form-check-label">Earing Aid S/D</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="pend" id="pend" value="Earing Aid S/D">
                                        <label class="form-check-label">Earing Aid S/D</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->pendengaran == 'Tuli Sebagian')
                                        <input class="form-check-input" type="checkbox" name="pend" checked id="pend" value="Tuli Sebagian">
                                        <label class="form-check-label">Tuli Sebagian</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="pend" id="pend" value="Tuli Sebagian">
                                        <label class="form-check-label">Tuli Sebagian</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->pendengaran == 'Tuli Total')
                                        <input class="form-check-input" type="checkbox" name="pend" id="pend" value="Tuli Total">
                                        <label class="form-check-label">Tuli Total</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="pend" id="pend" value="Tuli Total">
                                        <label class="form-check-label">Tuli Total</label>
                                        @endif

                                    </div>
                                </td>

                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->komunikasi == 'Bicara Normal')
                                        <input class="form-check-input" type="checkbox" name="kom" checked id="kom" value="Bicara Normal">
                                        <label class="form-check-label">Bicara Normal</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kom" id="kom" value="Bicara Normal">
                                        <label class="form-check-label">Bicara Normal</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->komunikasi == 'Non Verbal')
                                        <input class="form-check-input" type="checkbox" checked name="kom" id="kom" value="Non Verbal">
                                        <label class="form-check-label">Non Verbal</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kom" id="kom" value="Non Verbal">
                                        <label class="form-check-label">Non Verbal</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->komunikasi == 'Afasia')
                                        <input class="form-check-input" type="checkbox" name="kom" checked id="kom" value="Afasia">
                                        <label class="form-check-label">Afasia</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kom" id="kom" value="Afasia">
                                        <label class="form-check-label">Afasia</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->komunikasi == 'Tidak bisa baca Tulis')
                                        <input class="form-check-input" type="checkbox" name="kom" id="kom" checked value="Tidak bisa baca Tulis">
                                        <label class="form-check-label">Tidak bisa baca Tulis</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kom" id="kom" value="Tidak bisa baca Tulis">
                                        <label class="form-check-label">Tidak bisa baca Tulis</label>
                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->kf == 'Bed Activity')
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" checked value="Bed Activity">
                                        <label class="form-check-label">Bed Activity</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Bed Activity">
                                        <label class="form-check-label">Bed Activity</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->kf == 'Personal Hygiene')
                                        <input class="form-check-input" type="checkbox" name="kf" checked id="kf" value="Personal Hygiene">
                                        <label class="form-check-label">Personal Hygiene</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Personal Hygiene">
                                        <label class="form-check-label">Personal Hygiene</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->kf == 'Dressing')
                                        <input class="form-check-input" type="checkbox" checked name="kf" id="kf" value="Dressing">
                                        <label class="form-check-label">Dressing</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Dressing">
                                        <label class="form-check-label">Dressing</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->kf == 'Eating')
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Eating">
                                        <label class="form-check-label">Eating</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Eating">
                                        <label class="form-check-label">Eating</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->kf == 'Transfer')
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Transfer">
                                        <label class="form-check-label">Transfer</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Transfer">
                                        <label class="form-check-label">Transfer</label>
                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->m_bed_activity != NULL)
                                        <input class="form-check-input" type="checkbox" name="M_B" checked id="M_B" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="M_B" id="M_B" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->m_personal_hygiene != NULL)
                                        <input class="form-check-input" type="checkbox" name="M_P" checked id="M_P" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="M_P" id="M_P" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->m_dressing != NULL)
                                        <input class="form-check-input" type="checkbox" name="M_D" checked id="M_D" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="M_D" id="M_D" value="1">

                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->m_eating != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="M_E" id="M_E" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="M_E" id="M_E" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->m_transfer != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="M_T" id="M_T" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="M_T" id="M_T" value="1">
                                        @endif
                                    </div><br>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->pp_bed_activity != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="PPB" id="PPB" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="PPB" id="PPB" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->pp_personal_hygiene != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="PPP" id="PPP" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="PPP" id="PPP" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->pp_dressing != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="PPD" id="PPD" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="PPD" id="PPD" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->pp_eating != NULL)
                                        <input class="form-check-input" type="checkbox" name="PPE" checked id="PPE" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="PPE" id="PPE" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->pp_transfer != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="PPT" id="PPT" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="PPT" id="PPT" value="1">
                                        @endif
                                    </div><br>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->tm_bed_activity != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="TMB" id="TMB" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="TMB" id="TMB" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->tm_personal_hygiene != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="TMP" id="TMP" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="TMP" id="TMP" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->tm_dressing != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="TMD" id="TMD" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="TMD" id="TMD" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->tm_eating != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="TME" id="TME" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="TME" id="TME" value="1">
                                        @endif
                                    </div><br>
                                    <div class="form-check">
                                        @if($tf[0]->tm_transfer != NULL)
                                        <input class="form-check-input" checked type="checkbox" name="TMT" id="TMT" value="1">
                                        @else
                                        <input class="form-check-input" type="checkbox" name="TMT" id="TMT" value="1">
                                        @endif
                                    </div><br>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-bold font-italic">Barang - barang yang diserahkan :

                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->barang_diserahkan_1 != NULL)
                                        <input class="form-check-input" type="checkbox" name="brg" id="brg" checked value="Rekam Medis Lengkap">
                                        <label class="form-check-label">Rekam Medis Lengkap</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="brg" id="brg" value="Rekam Medis Lengkap">
                                        <label class="form-check-label">Rekam Medis Lengkap</label>

                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->barang_diserahkan_2 != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="brg1" id="brg1" value="Thorax Foto">
                                        <label class="form-check-label">Thorax Foto</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="brg1" id="brg1" value="Thorax Foto">
                                        <label class="form-check-label">Thorax Foto</label>

                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->barang_diserahkan_3 != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="brg2" id="brg2" value="USG">
                                        <label class="form-check-label">USG</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="brg2" id="brg2" value="USG">
                                        <label class="form-check-label">USG</label>

                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->barang_diserahkan_4 != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="brg3" id="brg3" value="CT Scan">
                                        <label class="form-check-label">CT Scan</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="brg3" id="brg3" value="CT Scan">
                                        <label class="form-check-label">CT Scan</label>

                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->barang_diserahkan_5 != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="brg4" id="brg4" value="Echo">
                                        <label class="form-check-label">Echo</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="brg4" id="brg4" value="Echo">
                                        <label class="form-check-label">Echo</label>

                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->barang_diserahkan_6 != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="brg5" id="brg5" value="EKG">
                                        <label class="form-check-label">EKG</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="brg5" id="brg5" value="EKG">
                                        <label class="form-check-label">EKG</label>

                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->barang_diserahkan_7 != NULL)
                                        <input class="form-check-input" type="checkbox" checked name="brg6" id="brg6" value="LAB">
                                        <label class="form-check-label">LAB</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="brg6" id="brg6" value="LAB">
                                        <label class="form-check-label">LAB</label>

                                        @endif

                                    </div>
                                </td>
                                <td>
                                    <div class="form-input">
                                        <input class="form-input" type="input" name="brgl" id="brgl" value="">
                                    </div>

                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Catatan Khusus :

                                </td>
                                <td colspan="8">
                                    <div class="form-group">
                                        <input class="form-control" type="input" name="ck" id="ck" value="{{$tf[0]->catatan_khusus}}">
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                    <div type="button" class="btn btn-secondary catatantficu ml-3 mb-3" style="margin-top: 20px;">
                        Kriteria Masuk ICU
                    </div>
                    <div class="tficu">

                    </div>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-bold font-italic">Kriteria Transfer :

                                </td>
                                <td>
                                    <div class="form-check">
                                        @if($tf[0]->kriteria_transfer == 'Derajat 0,')
                                        <input class="form-check-input" type="checkbox" checked name="kri" id="kri" value="Derajat 0,">
                                        <label class="form-check-label">Derajat 0,</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kri" id="kri" value="Derajat 0,">
                                        <label class="form-check-label">Derajat 0,</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->kriteria_transfer == 'Derajat 1')
                                        <input class="form-check-input" type="checkbox" name="kri" checked id="kri" value="Derajat 1">
                                        <label class="form-check-label">Derajat 1</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kri" id="kri" value="Derajat 1">
                                        <label class="form-check-label">Derajat 1</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->kriteria_transfer == 'Derajat 2')
                                        <input class="form-check-input" type="checkbox" checked name="kri" id="kri" value="Derajat 2">
                                        <label class="form-check-label">Derajat 2</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kri" id="kri" value="Derajat 2">
                                        <label class="form-check-label">Derajat 2</label>
                                        @endif

                                    </div>
                                    <div class="form-check">
                                        @if($tf[0]->kriteria_transfer == 'Derajat 3')
                                        <input class="form-check-input" type="checkbox" checked name="kri" id="kri" value="Derajat 3">
                                        <label class="form-check-label">Derajat 3</label>
                                        @else
                                        <input class="form-check-input" type="checkbox" name="kri" id="kri" value="Derajat 3">
                                        <label class="form-check-label">Derajat 3</label>
                                        @endif

                                    </div>

                                </td>

                                <td>
                                    <div class="form-check">
                                        <label class="form-check-label">pendamping : Portir</label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">pendamping : Portir dan Perawat</label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">pendamping : Portir dan Perawat</label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">pendamping : Portir, Perawat, dan Dokter</label>
                                    </div>

                                </td>
                            </tr>

                        </tbody>
                    </table>

                </div>



                <div class="col-3">
                    <div type="button" class="btn float-left btn-success updatectttransfer" style="margin-top: 20px;">
                        UPDATE
                    </div>
                    <div type="button" class="btn float-right btn-info ml-2 ttecttntf" style="margin-top: 20px;">
                        TTE PROSES
                    </div>
                    <div type="button" class="btn float-right btn-info ml-2 singkronisasittetf" style="margin-top: 20px;">
                        Sinkronisasi TTE
                    </div>
                    <!-- <div type="button" class="btn float-left btn-success cekkpemantauan ml-2" style="margin-top: 20px;">
                            check
                        </div>
                        <div type="button" class="btn float-left btn-primary cetakpemantauan ml-2 fas fa-print" style="margin-top: 20px;">
                            Print
                        </div> -->
                </div>


            </div>

        </div>
    </div>
    @else

    <div class="ml-2">
        <div id="form-container" class="formtransferpasien">
            {{-- form isi transfer --}}
            <div class="row mt-2">

                <div class="col-md-12">
                    <table class="table">
                        <tbody>

                            <tr>
                                <td class="text-bold font-italic">Keputusan Ke Ruang</td>

                                <td>
                                    <div class="row">

                                        <select class="form-control selectpoli" name="tinjutt" id="tinjutt">

                                            @foreach ($poli as $i => $p)
                                            <option value="{{ $p->nama_unit }}">{{ $p->nama_unit }}
                                            </option>
                                            @endforeach



                                        </select>


                                    </div>
                                </td>
                                <td class="text-bold font-italic">Tanggal dan Jam Transfer</td>
                                <td>
                                    <input class="form-control" type="datetime-local" value="" name="tgl_pindah" id="tgl_pindah">


                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Tanggal Penyerahan Transfer</td>
                                <td>
                                    <input class="form-control" type="datetime-local" value="" name="tgl_input_transfer" id="tgl_input_transfer">
                                    <input hidden type="text" class="form-control" placeholder="Tekanan darah pasien ..." aria-label="Recipient's username" id="norm" name="norm" aria-describedby="basic-addon2" value="{{$norm}}">
                                    <input hidden type="text" class="form-control" placeholder="Tekanan darah pasien ..." aria-label="Recipient's username" id="kj" name="kj" aria-describedby="basic-addon2" value="{{$kj}}">


                                </td>
                                <!-- <td class="text-bold font-italic">Tanggal Selesai Transfer</td>
                                <td>
                                    <input class="form-control" type="datetime-local" value="" name="tgl_selesai_transfer" id="tgl_selesai_transfer">


                                </td> -->
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Dokter yang merawat</td>

                                <td>
                                    <label>PILIH DOKTER</label><select class="form-control selectjp" id="doktergp" name="doktergp">@foreach ($dpjp as $i => $p) <option value="{{ $p->nama_paramedis }}">{{ $p->nama_paramedis }}</option> @endforeach</select>
                                    <!-- <input class="form-control" type="text" value="" name="doktergp" id="doktergp"> -->

                                </td>
                                <td>
                                    <label for="">Alasan di Rawat</label>
                                    <input class="form-control" type="text" value="" name="alasan_rawat" id="alasan_rawat">

                                </td>
                                <td>
                                    <label for="">Alasan Pindah</label>

                                    <input class="form-control" type="text" value="" name="alasan_pindah" id="alasan_pindah">


                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">S (Situation)</td>

                                <td>
                                    <input class="form-control" type="text" value="" name="situation" id="situation">

                                </td>
                                <td class="text-bold font-italic">B (Backgorund)</td>

                                <td>

                                    <input class="form-control" type="text" value="" name="background" id="background">


                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <label for="">Kondisi Pasien saat Pindah : Kesadaran :</label>
                                </td>
                            </tr>

                            <tr>


                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" value="Compos Mentis">
                                        <label class="form-check-label" for="inlineRadio1">Compos Mentis</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" value="Apatis">
                                        <label class="form-check-label" for="inlineRadio1">Apatis</label>
                                    </div>
                                </td>

                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" value="Delirium">
                                        <label class="form-check-label" for="inlineRadio1">Delirium</label>
                                    </div>

                                </td>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="kesadaran" id="kesadaran" value="Sopor">
                                        <label class="form-check-label" for="inlineRadio1">Sopor</label>
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td>
                                    <label for="">GCS</label>
                                    <input class="form-control" type="text" value="" name="gcs" id="gcs">

                                </td>
                                <td>
                                    <label for="">E</label>
                                    <input class="form-control" type="text" value="" name="E" id="E">

                                </td>
                                <td>
                                    <label for="">M</label>
                                    <input class="form-control" type="text" value="" name="M" id="M">

                                </td>
                                <td>
                                    <label for="">V</label>
                                    <input class="form-control" type="text" value="" name="V" id="V">

                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-bold font-italic">Tekanan Darah</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Tekanan darah pasien ..." aria-label="Recipient's username" id="tekanandarah" name="tekanandarah" aria-describedby="basic-addon2" value="">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">mmHg</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-bold font-italic">Frekuensi Nadi</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Frekuensi nadi pasien ..." id="frekuensinadi" name="frekuensinadi" aria-label="Recipient's username" aria-describedby="basic-addon2" value="">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">x/menit</span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Frekuensi Nafas</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Frekuensi Nafas Pasien ..." name="frekuensinafas" id="frekuensinafas" aria-label="Recipient's username" aria-describedby="basic-addon2" value="">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">x/menit</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-bold font-italic">Suhu</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Suhu tubuh pasien ..." aria-label="Suhu tubuh pasien" name="suhutubuh" id="suhutubuh" aria-describedby="basic-addon2" value="">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">°C</span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Penggunaan Oksigen</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Penggunaan oksigen ..." name="oksigen" id="oksigen" aria-label="Recipient's username" aria-describedby="basic-addon2" value="">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">L/menit</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-bold font-italic">Cairan Parental</td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Cairan Parental ..." aria-label="Cairan Parental" name="parental" id="parental" aria-describedby="basic-addon2" value="">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">ml/24 jam</span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Transfusi </td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="transfusi pasien ..." aria-label="Transfusi" name="transfusi" id="transfusi" aria-describedby="basic-addon2" value="">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="basic-addon2">ml</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <label for="">
                                        Penggunaan Cateter
                                    </label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="cateter" id="cateter" value="Ada">
                                        <label class="form-check-label">Ada</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="cateter" id="cateter" value="Tidak">
                                        <label class="form-check-label">Tidak</label>
                                    </div>
                                </td>
                                <td>
                                    <label for="">
                                        Tanggal dan Jam Pemakaian
                                    </label>
                                    <input class="form-control" type="datetime-local" value="" name="tgl_cateter" id="tgl_cateter">

                                </td>
                            </tr>

                        </tbody>
                    </table>
                    <table class="table">
                        <tbody>

                            <tr>
                                <td class="text-bold font-italic">Hasil Pemeriksaan selama Dirawat (Pemeriksaan Fisik dan penunjang yang mendukung diagnosis)

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="hasil_pemeriksaan" id="hasil_pemeriksaan" value="">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Prosedur / Tindakan yang sudah dilakukan :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="prosedur" id="prosedur" value="">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Diagnosa medis :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="diagd" id="diagd" value="">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Diagnosa Keperawatan :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="diagp" id="diagp" value="">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Prosedur / Tindakan yang belum dilakukan / saran untuk mengatasi masalah pasien :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="prosedur_tindakan" id="prosedur_tindakan" value="">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Diet :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="diet" id="diet" value="">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Mobilisasi :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="Mobilisasi" id="Mobilisasi" value="">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Edukasi :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="Edukasi" id="Edukasi" value="">
                                    </div>
                                </td>

                            </tr>
                        </tbody>
                    </table>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-bold font-italic">Pengobatan yang di lanjutkan di rumah : </td>

                            </tr>
                            <tr>
                                <td>
                                    <form id="dynamic-form" class="formobatplg">
                                        <h5>Klik Tombol Tambah untuk menambahkan obat yang dibawa ke ruangan</h5>

                                        <div class="field_wrapperrr">
                                            <div class="row mt-2">


                                                <div class="col-md-2">
                                                    <a class="btn btn-success" href="javascript:void(0);" id="add_button" title="Add field">TAMBAH</a>
                                                </div>
                                            </div>

                                        </div>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-bold font-italic">Riwayat Alergi :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="ria" id="ria" value="">
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Riwayat Nyeri :

                                </td>
                                <td colspan="3">
                                    <div class="form-group">
                                        <input class="form-control" placeholder="" type="input" name="rinye" id="rinye" value="">
                                    </div>
                                </td>

                            </tr>
                        </tbody>
                    </table>
                    <table class="table" border="1">
                        <thead class="bg-secondary">
                            <th colspan="3"> Riwayat Hambatan</th>
                            <th colspan="4">Tingkat Kemampuan Fungsi</th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Penglihatan</td>
                                <td>Pendengaran</td>
                                <td>Komunikasi</td>
                                <td></td>
                                <td>M</td>
                                <td>PP</td>
                                <td>TM</td>


                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="peng" id="peng" value="Adekuat">
                                        <label class="form-check-label">Adekuat</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="peng" id="peng" value="Kacamata">
                                        <label class="form-check-label">Kacamata</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="peng" id="peng" value="Buta">
                                        <label class="form-check-label">Buta</label>
                                    </div>
                                </td>

                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="pend" id="pend" value="Earing Aid S/D">
                                        <label class="form-check-label">Earing Aid S/D</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="pend" id="pend" value="Tuli Sebagian">
                                        <label class="form-check-label">Tuli Sebagian</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="pend" id="pend" value="Tuli Total">
                                        <label class="form-check-label">Tuli Total</label>
                                    </div>
                                </td>

                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kom" id="kom" value="Bicara Normal">
                                        <label class="form-check-label">Bicara Normal</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kom" id="kom" value="Non Verbal">
                                        <label class="form-check-label">Non Verbal</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kom" id="kom" value="Afasia">
                                        <label class="form-check-label">Afasia</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kom" id="kom" value="Tidak bisa baca Tulis">
                                        <label class="form-check-label">Tidak bisa baca Tulis</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Bed Activity">
                                        <label class="form-check-label">Bed Activity</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Personal Hygiene">
                                        <label class="form-check-label">Personal Hygiene</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Dressing">
                                        <label class="form-check-label">Dressing</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Eating">
                                        <label class="form-check-label">Eating</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kf" id="kf" value="Transfer">
                                        <label class="form-check-label">Transfer</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="M_B" id="M_B" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="M_P" id="M_P" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="M_D" id="M_D" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="M_E" id="M_E" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="M_T" id="M_T" value="1">
                                    </div><br>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="PPB" id="PPB" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="PPP" id="PPP" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="PPD" id="PPD" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="PPE" id="PPE" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="PPT" id="PPT" value="1">
                                    </div><br>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="TMB" id="TMB" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="TMP" id="TMP" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="TMD" id="TMD" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="TME" id="TME" value="1">
                                    </div><br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="TMT" id="TMT" value="1">
                                    </div><br>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                    <table class="table">
                        <tbody>

                            <tr>
                                <td class="text-bold font-italic">Barang - barang yang diserahkan :

                                </td>
                                <td>
                                    <div class="form-check">

                                        <input class="form-check-input" type="checkbox" name="brg" id="brg" value="Rekam Medis Lengkap">
                                        <label class="form-check-label">Rekam Medis Lengkap</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="brg1" id="brg1" value="Thorax Foto">
                                        <label class="form-check-label">Thorax Foto</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="brg2" id="brg2" value="USG">
                                        <label class="form-check-label">USG</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="brg3" id="brg3" value="CT Scan">
                                        <label class="form-check-label">CT Scan</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="brg4" id="brg4" value="Echo">
                                        <label class="form-check-label">Echo</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="brg5" id="brg5" value="EKG">
                                        <label class="form-check-label">EKG</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="brg6" id="brg6" value="LAB">
                                        <label class="form-check-label">LAB</label>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-input">
                                        <input class="form-input" type="input" name="brgl" id="brgl" value="">
                                    </div>

                                </td>
                            </tr>
                            <tr>
                                <td class="text-bold font-italic">Catatan Khusus :

                                </td>
                                <td colspan="8">
                                    <div class="form-group">
                                        <input class="form-control" type="input" name="ck" id="ck" value="">
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                    <div type="button" class="btn btn-secondary catatantficu ml-3 mb-3" style="margin-top: 20px;">
                        Kriteria Masuk ICU
                    </div>
                    <div class="tficu">

                    </div>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td class="text-bold font-italic">Kriteria Transfer :

                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kri" id="kri" value="Derajat 0,">
                                        <label class="form-check-label">Derajat 0,</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kri" id="kri" value="Derajat 1">
                                        <label class="form-check-label">Derajat 1</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kri" id="kri" value="Derajat 2">
                                        <label class="form-check-label">Derajat 2</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="kri" id="kri" value="Derajat 3">
                                        <label class="form-check-label">Derajat 3</label>
                                    </div>

                                </td>

                                <td>
                                    <div class="form-check">
                                        <label class="form-check-label">pendamping : Portir</label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">pendamping : Portir dan Perawat</label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">pendamping : Portir dan Perawat</label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">pendamping : Portir, Perawat, dan Dokter</label>
                                    </div>

                                </td>
                            </tr>

                        </tbody>
                    </table>

                </div>



                <div class="col-3">
                    <div type="button" class="btn float-left btn-success simpanctttransfer" style="margin-top: 20px;">
                        SIMPAN
                    </div>
                    <!-- <div type="button" class="btn float-left btn-success cekkpemantauan ml-2" style="margin-top: 20px;">
                            check
                        </div>
                        <div type="button" class="btn float-left btn-primary cetakpemantauan ml-2 fas fa-print" style="margin-top: 20px;">
                            Print
                        </div> -->
                </div>


            </div>

        </div>
    </div>

    @endif
    <div class="hasilinput ml-2 mt-2 mr-2"></div>

</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">



<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    spinner = $('#loader2');
    spinner.hide();

    $(document).ready(function() {

        $('.selectjp').select2({
            width: '100%'
        });

    });
    $(document).ready(function() {

        $('.selectpoli').select2({
            width: '100%'
        });

    });

    $(function() {
        $("#tableobatrekon").DataTable({
            "responsive": false,
            "lengthChange": false,
            "pageLength": 10,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        });
    });
    $(document).ready(function() {
        var maxField = 100; //Input fields increment limitation
        var addButton = $('#add_button'); //Add button selector
        var wrapper = $('.field_wrapperrr'); //Input field wrapper
        var fieldHTML = '<div class="row mt-2">';
        fieldHTML = fieldHTML + '   <div class="col-2"><div class="form-group"><label for="name">Nama Obat:</label><input type="text" name="namaobat" id="namaobat" value="" class="obat form-control"></div></div>';
        fieldHTML = fieldHTML + ' <div class="col-2"><div class="form-group"><label for="name">Jumlah / Dosis :</label><input type="text" name="dosis" id="dosis" value="" class="dss form-control"></div></div>';
        fieldHTML = fieldHTML + '   <div class="col-2"><div class="form-group"><label for="name">Aturan Pakai :</label><input type="text" name="jampemberian" id="jampemberian" value="" class="jp form-control"></div></div>';
        fieldHTML = fieldHTML + '<div class="col-2"> <div class="form-group"><label for="name">Instruksi Khusus :</label><input type="text" name="intruksi" id="intruksi" value="" class="ik form-control"></div></div>';

        fieldHTML = fieldHTML + '<div class="col-md-2"><a href="javascript:void(0);" class="remove_button btn btn-danger">HAPUS</a></div>';
        fieldHTML = fieldHTML + '</div></div>';
        var x = 1; //Initial field counter is 1

        //Once add button is clicked
        $(addButton).click(function() {
            //Check maximum number of input fields
            if (x < maxField) {
                x++; //Increment field counter
                $(wrapper).append(fieldHTML); //Add field html
            }
        });

        //Once remove button is clicked
        $(wrapper).on('click', '.remove_button', function(e) {
            e.preventDefault();
            $(this).parent('').parent('').remove(); //Remove field html
            x--; //Decrement field counter
        });
    });

    $(".catatantficu").click(function() {
        spinner = $('#loader2');
        spinner.show();
        var kj = $('#kj').val()
        var norm = $('#norm').val()



        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",

                kj: $('#kj').val(),
                norm: $('#norm').val()

            },
            url: '<?= route('catatantficu') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.tficu').html(response);

            }
        });
    });

    $(".simpanctttransfer").click(function() {
        var obatplg = $('.formobatplg').serializeArray();
        var tgl_input_transfer = $('#tgl_input_transfer').val()
        var tgl_selesai_transfer = $('#tgl_selesai_transfer').val()
        var tinjutt = $('#tinjutt').val()
        var status_intensif = $('#status_intensif').val()

        var tgl_pindah = $('#tgl_pindah').val()

        var doktergp = $('#doktergp').val()
        var alasan_rawat = $('#alasan_rawat').val()
        var alasan_pindah = $('#alasan_pindah').val()
        var situation = $('#situation').val()
        var background = $('#background').val()
        var kesadaran = $('#kesadaran:checked').val()
        var gcs = $('#gcs').val()
        var E = $('#E').val()
        var M = $('#M').val()
        var V = $('#V').val()
        var tekanandarah = $('#tekanandarah').val()
        var frekuensinadi = $('#frekuensinadi').val()
        var frekuensinafas = $('#frekuensinafas').val()
        var suhutubuh = $('#suhutubuh').val()
        var oksigen = $('#oksigen').val()
        var parental = $('#parental').val()
        var transfusi = $('#transfusi').val()
        var cateter = $('#cateter:checked').val()
        var tgl_cateter = $('#tgl_cateter').val()
        var hasil_pemeriksaan = $('#hasil_pemeriksaan').val()
        var prosedur = $('#prosedur').val()
        var diagd = $('#diagd').val()
        var diagp = $('#diagp').val()
        var prosedur_tindakan = $('#prosedur_tindakan').val()
        var diet = $('#diet').val()
        var Mobilisasi = $('#Mobilisasi').val()
        var Edukasi = $('#Edukasi').val()
        var ria = $('#ria').val()
        var rinye = $('#rinye').val()
        var peng = $('#peng:checked').val()
        var pend = $('#pend:checked').val()
        var kom = $('#kom:checked').val()
        var kf = $('#kf:checked').val()
        var M_B = $('#M_B:checked').val()
        var M_P = $('#M_P:checked').val()
        var M_D = $('#M_D:checked').val()
        var M_E = $('#M_E:checked').val()
        var M_T = $('#M_T:checked').val()

        var PPB = $('#PPB:checked').val()
        var PPP = $('#PPP:checked').val()
        var PPD = $('#PPD:checked').val()
        var PPE = $('#PPE:checked').val()
        var PPT = $('#PPT:checked').val()

        var TMB = $('#TMB:checked').val()
        var TMP = $('#TMP:checked').val()
        var TMD = $('#TMD:checked').val()
        var TME = $('#TME:checked').val()

        var TMT = $('#TMT:checked').val()
        var brg = $('#brg:checked').val()

        var brg1 = $('#brg1:checked').val()
        var brg2 = $('#brg2:checked').val()
        var brg3 = $('#brg3:checked').val()
        var brg4 = $('#brg4:checked').val()
        var brg5 = $('#brg5:checked').val()
        var brg6 = $('#brg6:checked').val()
        var brgl = $('#brgl:checked').val()
        var ck = $('#ck').val()
        var kri = $('#kri:checked').val()
        var kricu = $('#kricu:checked').val()
        var kkicu = $('#kkicu:checked').val()
        var krpicu = $('#krpicu:checked').val()
        var kkpicu = $('#kkpicu:checked').val()
        var krnicu = $('#krnicu:checked').val()
        var kknicu = $('#kknicu:checked').val()

        var kj = $('#kj').val()
        var norm = $('#norm').val()

        Swal.fire({
            title: "Yakin Simpan Catatan Transfer?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya',
            cancelButtonColor: '#d33',
            cancelButtonText: "Batal"

        }).then(result => {
            //jika klik ya maka arahkan ke proses.php
            if (result.isConfirmed) {
                $.ajax({
                    async: true,
                    type: 'post',
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        obatplg: JSON.stringify(obatplg),
                        tgl_input_transfer: $('#tgl_input_transfer').val(),
                        tgl_pindah: $('#tgl_pindah').val(),
                        tinjutt: $('#tinjutt').val(),
                        status_intensif: $('#status_intensif').val(),


                        tgl_selesai_transfer: $('#tgl_selesai_transfer').val(),
                        doktergp: $('#doktergp').val(),
                        alasan_rawat: $('#alasan_rawat').val(),
                        alasan_pindah: $('#alasan_pindah').val(),
                        situation: $('#situation').val(),
                        background: $('#background').val(),
                        kesadaran: $('#kesadaran:checked').val(),
                        gcs: $('#gcs').val(),
                        E: $('#E').val(),
                        M: $('#M').val(),
                        V: $('#V').val(),
                        tekanandarah: $('#tekanandarah').val(),
                        frekuensinadi: $('#frekuensinadi').val(),
                        frekuensinafas: $('#frekuensinafas').val(),
                        suhutubuh: $('#suhutubuh').val(),
                        oksigen: $('#oksigen').val(),
                        parental: $('#parental').val(),
                        transfusi: $('#transfusi').val(),
                        cateter: $('#cateter:checked').val(),
                        tgl_cateter: $('#tgl_cateter').val(),
                        hasil_pemeriksaan: $('#hasil_pemeriksaan').val(),
                        prosedur: $('#prosedur').val(),
                        diagd: $('#diagd').val(),
                        diagp: $('#diagp').val(),
                        prosedur_tindakan: $('#prosedur_tindakan').val(),
                        diet: $('#diet').val(),
                        Mobilisasi: $('#Mobilisasi').val(),
                        Edukasi: $('#Edukasi').val(),
                        ria: $('#ria').val(),
                        rinye: $('#rinye').val(),
                        peng: $('#peng:checked').val(),
                        pend: $('#pend:checked').val(),
                        kom: $('#kom:checked').val(),
                        kf: $('#kf:checked').val(),
                        M_B: $('#M_B:checked').val(),
                        M_P: $('#M_P:checked').val(),
                        M_D: $('#M_D:checked').val(),
                        M_E: $('#M_E:checked').val(),
                        M_T: $('#M_T:checked').val(),

                        PPB: $('#PPB:checked').val(),
                        PPP: $('#PPP:checked').val(),
                        PPD: $('#PPD:checked').val(),
                        PPE: $('#PPE:checked').val(),
                        PPT: $('#PPT:checked').val(),

                        TMB: $('#TMB:checked').val(),
                        TMP: $('#TMP:checked').val(),
                        TMD: $('#TMD:checked').val(),
                        TME: $('#TME:checked').val(),
                        TMT: $('#TMT:checked').val(),
                        brg: $('#brg:checked').val(),

                        brg1: $('#brg1:checked').val(),
                        brg2: $('#brg2:checked').val(),
                        brg3: $('#brg3:checked').val(),
                        brg4: $('#brg4:checked').val(),
                        brg5: $('#brg5:checked').val(),
                        brg6: $('#brg6:checked').val(),
                        brgl: $('#brgl:checked').val(),
                        ck: $('#ck').val(),
                        kri: $('#kri:checked').val(),
                        kricu: $('#kricu:checked').val(),
                        kkicu: $('#kkicu:checked').val(),
                        krpicu: $('#krpicu:checked').val(),
                        kkpicu: $('#kkpicu:checked').val(),
                        krnicu: $('#krnicu:checked').val(),
                        kknicu: $('#kknicu:checked').val(),

                        kj: $('#kj').val(),
                        norm: $('#norm').val()

                    },
                    url: '<?= route('simpanctttransfer') ?>',

                    error: function(data) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Sepertinya ada masalah ...',
                            footer: ''
                        })
                    },
                    success: function(data) {
                        console.log(data)
                        if (data.kode == 500) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: data.message,
                                footer: ''
                            })
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'OK',
                                text: 'data berhasil disimpan',
                                footer: ''
                            })
                            // cttntf()
                        }

                    }
                });

            }
        })
        return false;
    });


    $(".updatectttransfer").click(function() {
        var obatplg = $('.formobatplg').serializeArray();
        var tgl_input_transfer = $('#tgl_input_transfer').val()
        var tgl_selesai_transfer = $('#tgl_selesai_transfer').val()
        var tinjutt = $('#tinjutt').val()
        var status_intensif = $('#status_intensif').val()


        var tgl_pindah = $('#tgl_pindah').val()
        var doktergp = $('#doktergp').val()
        var alasan_rawat = $('#alasan_rawat').val()
        var alasan_pindah = $('#alasan_pindah').val()
        var situation = $('#situation').val()
        var background = $('#background').val()
        var kesadaran = $('#kesadaran:checked').val()
        var gcs = $('#gcs').val()
        var E = $('#E').val()
        var M = $('#M').val()
        var V = $('#V').val()
        var tekanandarah = $('#tekanandarah').val()
        var frekuensinadi = $('#frekuensinadi').val()
        var frekuensinafas = $('#frekuensinafas').val()
        var suhutubuh = $('#suhutubuh').val()
        var oksigen = $('#oksigen').val()
        var parental = $('#parental').val()
        var transfusi = $('#transfusi').val()
        var cateter = $('#cateter:checked').val()
        var tgl_cateter = $('#tgl_cateter').val()
        var hasil_pemeriksaan = $('#hasil_pemeriksaan').val()
        var prosedur = $('#prosedur').val()
        var diagd = $('#diagd').val()
        var diagp = $('#diagp').val()
        var prosedur_tindakan = $('#prosedur_tindakan').val()
        var diet = $('#diet').val()
        var Mobilisasi = $('#Mobilisasi').val()
        var Edukasi = $('#Edukasi').val()
        var ria = $('#ria').val()
        var rinye = $('#rinye').val()
        var peng = $('#peng:checked').val()
        var pend = $('#pend:checked').val()
        var kom = $('#kom:checked').val()
        var kf = $('#kf:checked').val()
        var M_B = $('#M_B:checked').val()
        var M_P = $('#M_P:checked').val()
        var M_D = $('#M_D:checked').val()
        var M_E = $('#M_E:checked').val()
        var M_T = $('#M_T:checked').val()

        var PPB = $('#PPB:checked').val()
        var PPP = $('#PPP:checked').val()
        var PPD = $('#PPD:checked').val()
        var PPE = $('#PPE:checked').val()
        var PPT = $('#PPT:checked').val()

        var TMB = $('#TMB:checked').val()
        var TMP = $('#TMP:checked').val()
        var TMD = $('#TMD:checked').val()
        var TME = $('#TME:checked').val()

        var TMT = $('#TMT:checked').val()
        var brg = $('#brg:checked').val()

        var brg1 = $('#brg1:checked').val()
        var brg2 = $('#brg2:checked').val()
        var brg3 = $('#brg3:checked').val()
        var brg4 = $('#brg4:checked').val()
        var brg5 = $('#brg5:checked').val()
        var brg6 = $('#brg6:checked').val()
        var brgl = $('#brgl:checked').val()
        var ck = $('#ck').val()
        var kri = $('#kri:checked').val()
        var kricu = $('#kricu:checked').val()
        var kkicu = $('#kkicu:checked').val()
        var krpicu = $('#krpicu:checked').val()
        var kkpicu = $('#kkpicu:checked').val()
        var krnicu = $('#krnicu:checked').val()
        var kknicu = $('#kknicu:checked').val()

        var kj = $('#kj').val()
        var norm = $('#norm').val()

        Swal.fire({
            title: "Yakin Simpan Catatan Transfer?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya',
            cancelButtonColor: '#d33',
            cancelButtonText: "Batal"

        }).then(result => {
            //jika klik ya maka arahkan ke proses.php
            if (result.isConfirmed) {
                $.ajax({
                    async: true,
                    type: 'post',
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        obatplg: JSON.stringify(obatplg),
                        tgl_input_transfer: $('#tgl_input_transfer').val(),
                        tgl_pindah: $('#tgl_pindah').val(),
                        tinjutt: $('#tinjutt').val(),
                        status_intensif: $('#status_intensif').val(),


                        tgl_selesai_transfer: $('#tgl_selesai_transfer').val(),
                        doktergp: $('#doktergp').val(),
                        alasan_rawat: $('#alasan_rawat').val(),
                        alasan_pindah: $('#alasan_pindah').val(),
                        situation: $('#situation').val(),
                        background: $('#background').val(),
                        kesadaran: $('#kesadaran:checked').val(),
                        gcs: $('#gcs').val(),
                        E: $('#E').val(),
                        M: $('#M').val(),
                        V: $('#V').val(),
                        tekanandarah: $('#tekanandarah').val(),
                        frekuensinadi: $('#frekuensinadi').val(),
                        frekuensinafas: $('#frekuensinafas').val(),
                        suhutubuh: $('#suhutubuh').val(),
                        oksigen: $('#oksigen').val(),
                        parental: $('#parental').val(),
                        transfusi: $('#transfusi').val(),
                        cateter: $('#cateter:checked').val(),
                        tgl_cateter: $('#tgl_cateter').val(),
                        hasil_pemeriksaan: $('#hasil_pemeriksaan').val(),
                        prosedur: $('#prosedur').val(),
                        diagd: $('#diagd').val(),
                        diagp: $('#diagp').val(),
                        prosedur_tindakan: $('#prosedur_tindakan').val(),
                        diet: $('#diet').val(),
                        Mobilisasi: $('#Mobilisasi').val(),
                        Edukasi: $('#Edukasi').val(),
                        ria: $('#ria').val(),
                        rinye: $('#rinye').val(),
                        peng: $('#peng:checked').val(),
                        pend: $('#pend:checked').val(),
                        kom: $('#kom:checked').val(),
                        kf: $('#kf:checked').val(),
                        M_B: $('#M_B:checked').val(),
                        M_P: $('#M_P:checked').val(),
                        M_D: $('#M_D:checked').val(),
                        M_E: $('#M_E:checked').val(),
                        M_T: $('#M_T:checked').val(),

                        PPB: $('#PPB:checked').val(),
                        PPP: $('#PPP:checked').val(),
                        PPD: $('#PPD:checked').val(),
                        PPE: $('#PPE:checked').val(),
                        PPT: $('#PPT:checked').val(),

                        TMB: $('#TMB:checked').val(),
                        TMP: $('#TMP:checked').val(),
                        TMD: $('#TMD:checked').val(),
                        TME: $('#TME:checked').val(),
                        TMT: $('#TMT:checked').val(),
                        brg: $('#brg:checked').val(),

                        brg1: $('#brg1:checked').val(),
                        brg2: $('#brg2:checked').val(),
                        brg3: $('#brg3:checked').val(),
                        brg4: $('#brg4:checked').val(),
                        brg5: $('#brg5:checked').val(),
                        brg6: $('#brg6:checked').val(),
                        brgl: $('#brgl:checked').val(),
                        ck: $('#ck').val(),
                        kri: $('#kri:checked').val(),
                        kricu: $('#kricu:checked').val(),
                        kkicu: $('#kkicu:checked').val(),
                        krpicu: $('#krpicu:checked').val(),
                        kkpicu: $('#kkpicu:checked').val(),
                        krnicu: $('#krnicu:checked').val(),
                        kknicu: $('#kknicu:checked').val(),

                        kj: $('#kj').val(),
                        norm: $('#norm').val()

                    },
                    url: '<?= route('updatectttransfer') ?>',

                    error: function(data) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Sepertinya ada masalah ...',
                            footer: ''
                        })
                    },
                    success: function(data) {
                        console.log(data)
                        if (data.kode == 500) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: data.message,
                                footer: ''
                            })
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'OK',
                                text: 'data berhasil disimpan',
                                footer: ''
                            })
                            // cttntf()
                        }

                    }
                });

            }
        })
        return false;
    });
    $(".ttecttntf").click(function() {

        var norm = $('#norm').val()
        var kj = $('#kj').val()


        // var sumberdata = $("#sumberdata:checked").val();
        Swal.fire({
            title: "Yakin TTE ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya',
            cancelButtonColor: '#d33',
            cancelButtonText: "Batal"

        }).then(result => {
            //jika klik ya maka arahkan ke proses.php
            if (result.isConfirmed) {
                $.ajax({
                    async: true,
                    type: 'post',
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        norm: $('#norm').val(),
                        kj: $('#kj').val(),


                    },
                    url: '<?= route('ttecttntf') ?>',

                    error: function(data) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Sepertinya ada masalah ...',
                            footer: ''
                        })
                    },
                    success: function(data) {
                        console.log(data)
                        if (data.kode == 500) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: data.message,
                                footer: ''
                            })
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'OK',
                                text: 'data berhasil disimpan',
                                footer: ''
                            })
                            // cpptperawat()
                        }
                    }
                });
            }
        })
        return false;
    });
    $(".singkronisasittetf").click(function() {

        var norm = $('#norm').val()
        var kj = $('#kj').val()


        // var sumberdata = $("#sumberdata:checked").val();
        Swal.fire({
            title: "Yakin Singkronisasi?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya',
            cancelButtonColor: '#d33',
            cancelButtonText: "Batal"

        }).then(result => {
            //jika klik ya maka arahkan ke proses.php
            if (result.isConfirmed) {
                $.ajax({
                    async: true,
                    type: 'post',
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        norm: $('#norm').val(),
                        kj: $('#kj').val(),


                    },
                    url: '<?= route('singkronisasittetf') ?>',

                    error: function(data) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Sepertinya ada masalah ...',
                            footer: ''
                        })
                    },
                    success: function(data) {
                        console.log(data)
                        if (data.kode == 500) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: data.message,
                                footer: ''
                            })
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'OK',
                                text: 'data berhasil disimpan',
                                footer: ''
                            })
                            // cpptperawat()
                        }
                    }
                });
            }
        })
        return false;
    });



    $(".returobatplg").click(function() {
        var $row = $(this).closest("tr");
        var id = $row.find(".id").text();
        var nama_obat = $row.find(".nama_obat").text();
        var dosis = $row.find(".dosis").text();
        var jam_pemberian = $row.find(".jam_pemberian").text();
        var instruksi_khusus = $row.find(".instruksi_khusus").text();
        var kj = $('#kj').val()
        var norm = $('#norm').val()




        // var sumberdata = $("#sumberdata:checked").val();
        Swal.fire({
            title: "Yakin Retur Tindakan?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya',
            cancelButtonColor: '#d33',
            cancelButtonText: "Batal"

        }).then(result => {
            //jika klik ya maka arahkan ke proses.php
            if (result.isConfirmed) {
                $.ajax({
                    async: true,
                    type: 'post',
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        norm: $('#norm').val(),
                        kj: $('#kj').val(),
                        id,
                        nama_obat,
                        dosis,
                        jam_pemberian,
                        instruksi_khusus,




                    },
                    url: '<?= route('returobatplg') ?>',

                    error: function(data) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Sepertinya ada masalah ...',
                            footer: ''
                        })
                    },
                    success: function(data) {
                        console.log(data)
                        if (data.kode == 500) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: data.message,
                                footer: ''
                            })
                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'OK',
                                text: 'data berhasil diretur',
                                footer: ''
                            })
                            cttntf()



                        }
                    }
                });
            }
        })
        return false;
    });

    function cttntf() {
        spinner = $('#loader2');
        spinner.show();
        var kj = $('#kj').val()
        var norm = $('#norm').val()

        counter = $('#counter').val()
        $.ajax({
            data: {
                _token: "{{ csrf_token() }}",
                norm: $('#norm').val(),
                kj: $('#kj').val(),

            },
            type: "post",
            url: " {{ route('transferpasien') }}",
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formcatatantf').html(response);


            }
        });
    }
</script>