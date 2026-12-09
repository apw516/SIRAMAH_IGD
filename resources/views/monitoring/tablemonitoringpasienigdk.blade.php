<table id="datapasienigd" class="table  table-sm text-sm table-bordered table-hover">
    <thead class="bg-light">
        <th style="text-align: center;">Tanggal Masuk</th>
        <th style="text-align: center;">NoRM</th>
        <th style="text-align: center;">Nama Pasien</th>

        <th style="text-align: center;">JK</th>
        <th style="text-align: center;">Diagnosa</th>
        <th style="text-align: center;">Assesment Perawat</th>
        <th hidden style="text-align: center;">kodekunjungan</th>



        <th style="text-align: center;">Assesment Dokter</th>


    </thead>
    <tbody>
        @foreach ($pasienigd as $key => $a)
        <tr>
            <td style="text-align: center;" class="tglmasuk">{{ $a->tgl_masuk }}</td>

            <td style="text-align: center;" class="norm">{{ $a->no_rm }}</td>
            <td style="text-align: center;" class="namapx">{{ $a->nama_px }}</td>
            <td style="text-align: center;" class="jk">{{ $a->jenis_kelamin }}</td>
            <td hidden style="text-align: center;" class="kj">{{ $a->kode_kunjungan }}</td>


            <td class="diag2" style="text-align: center;">
                {{ $a->DIAGX }}
            </td>



             <td class="status1" style="text-align: center;">
                            @if ($unit == '1002')

                            @if ($a->nama_perawat == null && $a->nama_perawat1 == null && $a->status == null)
                            <button class="badge badge-danger ermpreview"> belum diisi </button>
                            @elseif ($a->link_tte != NULL )
                            <button class="badge badge-success ermpreview"> Sudah validasi </button> | {{ $a->nama_perawat }} {{ $a->nama_perawat1 }}
                            @else
                            <button class="badge badge-warning ermpreview"> belum validasi </button> | {{ $a->nama_perawat }} {{ $a->nama_perawat1 }}

                            @endif
                            @elseif ($unit == '1023')

                            @if ($a->nama_perawat == null && $a->nama_perawat1 == null)
                            <button class="badge badge-danger ermpreview"> belum diisi </button>
                            @elseif ($a->tte_bidan != NULL )
                            <button class="badge badge-success ermpreview"> Sudah validasi </button> | {{ $a->nama_perawat }} {{ $a->nama_perawat1 }}
                            @elseif ($a->tte_bidan_bayi != NULL )
                            <button class="badge badge-success ermpreview"> Sudah validasi </button> | {{ $a->nama_perawat }} {{ $a->nama_perawat1 }}

                            @else
                            <button class="badge badge-warning ermpreview"> belum validasi </button> | {{ $a->nama_perawat }} {{ $a->nama_perawat1 }}

                            @endif

                            <!-- data igd kebidanan 1023 -->
                            @else
                            @if ($a->nama_perawat == null && $a->nama_perawat1 == null)
                            <button class="badge badge-danger ermpreview"> belum diisi </button>
                            @elseif ($a->status == 2 || $a->status_bayi == 2 )
                            <button class="badge badge-success ermpreview"> Sudah validasi </button> | {{ $a->nama_perawat }} {{ $a->nama_perawat1 }}
                            @else
                            <button class="badge badge-warning ermpreview"> belum validasi </button> | {{ $a->nama_perawat }} {{ $a->nama_perawat1 }}

                            @endif
                            <!-- @if ($a->nama_perawat == null || $a->nama_perawat1 == null )
                            <button class="badge badge-danger ermpreview"> belum diisi </button>
                            @elseif ($a->status == 2 || $a->status_bayi == 2 )
                            <button class="badge badge-success ermpreview"> Sudah validasi </button> | {{ $a->nama_perawat }}

                            @elseif ($a->status == 1 || $a->status_bayi == 1 )
                            <button class="badge badge-warning ermpreview"> belum validasi </button> | {{ $a->nama_perawat }} {{ $a->nama_perawat1 }}

                            @endif -->

                            @endif
                            @if ($unit == '1002')
                            @if ($a->link_tte == null )
                            <button class="badge badge-danger "> belum TTE </button>

                            @else
                            <button class="badge badge-info "> TTE </button>

                            @endif
                            @elseif ($unit == '1023')
                            @if ($a->tte_bidan == null )
                            <!-- <button class="badge badge-danger "> belum TTE </button> -->

                            @elseif($a->tte_bidan != null )
                            <button class="badge badge-info "> TTE </button>

                            @endif
                            @if ($a->tte_bidan_bayi == null)
                            <!-- <button class="badge badge-danger "> belum TTE </button> -->

                            @else($a->tte_bidan_bayi != null )
                            <button class="badge badge-info "> TTE </button>

                            @endif
                            @else

                            @endif
                        </td>
                        <td class="status2" style="text-align: center;">

                            @if ($a->tgl_asses == null)
                            <button class="badge badge-danger ermpreview"> belum lengkap </button> {{ $a->nama_paramedis }}
                            @elseif($a->tgl_selesai_asses == NULL)
                            <button class="badge badge-warning ermpreview"> Belum Validasi </button> | {{ $a->nama_paramedis }}


                            @elseif($a->tgl_selesai_asses != NULL)
                            <button class="badge badge-success ermpreview"> Sudah Diisi </button> | {{ $a->nama_paramedis }}
                            @endif
                            <!-- @if ($a->nama_paramedis == null)
                            <button class="badge badge-danger "> belum diisi </button>
                            @elseif ($a->status_dokter == 2)
                            <button class="badge badge-success"> Sudah validasi </button> | {{ $a->nama_perawat }}

                            @else
                            <button class="badge badge-warning "> Belum Validasi </button> | {{ $a->nama_paramedis }}
                            @endif -->
                            @if ($unit == '1002')
                            @if ($a->tte_dokter == null )
                            <button class="badge badge-danger ermpreview"> belum TTE </button>

                            @else
                            <button class="badge badge-info ermpreview "> TTE </button>
                            @endif
                            @elseif ($unit == '1023')
                            @if ($a->tte_dokter == null )
                            <button class="badge badge-danger ermpreview"> belum TTE </button>

                            @else
                            <button class="badge badge-info ermpreview"> TTE </button>
                            @endif
                            @else

                            @endif
                        </td>


        </tr>
        @endforeach


    </tbody>
</table>



<script>
    $(function() {
        $("#datapasienigd").DataTable({
            "responsive": false,
            "lengthChange": false,
            "pageLength": 10,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        });
    });
    $(".ermpreview").click(function() {
        spinner = $('#loader2');
        spinner.show();
        var $row = $(this).closest("tr");
        var norm = $row.find(".norm").text();
        var namapx = $row.find(".namapx").text();
        var jk = $row.find(".jk").text();
        var status1 = $row.find(".status1").text();
        var kj = $row.find(".kj").text();
        var tglmasuk = $row.find(".tglmasuk").text();
        var status2 = $row.find(".status2").text();
        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                namapx,
                jk,
                kj,
                status1,
                status2,
                tglmasuk

            },
            url: '<?= route('ermpreview') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.rekamedisview').html(response);

            }
        });
    });
</script>