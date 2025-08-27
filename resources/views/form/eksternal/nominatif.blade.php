<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Nominatif</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            font-size: 10px;
        }

        p {
            margin-bottom: -13px
        }

        span {
            font-weight: bold;
        }

        .nominatif {
            border: 1px solid #050505;
            border-collapse: collapse;
            padding: 5px;
        }

        .nominatif th {
            border: 1px solid #050505;
            padding: 5px;
            background: #A39F9F;
        }

        .nominatif td {
            border: 1px solid #050505;
            text-align: center;
            padding: 5px;
        }
    </style>

</head>

<body class="antialiased">
    <h3 style="margin: 2px; text-align:center;">DAFTAR NOMINATIF PERJALANAN DINAS</h3>
    <h3 style="margin: 2px; text-align:center;">{{ strtoupper($data->maksud->maksud) }}</h3>
    <h3 style="margin: 2px; text-align:center;">BALAI BESAR PENGAWAS OBAT DAN MAKANAN DI BANDUNG</h3>
    <br>
    <div style="display: flex;"><h3 style="margin: 2px; text-align:left;">MAK. {{ strtoupper($data->mak) }}</h3><h3 style="margin: 2px; text-align:right;">LS RAMPUNG</h3></div>
    
    <br>
    <table class="nominatif">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pegawai</th>
                <th>Golongan</th>
                <th>Jabatan</th>
                <th>Tanggal Berangkat</th>
                <th>Tanggal Kembali</th>
                <th>Kota Tujuan</th>
                <th>Lama Tugas</th>
                <th>Transport</th>
                <th>Penginapan</th>
                <th>Uang Harian</th>
                <th>Uang Representatif</th>
                <th>Jumlah</th>
                <th>No Rekening</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="14" style="text-align: left; font-weight: bold;">{{ $data->no_st }} Tanggal {{ tanggal_local($data->tgl_st) }}</td>
            </tr>
            @php $total = $jumlah_transport + $jumlah_penginapan + $jumlah_uang_harian + $jumlah_representatif; @endphp

            @foreach ($data->nominatif as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="text-align: left; width: 150px;">
                        <div>{{ $item->pegawaiEksternal->nama_lengkap }}</div>
                        <div>@if($item->pegawaiEksternal->nip_baru == NULL) @else NIP. {{ $item->pegawaiEksternal->nip_baru }}@endif</div>
                    </td>
                    <td>@if($item->pegawaiEksternal->golongan_id == NULL) @else {{ $item->pegawaiEksternal->golongan->nama_golongan }}@endif</td>
                    <td style="text-align: left;">{{ $item->pegawaiEksternal->jabatan->nama_jabatan }}</td>
                    <td>{{ tanggal_local($item->nominatif->tgl_berangkat) }}</td>
                    <td>{{ tanggal_local($item->nominatif->tgl_kembali) }}</td>
                    <td>{{ $item->nominatif->city->name }}@if($data->city_id2 != NULL) dan {{ $item->nominatif->city2->name }}@endif</td>
                    <td>{{ $item->nominatif->lama_tugas }} hari</td>
                    <td>
                        @foreach ($item->biayaTransport as $transport)
                            {{ format_uang($transport->total) }}
                            @php
                                $jumlah_transport += $transport->total;
                            @endphp
                        @endforeach
                    </td>
                    <td>
                        @foreach ($item->biayaPenginapan as $penginapan)
                            {{ format_uang($penginapan->total) }}
                            @php
                                $jumlah_penginapan += $penginapan->total;
                            @endphp
                        @endforeach
                    </td>
                    <td>
                        @foreach ($item->biayaUangHarian as $uang_harian)
                            {{ format_uang($uang_harian->total) }}
                            @php
                                $jumlah_uang_harian += $uang_harian->total;
                            @endphp
                        @endforeach
                    </td>
                    <td>
                        @foreach ($item->biayaRepresentatif as $representatif)
                            {{ format_uang($representatif->total) }}
                            @php
                                $jumlah_representatif += $representatif->total;
                            @endphp
                        @endforeach
                    </td>
                    <td>            
                        {{ format_uang($total) }}
                    </td>
                    <td>
                        <div>{{ $item->pegawaiEksternal->rekening }}</div>
                        <div>{{ $item->pegawaiEksternal->bank }}</div>
                    </td>
                </tr>
            @endforeach
            @php $total = $jumlah_transport + $jumlah_penginapan + $jumlah_uang_harian + $jumlah_representatif; @endphp
            <tr style="font-weight:bold;">
                <td colspan="8">Total</td>
                <td>{{ format_uang($jumlah_transport) }}</td>
                <td>{{ format_uang($jumlah_penginapan) }}</td>
                <td>{{ format_uang($jumlah_uang_harian) }}</td>
                <td>{{ format_uang($jumlah_representatif) }}</td>
                <td>{{ format_uang($total) }}</td>
                <td>&nbsp;</td>
            </tr>
        </tbody>
    </table>
    <br><br>
    <table>
        <tr>
            <td style="width:10px;">&nbsp;</td>
            <td style="width:200px;">&nbsp;</td>
            <td style="width:500px;">&nbsp;</td>
            <td style="width:200px;">Bandung, {{ tanggal_local($data->tgl_st) }}</td>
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
            <td>@if($data->ppk_id == NULL)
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
            <td>@if($data->ppk_id == NULL)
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
