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
            font-family: "Arial";
        }

        body {
            margin-top: 2cm;
            margin-left: 2cm;
            margin-right: 1cm;
            margin-bottom: 1cm;
            background-repeat: no-repeat;
            line-height: 1.5;
        }

        table {
            border-collapse: collapse;
            /* margin: 0 auto; */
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
        }
    </style>
    <title>LHP {{ $data->no_bukti }}</title>
</head>

<body>
    <main>
        <div>
            <caption style="margin-top: 1px; margin-bottom: 1cm; text-align:center; font-weight: bold;">
                LAPORAN HASIL PERJALANAN DINAS
            </caption>
            <table style="margin-left: 40px; margin-top: 10px; margin-bottom:30px;">
                <tr>
                    <td style="width: 120px; vertical-align: top">Nomor Surat Tugas</td>
                    <td style="width: 10px; vertical-align: top">:</td>
                    <td style="width: 300px; vertical-align: top">{{ $data->no_bukti }}</td>
                </tr>
                <tr>
                    <td>Tanggal Surat Tugas</td>
                    <td>:</td>
                    <td>{{ tanggal_local($data->tgl_bukti) }}</td>
                </tr>
                <tr>
                    <td>Maksud</td>
                    <td>:</td>
                    <td>{{ $data->maksud->maksud }}</td>
                </tr>
                <tr>
                    <td>Tujuan</td>
                    <td>:</td>
                    <td>{{ $data->city->name }} @if ($data->city_id2 != null)
                            dan {{ $data->city2->name }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>DIPA</td>
                    <td>:</td>
                    <td>063.01.2.432753/{{ date('Y') }}</td>
                </tr>
                <tr>
                    <td>MAK</td>
                    <td>:</td>
                    <td>{{ $data->mak }}</td>
                </tr>
            </table>
        </div>
        <div>
            <article>
                <p style="text-decoration: underline;">Uraian Kegiatan Perjalanan Dinas</p>
                    @if ($data->uraian_kegiatan != null)
                        <div>{!! $data->uraian_kegiatan !!}</div>
                    @else
                        <div> - </div>
                    @endif
                <p style="text-decoration: underline;">Dokumentasi Kegiatan Perjalanan Dinas</p>
                @if ($data->foto_kegiatan != null)
                    @foreach ($images as $image)
                        <div>
                            <img src="{{ asset('storage/' . $image) }}" alt="Foto"
                                style="width: 200px; height: auto;">
                        </div>
                    @endforeach
                @else
                    <div> - </div>
                @endif
            </article>
        </div>

        <div class="page-break">
            <caption
                style="
                        margin-top: 20px;
                        margin-bottom: 20px;
                        text-alignment: center;
                    ">
                Yang melakukan perjalanan dinas,
            </caption>
            <table>
                <tbody>
                    @foreach ($data->nominatif as $item)
                        <tr>
                            <td style="width: 20px; vertical-align: text-top; ">
                                @if($jml_nominatif > 1)
                                {{ $loop->iteration }}
                                @else
                                @endif
                            </td>
                            <td style="width: 300px;">
                                <div>{{ $item->pegawai->nama_lengkap }}</div>
                                <div>NIP. {{ $item->pegawai->nip_baru }}</div>
                            </td>
                            <td style="width: 100px;">................
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>
