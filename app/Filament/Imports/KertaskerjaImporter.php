<?php

namespace App\Filament\Imports;

use App\Models\Master\Kertaskerja;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;


class KertaskerjaImporter extends Importer
{
    protected static ?string $model = Kertaskerja::class;
    public static function getColumns(): array
    {
        return [
            ImportColumn::make('kdsatker')
                ->label('Kode Satker')
                ->requiredMapping()
                ->example('432753'),
            ImportColumn::make('kode_program')
                ->label('Kode Program')
                ->requiredMapping()
                ->example('DR'),
            ImportColumn::make('kode_kegiatan')
                ->label('Kode Kegiatan')
                ->requiredMapping()
                ->example('3165'),
            ImportColumn::make('kode_output')
                ->label('Kode Output')
                ->requiredMapping()
                ->example('AEA'),
            ImportColumn::make('kdib')
                ->label('KDIB')
                ->requiredMapping(),
            ImportColumn::make('volume_output')
                ->label('Volume Output')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('kode_suboutput')
                ->label('Kode Sub Output')
                ->requiredMapping(),
            ImportColumn::make('volume_suboutput')
                ->label('Volume Sub Output')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('kode_komponen')
                ->label('Kode Komponen')
                ->requiredMapping(),
            ImportColumn::make('kode_subkomponen')
                ->label('Kode Sub Komponen')
                ->requiredMapping(),
            ImportColumn::make('kode_subkomponen')
                ->label('Kode Sub Komponen')
                ->requiredMapping(),
            ImportColumn::make('uraian_subkomponen')
                ->label('Uraian Sub Komponen')
                ->requiredMapping(),
            ImportColumn::make('kode_akun')
                ->label('Kode Akun')
                ->requiredMapping(),
            ImportColumn::make('kode_jenis_beban')
                ->label('Kode Jenis Beban')
                ->requiredMapping(),
            ImportColumn::make('kode_cara_tarik')
                ->label('Kode Cara Tarik'),
            ImportColumn::make('kode_jenis_bantuan')
                ->label('Kode Jenis Bantuan'),
            ImportColumn::make('kode_register')
                ->label('Kode Register')
                ->requiredMapping(),
            ImportColumn::make('header1')
                ->label('Header 1')
                ->requiredMapping(),
            ImportColumn::make('header1')
                ->label('Header 1')
                ->requiredMapping(),
            ImportColumn::make('header2')
                ->label('Header 2')
                ->requiredMapping(),
            ImportColumn::make('kode_item')
                ->label('Kode Item')
                ->requiredMapping(),
            ImportColumn::make('nomor_item')
                ->label('Nomor Item')
                ->requiredMapping(),
            ImportColumn::make('cons_item')
                ->label('Cons Item')
                ->requiredMapping(),
            ImportColumn::make('uraian_item')
                ->label('Uraian Item')
                ->requiredMapping(),
            ImportColumn::make('sumber_dana')
                ->label('Sumber Dana')
                ->requiredMapping(),
            ImportColumn::make('vol_keg_1')
                ->label('Volume Kegiatan 1')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('sat_keg_1')
                ->label('Satuan Kegiatan 1')
                ->requiredMapping(),
            ImportColumn::make('vol_keg_2')
                ->label('Volume Kegiatan 2')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('sat_keg_2')
                ->label('Satuan Kegiatan 2')
                ->requiredMapping(),
            ImportColumn::make('vol_keg_3')
                ->label('Volume Kegiatan 3')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('sat_keg_3')
                ->label('Satuan Kegiatan 3')
                ->requiredMapping(),
            ImportColumn::make('vol_keg_4')
                ->label('Volume Kegiatan 4')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('sat_keg_4')
                ->label('Satuan Kegiatan 4')
                ->requiredMapping(),
            ImportColumn::make('volkeg')
                ->label('Volume Kegiatan')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('satkeg')
                ->label('Satuan Kegiatan')
                ->requiredMapping(),
            ImportColumn::make('hargasat')
                ->label('Harga Satuan')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('total')
                ->label('Harga Total')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('kode_blokir')
                ->label('Kode Blokir')
                ->requiredMapping(),
            ImportColumn::make('nilai_blokir')
                ->label('Nilai Blokir')
                ->requiredMapping(),
            ImportColumn::make('kode_sts_history')
                ->label('Kode Status History')
                ->requiredMapping(),
            ImportColumn::make('pok_nilai_1')
                ->label('POK Nilai 1')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_2')
                ->label('POK Nilai 2')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_3')
                ->label('POK Nilai 3')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_4')
                ->label('POK Nilai 4')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_5')
                ->label('POK Nilai 5')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_6')
                ->label('POK Nilai 6')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_7')
                ->label('POK Nilai 7')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_8')
                ->label('POK Nilai 8')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_9')
                ->label('POK Nilai 9')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_10')
                ->label('POK Nilai 10')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_11')
                ->label('POK Nilai 11')
                ->requiredMapping()
                ->numeric(),
            ImportColumn::make('pok_nilai_12')
                ->label('POK Nilai 12')
                ->requiredMapping()
                ->numeric(),
        ];
    }

    public function resolveRecord(): ?Kertaskerja
    {
        return new Kertaskerja();
    }

    public function getJobBatchName(): ?string
    {
        return 'kertas_kerja-import';
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Kertas kerja sukses diunggah ' . number_format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' terunggah.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' gagal unggah.';
        }

        return $body; 
    }

}
