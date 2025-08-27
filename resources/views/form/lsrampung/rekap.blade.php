<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    body{
        font-family:'Arial', 'Helvetica', Calibri, 'Trebuchet MS', sans-serif;
        color:#333;
        text-align:left;
        font-size:11px;
        margin:0;
        line-height: 1.8;
    }
    .container{
        margin:0 auto;
        margin-top:35px;
        padding:40px;
        width:720px;
        height:auto;
        background-color:#fff;
    }
    caption{
        font-size:20px;
        margin-bottom:15px;
    }
    table{
        border:1px solid #333;
        border-collapse:collapse;
        margin:0 auto;
        width:720px;
        height: 2px;
    }
    td, tr, th{
        padding:2px;
        border:1px solid #333;
        width:auto;
        height:auto;
    }
    th{
        background-color: #f0f0f0;
    }
    h4, p{
        margin:0px;
    }
</style>
  <link rel="stylesheet" href="">
    <title>Form Rekapitulasi {{ $data->kode_transaksi }}</title>
</head>
<body>
    <table>
            <thead>
                <tr>
                    <th colspan="8" style="text-align: center;"><h4>FORMULIR REKAPITULASI BERKAS TAGIHAN</h4></th>
                </tr>
                <tr>
                    <td colspan="8" style="text-align: left;">Kode Transaksi <strong> {{ $data->kode_transaksi }}</strong></td>
                </tr>
                <tr>
                    <td style="text-align: left;">
                        <div class="box1"></div>
                    </td>
                    <td colspan="2" style="text-align: left;">Verifikasi</td>
                    <td colspan="5" rowspan="4" style="text-align: left; vertical-align:top;">Catatan:</td>
                </tr>
                <tr>
                    <td style="text-align: left;">
                        <div class="box1"></div>
                    </td>
                    <td colspan="2" style="text-align: left;">SPP</td>
                </tr>
                <tr>
                    <td style="text-align: left;">
                        <div class="box1"></div>
                    </td>
                    <td colspan="2" style="text-align: left;">SPM</td>
                </tr>
                <tr>
                    <td style="text-align: left;">
                        <div class="box1"></div>
                    </td>
                    <td colspan="2" style="text-align: left;">Dikembalikan</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="width:5px;">No</th>
                    <th>Tgl Kwitansi</th>
                    <th>Kode MAK / Detail Kegiatan</th>
                    <th>Uraian</th>
                    <th>Jenis Tagihan</th>
                    <th>Sumber Dana</th>
                    <th>Pj Kegiatan</th>
                    <th style="width:70px;">Nilai Tagihan</th>
                </tr>
                @foreach ($data->draft as $row)
                <tr>
                    <td style="width:5px; text-align:center;">
                        {{ $loop->iteration }}
                    </td>
                    <td>
                        <div><strong>{{ $row->draft->sort }}</strong></div>
                        <div>{{ date('d/M/Y', strtotime($row->draft->tgl_transaksi)) }}</div>
                    </td>
                    <td>
                        <div>{{ $data->mak }}</div>
                        <div>{{ $data->detail_mak }}</div>
                    </td>
                    <td>{{ ucfirst($data->maksud->maksud) }}</td>
                    <td>LS Awal</td>
                    <td style="text-align: center;">
                        @if($row->sumber_dana == 'A') RM
                        @else PNP
                        @endif
                    </td>
                    <td>{{ $row->draft->penanggungjawab->name }}</td>
                    <td style="text-align: right; width:70px;">Rp. {{ format_uang($row->nilai_tagihan,0) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="7">TOTAL TAGIHAN</th>
                    <th style="text-align: right;">Rp. {{ format_uang($total_tagihan) }}</th>
                </tr>
            </tfoot>
        </table>
        <br><br>
        <div style="text-align: right;">
            <p>Bandung, {{ tanggal_local($data->tgl_transaksi) }}</p>
            <p>Petugas {{ $data->user->pegawai->poksi->name }}</p>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p>{{ $data->user->pegawai->nama_lengkap }}</p>
            <p>NIP.{{ $data->user->pegawai->nip_baru }}</p>
        </div>
    </div>   
    <hr>
    <br>

    <p style="text-align:left;">Tanggal cetak: {{ tanggal_local($tgl_cetak) }}</p>
</body>
</html>
