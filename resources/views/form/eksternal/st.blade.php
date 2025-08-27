<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <style>
        @page {
            size: f4;
            margin: 0cm 0cm;
        }

        @font-face {
            font-weight: normal;
            font-family: 'Bookman Old Style';
            src: url('{{ asset('assets/fonts/Bookman.ttf') }}') format('truetype');
            font-style: normal;
            font-size: 10px !important;
        }

        body {
            font-family: "Bookman Old Style", Georgia, serif;
            margin-top: 2cm;
            margin-left: 2cm;
            margin-right: 1cm;
            margin-bottom: 1cm;
            background-repeat: no-repeat;
            line-height: 1;
        }

        .first-page {
            margin-top: 2.5cm;
        }

        .header {
            position: fixed;
            top: 0cm;
            left: 0.25cm;
            right: 0.25cm;
            height: 3.5cm;
            z-index: -1;
            background: url("img/header_bogor.png") no-repeat;
            background-size: cover;
            text-align: center;
            padding: 5px;
        }

        .footer {
            position: fixed;
            bottom: -0.5cm;
            left: 0cm;
            right: -0.5cm;
            height: 5cm;
            background: url("img/footer_bogor.png") no-repeat;
            max-width: 1030px;
            text-align: center;
            background-size: contain;
        }

        .page-break {
            page-break-before: always;
            background-repeat: no-repeat;
            margin-top: 2cm;
            margin-left: 1cm;
            margin-right: 1cm;
            margin-bottom: 2cm;
            line-height: 1;
        }

        table {
            border-collapse: collapse;
            margin: 0 auto;
            height: 2px;
        }

        td,
        tr,
        th {
            padding: 2px;
            width: auto;
            height: auto;
        }

        th {
            background-color: #f0f0f0;
        }

        .pagenum:after {
            content: counter(page);
            text-align: center;
            font-size: 10px;
        }
    </style>
    <title>ST {{ $data->no_bukti }}</title>
</head>

