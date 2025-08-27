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
        font-size:12px;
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
        border:0px solid #333;
        border-collapse:collapse;
        margin:0 auto;
        width:720px;
        height: 2px;
    }
    td, tr, th{
        padding:2px;
        border:0px solid #333;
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
    <title>Kwitansi Depan {{ $data->nominatif->no_st }}</title>
</head>
<body>
    <table>
        <tbody>
            <tr>
                <td><strong>BALAI BESAR PENGAWAS OBAT DAN MAKANAN</strong></td>
                <td colspan="2">Kode Sub Keg</td>
                <td>: &nbsp;</td>
            </tr>
            <tr>
                <td><strong>DI BANDUNG</strong></td>
                <td colspan="2">Kode MAK</td>
                <td>: {{ $data->nominatif->mak }}</td>
            </tr>
            <tr>
                <td>JL. PASTEUR NO. 25</td>
                <td colspan="2">Bukti Kas No</td>
                <td>: &nbsp;-</td>
            </tr>
            <tr>
                <td>BANDUNG 40171</td>
                <td colspan="2">Tahun Anggaran</td>
                <td>: &nbsp;{{ date('Y') }}</td>
            </tr>

            <tr>
                <td style="text-align:center;" colspan="4" height="200">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align:center; font-size:14px; text-decoration:underline; " colspan="4" height="200"><strong>KUITANSI</strong></td>
            </tr>
            <tr>
                <td style="text-align:center;" colspan="4" height="200">&nbsp;</td>
            </tr>
        </tbody>
    </table>
    <hr>

    <!-- Row konten kwitansi -->
    <table>
        <tbody>
        <tr>
            <td style="width:200px;">Sudah Terima Dari</td>
            <td colspan="3">Kuasa Pengguna Anggaran Balai Besar POM di Bandung</td>
        </tr>
        <tr>
            <td>Uang Sebesar</td>
            <td colspan="3"><b>Rp. {{ format_uang($total,0) }},-</b></td>
        </tr>
        <tr>
            <td>Untuk Pembayaran</td>
            <td colspan="3">Kegiatan {{ ucfirst($data->nominatif->maksud->maksud) }}</td>
        </tr>
        <tr>
            <td>Berdasarkan SPD</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td>Nomor</td>
            <td colspan="3">{{ $data->nominatif->no_st }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td colspan="3">{{ tanggal_local($data->nominatif->tgl_st) }}</td>
        </tr>
        <tr>
            <td>Untuk perjalanan dinas dari</td>
            <td colspan="3">Kantor BBPOM di Bandung - {{ $data->nominatif->city->name }}@if($data->nominatif->city_id2 != null) dan {{ $data->nominatif->city2->name }}@endif
        </tr>
        <tr>
            <td style="text-align:center;" colspan="4" height="200">&nbsp;</td>
        </tr>
        <tr>
            <td>Terbilang</td>
            <td colspan="3">== {{ terbilang($total,0) }} rupiah ==</td>
        </tr>

    </tbody>
    </table>
    <br><br><br>

    <table>
        <tr>
            <td style="width:420px;">&nbsp;</td>
            <td style="width:50px;">&nbsp;</td>
            <td>Bandung, {{ tanggal_local($data->tgl_kwitansi) }}</td>
        </tr>
        <tr>
            <td style="width:420px;">&nbsp;</td>
            <td style="width:50px;">&nbsp;</td>
            <td>Yang Menerima</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td></td>
            <td>&nbsp;</td>
            <td colspan="12">{{ $data->pegawaiEksternal->nama_lengkap }}</td>
        </tr>
        <tr>
            <td></td>
            <td>&nbsp;</td>
            <td colspan="12">@if($data->pegawaiEksternal->nip_baru == null) @else NIP. {{ $data->pegawaiEksternal->nip_baru }}@endif</td>
        </tr>
    </table>
        <hr>
        &nbsp;

        &nbsp; &nbsp;
        <p style="text-align:right;">Tanggal cetak: {{ tanggal_local($tgl_cetak) }}</p>
</body>
</html>
