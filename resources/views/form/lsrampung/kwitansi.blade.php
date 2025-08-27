<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Arial', 'Helvetica', Calibri, 'Trebuchet MS', sans-serif;
            color: #333;
            text-align: left;
            font-size: 11px;
            margin: 0;
            line-height: 1.6;
        }

        .container {
            margin: 0 auto;
            margin-top: 35px;
            padding: 40px;
            width: 720px;
            height: auto;
            background-color: #fff;
        }

        caption {
            font-size: 20px;
            margin-bottom: 15px;
        }

        table {
            border: 0px solid #333;
            border-collapse: collapse;
            margin: 0 auto;
            width: 720px;
            height: 2px;
        }

        td,
        tr,
        th {
            padding: 2px;
            border: 0px solid #333;
            width: auto;
            height: auto;
        }

        th {
            background-color: #f0f0f0;
        }

        h4,
        p {
            margin: 0px;
        }
    </style>
    <link rel="stylesheet" href="">
    <title>Kwitansi {{ $data->nominatif->no_bukti }}</title>
</head>

<body>
    <table>
        <tbody>
            <tr>
                <td><strong>BALAI PENGAWAS OBAT DAN MAKANAN</strong></td>
                <td colspan="2">Kode Sub Keg</td>
                <td>: &nbsp;</td>
            </tr>
            <tr>
                <td><strong>DI BOGOR</strong></td>
                <td colspan="2">Kode MAK</td>
                <td>: {{ $data->nominatif->mak }}</td>
            </tr>
            <tr>
                <td>JL. RAYA BOGOR NO. 27 B, NANGGEWER, CIBINONG</td>
                <td colspan="2">Bukti Kas No</td>
                <td>: &nbsp;-</td>
            </tr>
            <tr>
                <td>KABUPATEN BOGOR 16912</td>
                <td colspan="2">Tahun Anggaran</td>
                <td>: &nbsp;{{ date('Y') }}</td>
            </tr>

            <tr>
                <td style="text-align:center;" colspan="4" height="200">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align:center; font-size:14px; text-decoration:underline; " colspan="4"
                    height="200"><strong>KUITANSI</strong></td>
            </tr>
            <tr>
                <td style="text-align:center;" colspan="4" height="200">&nbsp;</td>
            </tr>
        </tbody>
    </table>
    <hr>

    <!-- RINCIAN KWITANSI DEPAN -->
    <table>
        <tbody>
            <tr>
                <td style="width:200px;">Sudah Terima Dari</td>
                <td colspan="3">Kuasa Pengguna Anggaran Balai POM di Bogor</td>
            </tr>
            <tr>
                <td>Uang Sebesar</td>
                <td colspan="3"><b>Rp. {{ format_uang($total, 0) }},-</b></td>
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
                <td colspan="3">{{ $data->nominatif->no_bukti }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td colspan="3">{{ tanggal_local($data->nominatif->tgl_bukti) }}</td>
            </tr>
            <tr>
                <td>Untuk perjalanan dinas dari</td>
                <td colspan="3">Kab. Bogor - {{ $data->nominatif->city->name }}@if ($data->nominatif->city_id2 != null)
                        dan {{ $data->nominatif->city2->name }}
                    @endif
            </tr>
            <tr>
                <td style="text-align:center;" colspan="4" height="200">&nbsp;</td>
            </tr>
            <tr>
                <td>Terbilang</td>
                <td colspan="3">== {{ terbilang($total, 0) }} rupiah ==</td>
            </tr>

        </tbody>
    </table>
    <br><br><br>

    <table>
        <tr>
            <td style="width:420px;">&nbsp;</td>
            <td style="width:50px;">&nbsp;</td>
            <td>Bogor, {{ tanggal_local($data->tgl_kwitansi) }}</td>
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
            <td></td>
            <td>&nbsp;</td>
            <td colspan="12">
                @if($data->nominatif->is_internal == 1)
                {{ $data->pegawai->nama_lengkap }}
                @else
                {{ $data->pegawaiEksternal->nama_lengkap }}
                @endif
            </td>
        </tr>
        <tr>
            <td></td>
            <td>&nbsp;</td>
            <td colspan="12">
                @if($data->nominatif->is_internal == 1)
                NIP. {{ $data->pegawai->nip_baru }}
                @else
                NIP. {{ $data->pegawaiEksternal->nip_baru }}
                @endif
            </td>
        </tr>
    </table>

    <!-- RINCIAN KWITANSI BELAKANG -->
    <div style="page-break-before:always">&nbsp;</div>
    <table style="border:0px;">
        <tbody>
            <tr>
                <td height="200">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align:center; font-size:14px; text-decoration:underline; " colspan="4"
                    height="200"><strong>RINCIAN BIAYA PERJALANAN DINAS</strong></td>
            </tr>
            <tr>
                <td height="200">&nbsp;</td>
            </tr>
            <tr>
                <td style="width:200px;">Lampiran SPD Nomor</td>
                <td style="width:20px;">:</td>
                <td>{{ $data->nominatif->no_bukti }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td colspan="3">{{ tanggal_local($data->nominatif->tgl_bukti) }}</td>
            </tr>
        </tbody>
    </table>
    <br>
    <!-- Row konten kwitansi -->
    <table style="border:1px solid #333;">
        <tbody>
            <tr style="text-align:center;">
                <th style="border:1px solid #333;">NO</th>
                <th style="border:1px solid #333;">PERINCIAN BIAYA</th>
                <th style="border:1px solid #333;">JUMLAH</th>
                <th style="border:1px solid #333;">KETERANGAN</th>
            </tr>
            <tr style="border:1px solid #333;">
                <td style="border:1px solid #333; vertical-align: top; padding-top:10px; padding-left:10px;">
                    <table style="width: 20px; border:0px; margin-left:0px;">
                        @for ($i = 1; $i <= $count_total; $i++)
                            <tr>
                                <td>
                                    <div>{{ $i }}</div>
                                    <div>&nbsp;</div>
                                </td>
                            </tr>
                        @endfor
                    </table>
                </td>
                <td style="border:1px solid #333; vertical-align: top; padding-top:10px; padding-left:10px;">
                    <table style="width: 200px; border:0px; margin-left:0px;">
                        @foreach ($data->biayaTransport as $item)
                            <tr>
                                <td>
                                    <div>{{ $item->rincian }}</div>
                                    <div>&nbsp;</div>
                                </td>
                            </tr>
                        @endforeach
                        @foreach ($data->biayaPenginapan as $item)
                            <tr>
                                <td>
                                    <div>{{ $item->rincian }}</div>
                                    <div>&nbsp;</div>
                                </td>
                            </tr>
                        @endforeach
                        @foreach ($data->biayaUangHarian as $item)
                            <tr>
                                <td>
                                    <div>{{ $item->rincian }}</div>
                                    <div>&nbsp;</div>
                                </td>
                            </tr>
                        @endforeach
                        @foreach ($data->biayaRepresentatif as $item)
                            <tr>
                                <td>
                                    <div>{{ $item->rincian }}</div>
                                    <div>&nbsp;</div>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </td>
                <td style="border:1px solid #333; vertical-align: top; padding-top:10px; padding-left:10px;">
                    <table style="width: 100px; border:0px; margin-left:0px;">
                        @foreach ($data->biayaTransport as $item)
                            @if ($item->satuan != 0)
                                <tr>
                                    <td style=" text-align:right;">
                                        <div>{{ $item->satuan }} x {{ format_uang($item->biaya, 0) }}
                                        </div>
                                        <div> = Rp. {{ format_uang($item->total, 0) }}</div>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td>
                                        <div>&nbsp;</div>
                                        <div>&nbsp;</div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                        @foreach ($data->biayaPenginapan as $item)
                            @if ($item->satuan != 0)
                                <tr>
                                    <td style=" text-align:right;">
                                        <div>{{ $item->satuan }} x {{ format_uang($item->biaya, 0) }}
                                        </div>
                                        <div> = Rp. {{ format_uang($item->total, 0) }}</div>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td>
                                        <div>&nbsp;</div>
                                        <div>&nbsp;</div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                        @foreach ($data->biayaUangHarian as $item)
                            @if ($item->satuan != 0)
                                <tr>
                                    <td style=" text-align:right;">
                                        <div>{{ $item->satuan }} x {{ format_uang($item->biaya, 0) }}
                                        </div>
                                        <div> = Rp. {{ format_uang($item->total, 0) }}</div>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td>
                                        <div>&nbsp;</div>
                                        <div>&nbsp;</div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                        @foreach ($data->biayaRepresentatif as $item)
                            @if ($item->satuan != 0)
                                <tr>
                                    <td style=" text-align:right;">
                                        <div>{{ $item->satuan }} x {{ format_uang($item->biaya, 0) }}
                                        </div>
                                        <div> = Rp. {{ format_uang($item->total, 0) }}</div>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td>
                                        <div>&nbsp;</div>
                                        <div>&nbsp;</div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </table>
                </td>
                <td style="border:1px solid #333; vertical-align: top; padding-top:10px; padding-left:10px;">
                    <table style="width: 300px; border:1px; margin-left:0px;">
                        <tr>
                            <td colspan="3">Surat Tugas</td>
                        </tr>
                        <tr>
                            <td style="text-indent:20px;">Tanggal</td>
                            <td>:</td>
                            <td>{{ tanggal_local($data->nominatif->tgl_bukti) }}</td>
                        </tr>
                        <tr>
                            <td style="text-indent:20px;">Nomor</td>
                            <td>:</td>
                            <td>{{ $data->nominatif->no_bukti }}</td>
                        </tr>
                        <tr>
                            <td colspan="3">Tujuan</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-indent:50px;">{{ $data->nominatif->city->name }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top; padding-top:10px; padding-left:10px;">Lamanya Dinas</td>
                        </tr>
                        <tr>
                            <td style="text-indent:20px;">{{ $data->nominatif->lama_tugas }}
                                ({{ terbilang($data->nominatif->lama_tugas) }}) hari</td>
                        </tr>
                        <tr>
                            <td style="text-indent:50px;">dari tanggal</td>
                            <td>:</td>
                            <td>{{ tanggal_local($data->nominatif->tgl_berangkat) }}</td>
                        </tr>
                        <tr>
                            <td style="text-indent:50px;">s/d tanggal</td>
                            <td>:</td>
                            <td>{{ tanggal_local($data->nominatif->tgl_kembali) }}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top; padding-top:10px; padding-left:10px;">Kendaraan</td>
                            <td>:</td>
                            <td colspan="3">Umum/Operasional Kantor</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top; padding-top:10px; padding-left:10px; padding-bottom:10px;">
                                Pangkat/Golongan</td>
                            <td>:</td>
                            <td>
                                @if($data->nominatif->is_internal == 1)
                                {{ $data->pegawai->golongan->nama_golongan }}
                                @else
                                {{ $data->pegawaiEksternal->golongan->nama_golongan }}
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr style="border:1px solid #333;">
                <td>&nbsp;</td>
                <td style="border:1px solid #333; text-align:center;">JUMLAH</td>
                <td style="border:1px solid #333; text-align:center;">Rp. {{ format_uang($total, 0) }}</td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="5" style="padding:10px;">Terbilang: == {{ terbilang($total) }} rupiah ==</td>
            </tr>
        </tbody>
    </table>

    <br>

    <table>
        <tr>
            <td style="width:300px;">Telah dibayar sejumlah</td>
            <td style="width:100px;">&nbsp;</td>
            <td style="text-indent: 50px;">Telah menerima jumlah uang sebesar,</td>
        </tr>
        <tr>
            <td>Rp. {{ format_uang($total, 0) }}</td>
            <td>&nbsp;</td>
            <td style="text-indent: 50px;">Rp. {{ format_uang($total, 0) }}</td>
        </tr>
        <tr>
            <td style="text-align:center;" colspan="3">SETUJU DAN LUNAS DIBAYAR</td>
        </tr>
        <tr>
            <td style="text-align:center;" colspan="3">TGL</td>
        </tr>
        <tr>
            <td style="text-align:center;">Bendahara Pengeluaran,</td>
            <td>&nbsp;</td>
            <td style="text-align:center;">Yang menerima</td>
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
            <td style="text-align:center;">{{ $data->bendahara->name }}</td>
            <td>&nbsp;</td>
            <td colspan="12" style="text-align:center;">
                @if($data->nominatif->is_internal == 1)
                {{ $data->pegawai->nama_lengkap }}
                @else
                {{ $data->pegawaiEksternal->nama_lengkap }}
                @endif
            </td>
        </tr>
        <tr>
            <td style="text-align:center;">NIP. {{ $data->bendahara->nip }}</td>
            <td>&nbsp;</td>
            <td colspan="12" style="text-align:center;">
                @if($data->nominatif->is_internal == 1)
                NIP. {{ $data->pegawai->nip_baru }}
                @else
                NIP. {{ $data->pegawaiEksternal->nip_baru }}
                @endif
            </td>
        </tr>
    </table>
    <hr>
    <table style="border:0px;">
        <tbody>
            <tr>
                <td style="text-align:center; font-size:14px; text-decoration:underline; " colspan="4"
                    height="200"><strong>PERHITUNGAN SPD RAMPUNG</strong></td>
            </tr>
            <tr>
                <td colspan="4">&nbsp;</td>
            </tr>
            <tr>
                <td style="width:200px;">Ditetapkan sejumlah</td>
                <td style="width:20px;">:</td>
                <td>Rp. {{ format_uang($total) }}</td>
            </tr>
            <tr>
                <td>Yang telah dibayar semula</td>
                <td>:</td>
                <td>Rp. </td>
            </tr>
            <tr>
                <td>
                    Sisa kurang / lebih
                </td>
                <td>:</td>
                <td>
                    Rp.
                </td>
            </tr>
        </tbody>
    </table>
    <table>
        <tr>
            <td style="width:420px;">&nbsp;</td>
            <td style="width:50px;">&nbsp;</td>
            <td>SETUJU DIBAYAR</td>
        </tr>
        <tr>
            <td style="width:420px;">&nbsp;</td>
            <td style="width:50px;">&nbsp;</td>
            <td>An. Kuasa Pengguna Anggaran</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>Pejabat Pembuat Komitmen</td>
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
            <td colspan="12">{{ $data->nominatif->ppk->name }}</td>
        </tr>
        <tr>
            <td></td>
            <td>&nbsp;</td>
            <td colspan="12">NIP. {{ $data->nominatif->ppk->nip }}</td>
        </tr>
    </table>
</body>

</html>
