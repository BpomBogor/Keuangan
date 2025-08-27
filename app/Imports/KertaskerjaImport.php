<?php

namespace App\Imports;

use App\Models\Master\Kertaskerja;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class KertaskerjaImport implements ToModel
{
    public function __construct()
    {
        Kertaskerja::truncate();
    }

    // public function collection(Collection $collection)
    // {
    //     //
    // }

    public function model(array $row)
    {
        return new Kertaskerja([
            'kode_program'      => $row[0],
            'kdsatker'          => $row[1],
            'kode_kegiatan'     => $row[2],
            'kode_output'       => $row[3],
            'kdib'              => $row[4],
            'volume_output'     => $row[5],
            'kode_suboutput'    => $row[6],
            'volume_suboutput'  => $row[7],
            'kode_komponen'     => $row[8],
            'kode_subkomponen'  => $row[9],
            'uraian_subkomponen'=> $row[10],
            'kode_akun'         => $row[11],
            'kode_jenis_beban'  => $row[12],
            'kode_cara_tarik'   => $row[13],
            'kode_jenis_bantuan'=> $row[14],
            'kode_register'     => $row[15],
            'header1'           => $row[16],
            'header2'           => $row[17],
            'kode_item'         => $row[18],
            'nomor_item'        => $row[19],
            'cons_item'         => $row[20],
            'uraian_item'       => $row[21],
            'sumber_dana'       => $row[22],
            'vol_keg_1'         => $row[23],
            'sat_keg_1'         => $row[24],
            'vol_keg_2'         => $row[25],
            'sat_keg_2'         => $row[26],
            'vol_keg_3'         => $row[27],
            'sat_keg_3'         => $row[28],
            'vol_keg_4'         => $row[29],
            'sat_keg_4'         => $row[30],
            'volkeg'            => $row[31],
            'satkeg'            => $row[32],
            'hargasat'          => $row[33],
            'total'             => $row[34],
            'kode_blokir'       => $row[35],
            'nilai_blokir'      => $row[36],
            'kode_sts_history'  => $row[37],
            'pok_nilai_1'       => $row[38],
            'pok_nilai_2'       => $row[39],
            'pok_nilai_3'       => $row[40],
            'pok_nilai_4'       => $row[41],
            'pok_nilai_5'       => $row[42],
            'pok_nilai_6'       => $row[43],
            'pok_nilai_7'       => $row[44],
            'pok_nilai_8'       => $row[45],
            'pok_nilai_9'       => $row[46],
            'pok_nilai_10'      => $row[47],
            'pok_nilai_11'      => $row[48],
            'pok_nilai_12'      => $row[49],
        ]);
    }

    public function headings(): array
    {
        return [
            "kode_program",
            "kode_kegiatan",
            "kode_output",
            "kdib",
            "volume_output",
            "kode_suboutput",
            "volume_suboutput",
            "kode_komponen",
            "kode_subkomponen",
            "uraian_subkomponen",
            "kode_akun",
            "kode_jenis_beban",
            "kode_cara_tarik",
            "kode_jenis_bantuan",
            "kode_register",
            "header1",
            "header2",
            "kode_item",
            "nomor_item",
            "cons_item",
            "uraian_item",
            "sumber_dana",
            "vol_keg_1",
            "sat_keg_1",
            "vol_keg_2",
            "sat_keg_2",
            "vol_keg_3",
            "sat_keg_3",
            "vol_keg_4",
            "sat_keg_4",
            "volkeg",
            "satkeg",
            "hargasat",
            "total",
            "kode_blokir",
            "nilai_blokir",
            "kode_sts_history"
        ];
                
    }
}
