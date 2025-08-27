<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Nominatif LS Awal</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            font-size: 9px;
        }

        p {
            margin-bottom: -13px
        }

        span {
            font-weight: bold;
        }

        .page-break {
            page-break-before: always;
        }

        .nominatif {
            border: 1px solid #050505;
            border-collapse: collapse;
            padding: 1px;
        }

        .nominatif th {
            border: 1px solid #050505;
            padding: 1px;
            background: aliceblue;
        }

        .nominatif td {
            border: 1px solid #050505;
            text-align: center;
            padding: 1px;
        }
    </style>

</head>

<!-- LS Awal -->

<body class="antialiased">
    <h3 style="margin: 2px; text-align:center;">DAFTAR NOMINATIF PERJALANAN DINAS</h3>
    <h3 style="margin: 2px; text-align:center;">{{ strtoupper($data->maksud->maksud) }}</h3>
    <h3 style="margin: 2px; text-align:center;">BALAI PENGAWAS OBAT DAN MAKANAN DI BOGOR</h3>
    <br>
    <table>
        <tr style="border: 0px;">
                <td colspan="13" style="border: 0px; width:880px; font-weight: bold; text-align:left">MAK.
                    {{ strtoupper($data->mak) }}</td>
                <td bgcolor="aliceblue" style="border: 1px solid; font-weight: bold;">&nbsp;&nbsp;@if ($data->jenis_tagihan == 'Awal')
                        LS AWAL
                    @else
                        LS RAMPUNG
                    @endif &nbsp;&nbsp;</td>
            </tr>
        <tr style="border: 0px;">
            <td colspan="14" style="border: 0px;">&nbsp;</td>
        </tr>
    </table>
    <table class="nominatif">
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama / NIP</th>
                <th rowspan="2">Pangkat / Gol</th>
                <th rowspan="2">Jabatan</th>
                <th rowspan="2">Kota Tujuan</th>
                <th rowspan="2">Tanggal Berangkat</th>
                <th rowspan="2">Tanggal Kembali</th>
                <th rowspan="2">Lama Perjalanan Dinas</th>
                <th colspan="5">Biaya Perjalanan Dinas</th>
                <th rowspan="2">No Rekening</th>
            </tr>
            <tr>
                <th>Transport</th>
                <th>Penginapan</th>
                <th>Uang Harian</th>
                <th>Uang Representasi</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="14" style="text-align: left; font-weight: bold;">{{ $data->no_bukti }} Tanggal
                    {{ tanggal_local($data->tgl_bukti) }}</td>
            </tr>
            @foreach ($data->nominatif as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="text-align: left; width: 150px;">
                        <div>
                            @if($data->is_internal == 1)
                            {{ $item->pegawai->nama_lengkap }}
                            @else
                            {{ $item->pegawaiEksternal->nama_lengkap }}
                            @endif
                        </div>
                        <div>
                            @if($data->is_internal == 1)
                            NIP. {{ $item->pegawai->nip_baru }}
                            @else
                            {{ $item->pegawaiEksternal->nip_baru }}
                            @endif
                        </div>
                    </td>
                    <td>
                        <div>
                            @if($data->is_internal == 1)
                            {{ $item->pegawai->golongan->nama_golongan }}
                            @else
                            {{ $item->pegawaiEksternal->golongan->nama_golongan }}
                            @endif
                        </div>
                        <div>
                            @if($data->is_internal == 1)
                            {{ $item->pegawai->golongan->pangkat }}
                            @else
                            {{ $item->pegawaiEksternal->golongan->pangkat }}
                            @endif
                        </div>
                    </td>
                    <td style="text-align: left;">
                        @if($data->is_internal == 1)
                        {{ $item->pegawai->jabatan->nama_jabatan }}
                        @else
                        {{ $item->pegawaiEksternal->jabatan->nama_jabatan }}
                        @endif
                    </td>
                    <td>{{ $item->nominatif->city->name }}
                        @if ($data->city_id2 != null)
                            dan {{ $item->nominatif->city2->name }}
                        @endif
                    </td>
                    <td>{{ tanggal_local($item->nominatif->tgl_berangkat) }}</td>
                    <td>{{ tanggal_local($item->nominatif->tgl_kembali) }}</td>
                    <td>{{ $item->nominatif->lama_tugas }} hari</td>
                    <td>
                        @foreach ($item->biayaTransport as $transport)
                            {{ format_uang($transport->total) }}
                        @endforeach
                    </td>
                    <td>
                        @foreach ($item->biayaPenginapan as $penginapan)
                            {{ format_uang($penginapan->total) }}
                        @endforeach
                    </td>
                    <td>
                        @foreach ($item->biayaUangHarian as $uang_harian)
                            {{ format_uang($uang_harian->total) }}
                        @endforeach
                    </td>
                    <td>
                        @foreach ($item->biayaRepresentatif as $representatif)
                            {{ format_uang($representatif->total) }}
                        @endforeach
                    </td>
                    <td>
                        @php
                            $total = $transport->total + $penginapan->total + $uang_harian->total;
                        @endphp
                        {{ format_uang($total) }}
                    </td>
                    <td style="text-align: left;">
                        @if ($item->rek_bendahara == 0)
                            <div>{{ $item->pegawai->rekening }}</div>
                            <div>{{ $item->pegawai->bank }}</div>
                        @else
                            <div>Rekening Bendahara</div>
                            <div></div>
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr style="font-weight:bold;">
                <td colspan="8">Total</td>
                <td>{{ format_uang($total_transport) }}</td>
                <td>{{ format_uang($total_penginapan) }}</td>
                <td>{{ format_uang($total_uang_harian) }}</td>
                <td>{{ format_uang($total_representatif) }}</td>
                <td>{{ format_uang($total_nominatif) }}</td>
                <td>&nbsp;</td>
            </tr>
        </tbody>
    </table>
    
    <br />
    <!-- Penanggung jawab -->
    <table>
        <tr>
            <td style="width:10px;">&nbsp;</td>
            <td style="width:200px;">&nbsp;</td>
            <td style="width:500px;">&nbsp;</td>
            <td style="width:200px;">Bogor, {{ tanggal_local($data->tgl_kembali) }}</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>Menyetujui</td>
            <td>&nbsp;</td>
            <td>Mengetahui</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>Pejabat Pembuat Komitmen</td>
            <td>&nbsp;</td>
            <td>Penanggungjawab Kegiatan</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>
                @if ($data->ppk_id == null)
                    ......................................
                @else
                    {{ $data->ppk->name }}
                @endif
            </td>
            <td>&nbsp;</td>
            <td colspan="12">{{ $data->penanggungjawab->name }}</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>
                @if ($data->ppk_id == null)
                    NIP. ..............................
                @else
                    NIP. {{ $data->ppk->nip }}
                @endif
            </td>
            <td>&nbsp;</td>
            <td colspan="12">NIP. {{ $data->penanggungjawab->nip }}</td>
        </tr>
    </table>
</body>

</html>
