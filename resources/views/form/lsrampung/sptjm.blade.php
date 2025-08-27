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
    <title>SPTJM {{ $data->draft->kode_transaksi }}</title>
</head>
<body>
    <h3 style="margin-top: 50px; text-align:center; font-size:14px; text-decoration:underline;" colspan="3">SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK</h3>
    <br>
    
    <table>
        <tbody>
            <tr>
                <td colspan="3">Yang bertandatangan dibawah ini:</td>
            </tr>
            <tr>
                <td colspan="3" style="color: white;">:</td>
            </tr>
            <tr>
                <td style="width:100px;">Nama</td>
                <td style="width:20px;">:</td>
                <td>{{ $data->draft->user->pegawai->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>:</td>
                <td>{{ $data->draft->penanggungjawab->nip }}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>{{ $data->draft->user->pegawai->jabatan->nama_jabatan }}</td>
            </tr>
        </tbody>
    </table>
    <br>
    <table>
        <tbody>
            <tr>
                <td style="vertical-align: top;">1.</td>
                <td style="text-align: justify">Biaya {{ $data->nama_kegiatan }} di Penyedia/Toko {{ $data->nama_toko }} 
                    dengan Alamat di {{ $data->alamat_toko }} sesuai nota terlampir 
                    dari kegiatan {{ $data->mak }} sesuai Kwitansi Pembayaran Nomor {{ $data->no_kwitansi }} tanggal {{ tanggal_local($data->tgl_kwitansi) }}
                    yaitu sebesar Rp. {{ format_uang($data->nilai_tagihan,0) }},- ({{ terbilang($data->nilai_tagihan) }} rupiah) yang dipertanggungjawabkan oleh Petugas
                    a.n. {{ $data->draft->user->pegawai->nama_lengkap }}.
                 </td>
            </tr>
            <tr>
                <td colspan="2" style="color: white;">:</td>
            </tr>
            <tr>
                <td style="vertical-align: top;">2.</td>
                <td style="text-align: justify">Apabila dikemudian hari terdapat kesalahan dan /atau kelebihan atas pembayaran {{ $data->nama_kegiatan }} tersebut
                    sebagian atau seluruhnya, kami bertanggung jawab sepenuhnya dan bersedia menyetorkan atas kesalahan
                    dan/atau kelebihan pembayaran tersebut ke rekening Kas Negara.
                </td>
            </tr>
            <tr>
                <td colspan="2" style="color: white;">:</td>
            </tr>
            <tr>
                <td colspan="2">Demikian Pernyataan ini kami buat dengan sebenar-benarnya.</td>
            </tr>
        </tbody>
    </table>
    <br><br>
    <table>
        <tbody>
            <tr>
                <td style="width:350px;"></td>
                <td style="width:20px; color: white;">:</td>
                <td style="width:280px;">Bandung, {{ tanggal_local($data->tgl_kwitansi) }}</td>
                {{-- <td style="width:280px;">Bandung, {{ \Carbon\Carbon::parse($data->tgl_kwitansi)->format('d F Y') }}</td> --}}
            </tr>
            <tr>
                <td style="width:350px;">Pejabat Pembuat Komitmen,</td>
                <td style="width:150px;"></td>
                <td>Petugas,</td>                                                    
            </tr>
            <tr>
                <td colspan="3" style="color: white;">:</td>
            </tr>
            <tr>
                <td colspan="3" style="color: white;">:</td>
            </tr>
            <tr>
                <td colspan="3" style="color: white;">:</td>
            </tr>
            <tr>
                <td colspan="3" style="color: white;">:</td>
            </tr>
            <tr>
                <td colspan="3" style="color: white;">:</td>
            </tr>
            <tr>
            <td>{{ $data->draft->ppk->name }}</td>
            <td>&nbsp;</td>
            <td colspan="12">{{ $data->draft->user->pegawai->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>{{ $data->draft->ppk->nip }}</td>
                <td>&nbsp;</td>
                <td colspan="12">NIP. {{ $data->draft->penanggungjawab->nip }}</td>
            </tr>
        </tbody>
    </table>
    <hr>
    <br>

    <p style="text-align:right;">Tanggal cetak: {{ tanggal_local($tgl_cetak) }}</p>
</body>
</html>
