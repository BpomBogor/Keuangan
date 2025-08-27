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
                font-family: "Bookman Old Style", Georgia, serif;
            }
            body {
                margin-top: 4cm;
                margin-left: 2cm;
                margin-right: 2cm;
                margin-bottom: 2cm;
                background-repeat: no-repeat;
                font-family: "Bookman Old Style", Georgia, serif;
            }
            header {
                position: fixed;
                top: 0.5cm;
                left: 0.5cm;
                right: 0.5cm;
                height: 3.5cm;
                /* background-repeat: no-repeat; */
                z-index: -1;

                background: url("{{ asset('img/header-bandung.png') }}") no-repeat;
                /* background-repeat: no-repeat; */
                background-size: cover;
                text-align: center;
                /* padding: 5px; */
                /* height: 450px; */
            }
            footer {
                position: fixed;
                bottom: 0cm;
                left: 0cm;
                right: 0cm;
                height: 5cm;
                background-repeat: no-repeat;
            }
            main {
                font-family: "Bookman Old Style", Georgia, serif;
            }
            .page-break {
                page-break-before: always;
                background-repeat: no-repeat;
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
        </style>
        <title>ST {{ $data->no_bukti }}</title>
    </head>
    <body>
        <header>
            <!-- <img
                src="{{ asset('img/header-bandung.png') }}"
                width="100%"
                height="100%"
                background-repeat="no-repeat"
                text-align="center"
                padding="5px"
            /> -->
        </header>

        <footer>
            <img
                src="{{ asset('img/footer-bandung.png') }}"
                width="100%"
                height="100%"
            />
        </footer>

        <main>
            <caption>
                SURAT TUGAS
            </caption>
            <caption style="margin-bottom: 0.5cm">
                NOMOR : {{ $data->no_bukti }}
            </caption>
            <table style="margin-left: 40px; margin-top: 10px">
                <tr>
                    <td colspan="3" style="margin-bottom: 2px">
                        Agar yang bersangkutan melaksanakan tugas dengan baik
                        dan penuh tanggung jawab:
                    </td>
                </tr>
                <tr>
                    <td style="width: 100px; vertical-align: top">Menimbang</td>
                    <td style="width: 20px; vertical-align: top">:</td>
                    <td style="width: 500px; vertical-align: top">
                        <table style="vertical-align: top">
                            @foreach ($data->kontenMenimbang as $item)
                            <tr>
                                <td style="width: 20px; vertical-align: top">
                                    {{ chr(96+ $loop->iteration) }}.
                                </td>
                                <td
                                    style="
                                        width: 480px;
                                        vertical-align: top;
                                        text-align: justify;
                                    "
                                >
                                    {{ $item->menimbang->menimbang }}
                                </td>
                            </tr>
                            @endforeach
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="width: 100px; vertical-align: top">Dasar</td>
                    <td style="width: 20px; vertical-align: top">:</td>
                    <td style="width: 500px; vertical-align: top">
                        <table>
                            @foreach ($data->kontenDasar as $item)
                            <tr>
                                <td style="width: 20px; vertical-align: top">
                                    {{ $loop->iteration }}.
                                </td>
                                <td
                                    style="
                                        width: 480px;
                                        vertical-align: top;
                                        text-align: justify;
                                    "
                                >
                                    {{ $item->dasar->dasar }}
                                </td>
                            </tr>
                            @endforeach
                        </table>
                    </td>
                </tr>
                <tr>
                    <td
                        colspan="3"
                        style="margin-bottom: 2px; text-align: center"
                    >
                        Memberi Perintah
                    </td>
                </tr>
                <tr>
                    <td style="width: 100px; vertical-align: top">Kepada</td>
                    <td style="width: 20px; vertical-align: top">:</td>
                    <td style="width: 500px; vertical-align: top">
                        Daftar Terlampir
                    </td>
                </tr>
                <tr>
                    <td style="width: 100px; vertical-align: top">Untuk</td>
                    <td style="width: 20px; vertical-align: top">:</td>
                    <td style="width: 500px; vertical-align: top">
                        <table>
                            <tr>
                                <td style="width: 20px; vertical-align: top">
                                    1.
                                </td>
                                <td
                                    style="
                                        width: 480px;
                                        vertical-align: top;
                                        text-align: justify;
                                    "
                                >
                                    {{ $data->maksud->maksud }} di {{
                                    $data->city->name }} @if($data->city_id2 != NULL) dan {{
                                    $data->city2->name }}@endif;
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 20px; vertical-align: top">
                                    2.
                                </td>
                                <td
                                    style="
                                        width: 480px;
                                        vertical-align: top;
                                        text-align: justify;
                                    "
                                >
                                    Melaksanakan tugas tersebut dengan seksama
                                    dan penuh tanggung jawab serta melaporkan
                                    hasil kegiatan kepada Kepala Balai Besar
                                    Pengawas Obat dan Makanan di Bandung;
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 20px; vertical-align: top">
                                    3.
                                </td>
                                <td
                                    style="
                                        width: 480px;
                                        vertical-align: top;
                                        text-align: justify;
                                    "
                                >
                                    Biaya yang dikeluarkan atas kegiatan ini
                                    dibebankan pada anggaran DIPA @if($data->mak_eksternal == 0) Balai Besar
                                    Pengawas Obat dan Makanan di Bandung SP-DIPA
                                    063.01.2.432753/{{ date('Y') }} MAK: {{
                                    $data->mak }} Tahun Anggaran {{ date('Y')
                                    }} @else {{ $data->nama_satker }} @endif;
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 20px; vertical-align: top">
                                    4.
                                </td>
                                <td
                                    style="
                                        width: 480px;
                                        vertical-align: top;
                                        text-align: justify;
                                    "
                                >
{{--                                    Surat Tugas ini berlaku pada tanggal {{--}}
{{--                                    tanggal_local($data->tgl_berangkat) }} - {{--}}
{{--                                    tanggal_local($data->tgl_kembali) }};--}}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <br />

            <table>
                <tr>
                    <td style="width: 350px"></td>
                    <td style="width: 300px">
{{--                        Bandung, {{ tanggal_local($data->tgl_bukti) }}--}}
                    </td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td style="width: 300px">{{ $data->penandatangan->jabatan }},
                    </td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="width: 350px"></td>
                    <td>{{ $data->penandatangan->name }}</td>
                </tr>
            </table>

            <div class="page-break">
                <table>
                    <tr>
                        <td style="width: 350px"></td>
                        <td colspan="3">Lampiran</td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td colspan="3">Surat Tugas</td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td style="width: 50px">Nomor</td>
                        <td style="width: 10px">:</td>
                        <td>{{ $data->no_bukti }}</td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td style="width: 50px">Tanggal</td>
                        <td style="width: 10px">:</td>
{{--                        <td>{{ tanggal_local($data->tgl_bukti) }}</td>--}}
                    </tr>
                </table>
                <caption
                    style="
                        margin-top: 20px;
                        margin-bottom: 20px;
                        text-alignment: center;
                    "
                >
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
                                {{ $item->pegawai->nama_lengkap }}
                            </td>
                            <td style="border: 1px solid #333">
                                {{ $item->pegawai->nip_baru }}
                            </td>
                            <td style="border: 1px solid #333">
                                <div>
                                    {{ $item->pegawai->golongan->pangkat }}
                                </div>
                                <div>
                                    {{ $item->pegawai->golongan->nama_golongan
                                    }}
                                </div>
                            </td>
                            <td style="border: 1px solid #333">
                                {{ $item->pegawai->jabatan->nama_jabatan }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <br /><br />

                <table>
                    <tr>
                        <td style="width: 350px"></td>
                        <td style="width: 300px">
{{--                            Bandung, {{ tanggal_local($data->tgl_bukti) }}--}}
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td style="width: 300px">{{ $data->penandatangan->jabatan }},</td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width: 350px"></td>
                        <td>{{ $data->penandatangan->name }}</td>
                    </tr>
                </table>
            </div>
        </main>
    </body>
</html>
