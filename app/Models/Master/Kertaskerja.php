<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kertaskerja extends Model
{
    use HasFactory;

    protected $table = 'kertas_kerja';
    protected $guarded = [];

    public function getKodeAnggaranAttribute()
    {
        // Cek panjang kode_suboutput
        $kodeSuboutput = $this->kode_suboutput;
        if (strlen($kodeSuboutput) === 1) {
            $kodeSuboutput = sprintf('%03d', $this->kode_suboutput);
        } elseif (strlen($kodeSuboutput) >= 3) {
            // tampilkan apa adanya
            $kodeSuboutput = $this->kode_suboutput;
        }

        return $this->kode_kegiatan . '.' .
            $this->kode_output . '.' .
            $kodeSuboutput . '.' .
            sprintf('%03d', $this->kode_komponen) . '.' .
            sprintf('%02s', $this->kode_subkomponen) . '.' .
            $this->kode_akun . '.' .
            sprintf('%06d', $this->cons_item) . '.' .
            $this->uraian_item;
    }

    public function getKodeMakAttribute()
    {
        // Cek panjang kode_suboutput
        $kodeSuboutput = $this->kode_suboutput;
        if (strlen($kodeSuboutput) === 1) {
            $kodeSuboutput = sprintf('%03d', $this->kode_suboutput);
        } elseif (strlen($kodeSuboutput) >= 3) {
            // tampilkan apa adanya
            $kodeSuboutput = $this->kode_suboutput;
        }
        
        return $this->kode_kegiatan . '.' .
               $this->kode_output . '.' .
               $kodeSuboutput . '.' .
               sprintf('%03d', $this->kode_komponen) . '.' .
               sprintf('%02s', $this->kode_subkomponen) . '.' .
               $this->kode_akun;
    }
    public function getDetailAkunAttribute()
    {
        return sprintf('%06d', $this->cons_item) . '.' .
               $this->uraian_item;

    }
}