<body>
    <main>
        <div class="header"></div>
        <div class="footer"></div>
        <div class="first-page">
            <caption style="margin-top: 1px; text-align:center;">
                SURAT TUGAS
            </caption>
            <caption style="margin-bottom: 0.5cm text-align:center;">
                NOMOR : {{ $data->no_bukti }}
            </caption>
            <table style="margin-left: 40px; margin-top: 10px">
                <tr>
                    <td style="width: 100px; vertical-align: top">Menimbang</td>
                    <td style="width: 10px; vertical-align: top">:</td>
                    <td style="width: 480px; vertical-align: top">
                        <table style="vertical-align: top">
                            @foreach ($data->kontenMenimbang as $item)
                                <tr>
                                    <td style="width: 20px; vertical-align: top">
                                        {{ chr(96 + $loop->iteration) }}.
                                    </td>
                                    <td
                                        style="
                                            width: 450px;
                                            vertical-align: top;
                                            text-align: justify;
                                        ">
                                        {{ $item->menimbang->menimbang }}
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="width: 100px; vertical-align: top">Dasar</td>
                    <td style="width: 10px; vertical-align: top">:</td>
                    <td style="width: 480px; vertical-align: top">
                        <table>
                            @foreach ($data->kontenDasar as $item)
                                <tr>
                                    <td style="width: 20px; vertical-align: top">
                                        {{ $loop->iteration }}.
                                    </td>
                                    <td
                                        style="
                                            width: 450px;
                                            vertical-align: top;
                                            text-align: justify;
                                        ">
                                        {{ $item->dasar->dasar }}
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="padding: 20px; text-align: center">
                        Memberi Perintah
                    </td>
                </tr>
                <tr>
                    <td style="width: 100px; vertical-align: top">Kepada</td>
                    <td style="width: 10px; vertical-align: top">:</td>
                    <td style="width: 480px; vertical-align: top">
                        Daftar Terlampir
                    </td>
                </tr>
                <tr>
                    <td style="width: 100px; vertical-align: top">Untuk</td>
                    <td style="width: 10px; vertical-align: top">:</td>
                    <td style="width: 480px; vertical-align: top">
                        <table>
                            <tr>
                                <td style="width: 10px; vertical-align: top">
                                    1.
                                </td>
                                <td
                                    style="
                                            width: 450px;
                                            vertical-align: top;
                                            text-align: justify;
                                        ">
                                    {{ $data->maksud->maksud }} di {{ $data->city->name }} @if ($data->city_id2 != null)
                                        dan {{ $data->city2->name }}
                                    @endif;
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 10px; vertical-align: top">
                                    2.
                                </td>
                                <td
                                    style="
                                            width: 450px;
                                            vertical-align: top;
                                            text-align: justify;
                                        ">
                                    Melaksanakan tugas tersebut dengan seksama
                                    dan penuh tanggung jawab serta melaporkan
                                    hasil kegiatan kepada Kepala Balai
                                    Pengawas Obat dan Makanan di Bogor;
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 10px; vertical-align: top">
                                    3.
                                </td>
                                <td
                                    style="
                                            width: 450px;
                                            vertical-align: top;
                                            text-align: justify;
                                        ">
                                    Biaya yang dikeluarkan atas kegiatan ini
                                    dibebankan pada anggaran DIPA @if ($data->mak_eksternal == 0)
                                        Balai
                                        Pengawas Obat dan Makanan di Bogor SP-DIPA
                                        063.01.2.432753/{{ date('Y') }} MAK: {{ $data->mak }} Tahun Anggaran
                                        {{ date('Y') }}
                                    @else
                                        {{ $data->nama_satker }}
                                    @endif;
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 10px; vertical-align: top">
                                    4.
                                </td>
                                <td
                                    style="
                                            width: 450px;
                                            vertical-align: top;
                                            text-align: justify;
                                        ">
                                    Surat Tugas ini berlaku pada tanggal {{ tanggal_local($data->tgl_berangkat) }}
                                    - {{ tanggal_local($data->tgl_kembali) }};
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="margin-bottom: 2px; text-align: justify">
                        Agar yang bersangkutan melaksanakan tugas dengan baik
                        dan penuh tanggung jawab:
                    </td>
                </tr>
            </table>

            <br />

            <table>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td style="width: 400px">
                        Bogor, {{ tanggal_local($data->tgl_bukti) }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 300px"></td>
                    <td>
                        @if ($data->penandatangan->jabatan == 'Plh. Kepala Balai Pengawas Obat dan Makanan di Bogor')
                        Plh.
                        @else
                        @endif
                    </td>
                    <td style="width: 400px">Kepala Balai Pengawas Obat dan Makanan</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td style="width: 400px">di Bogor,</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>${ttd_pengirim}</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>{{ $data->penandatangan->name }}</td>
                </tr>
            </table>
        </div>

        <div class="page-break">
            <div class="pagenum" style="text-align: center;"></div>

            <table>
                <tr>
                    <td style="width: 350px"></td>
                    <td colspan="3" style="font-size: 11px;">Lampiran</td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td colspan="4" style="font-size: 11px;">Surat Tugas Kepala Balai Pengawas Obat dan Makanan
                        di Bogor</td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td style="width: 50px; font-size: 11px;">Nomor</td>
                    <td style="width: 10px; font-size: 11px;">:</td>
                    <td style="font-size: 10px; text-align:left;">{{ $data->no_bukti }}</td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td style="width: 50px; font-size: 11px;">Tanggal</td>
                    <td style="width: 10px; font-size: 11px;">:</td>
                    <td style="font-size: 10px;">{{ tanggal_local($data->tgl_bukti) }}</td>
                </tr>
            </table>
            <caption
                style="
                        margin-top: 20px;
                        margin-bottom: 20px;
                        text-alignment: center;
                    ">
                DAFTAR PEJABAT/PEGAWAI YANG DITUGASKAN
            </caption>
            <table style="border: 1px solid #333">
                <tr style="border: 1px solid #333">
                    <th style="border: 1px solid #333">No</th>
                    <th style="border: 1px solid #333">Nama</th>
                    <th style="border: 1px solid #333">NIP</th>
                    <th style="border: 1px solid #333">Pangkat/Golongan</th>
                    <th style="border: 1px solid #333">Jabatan</th>
                </tr>
                <tbody>
                    @foreach ($data->nominatif as $item)
                        <tr style="border: 1px solid #333">
                            <td style="border: 1px solid #333">
                                {{ $loop->iteration }}
                            </td>
                            <td style="border: 1px solid #333">
                                {{ $item->pegawaiEksternal->nama_lengkap }}
                            </td>
                            <td style="border: 1px solid #333">
                                {{ $item->pegawaiEksternal->nip_baru }}
                            </td>
                            <td style="border: 1px solid #333">
                                <div>
                                    @if($item->pegawaiEksternal->golongan->pangkat == '-')
                                    -
                                    @else
                                    {{ $item->pegawaiEksternal->golongan->pangkat }}
                                    @endif
                                </div>
                                <div>
                                    @if($item->pegawaiEksternal->golongan->nama_golongan == '-/-')
                                    @else
                                    {{ $item->pegawaiEksternal->golongan->nama_golongan }}
                                    @endif
                                </div>
                            </td>
                            <td style="border: 1px solid #333">
                                {{ $item->pegawaiEksternal->jabatan->nama_jabatan }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <br />
            
            <table>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td style="width: 400px">
                        Bogor, {{ tanggal_local($data->tgl_bukti) }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 300px"></td>
                    <td>
                        @if ($data->penandatangan->jabatan == 'Plh. Kepala Balai Pengawas Obat dan Makanan di Bogor')
                        Plh.
                        @else
                        @endif
                    </td>
                    <td style="width: 400px">Kepala Balai Pengawas Obat dan Makanan</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td style="width: 400px">di Bogor,</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>${ttd_pengirim}</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2" style="width: 300px"></td>
                    <td>{{ $data->penandatangan->name }}</td>
                </tr>
            </table>
        </div>
    </main>

    <script type="text/php">
        if (isset($pdf)) {
            $x = 250;
            $y = 10;
            $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
            $font = null;
            $size = 14;
            $color = array(255,0,0);
            $word_space = 0.0;
            $char_space = 0.0;
            $angle = 0.0;
            $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
        }
    </script>
</body>

</html>
