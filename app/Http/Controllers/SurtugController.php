<?php

namespace App\Http\Controllers;

use App\Models\Surtug\Surtug;
use App\Models\Transaction\Transaction;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpWord\DOMDocument;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Writer\Word2007;

class SurtugController extends Controller
{
    public function cetak($id)
    {
        $tgl_cetak = now();
        $data = Transaction::find($id);
        $phpWord = new PhpWord;
        $phpWord->setDefaultFontSize(12);
        $phpWord->setDefaultFontName('Bookman Old Style');
        $phpWord->addTitleStyle(1, ['size' => 12, 'font' => 'Bookman Old Style'], ['alignment' => 'center', 'lineHeight' => 1]);
        $section = $phpWord->addSection(['orientation' => 'portrait']);
        // $fontStyle = new Font;
        // $fontStyle->setName('Bookman Old Style');
        // $fontStyle->setSize(12);
        // $section->addTitleStyle(1, ['size'=>14, 'font'=>'Bookman Old Style'], ['alignment'=>'center','lineHeight'=>2]);
        $section->addTitle('SURAT TUGAS', 1);
        $section->addTitle('NOMOR :', 1);
        $sectionStyle = $section->getStyle();
        $sectionStyle->setMarginTop(Converter::cmToTwip(5));
        $sectionStyle->setMarginLeft(Converter::cmToTwip(2));
        $sectionStyle->setMarginRight(Converter::cmToTwip(2));

        $headerStyle = [
            'marginTop' => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(0),
            'marginLeft' => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(0),
            'wrappingStyle' => 'behind',
            'width' => 600,
            'height' => 100,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT,
            'layout' => \PhpOffice\PhpWord\Style\Table::LAYOUT_FIXED,
            'posHorizontalRel' => 'margin',
            'posVerticalRel' => 'line',
            'positioning' => 'absolute',
        ];
        $header = $section->addHeader();
        $header->addImage(asset('/img/header-bandung.png'), $headerStyle);

        $header = $phpWord->addSection([
            'marginLeft' => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(0),
            'marginTop' => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(0),
            // "headerHeight" => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(0),
            // "footerHeight" => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(0),
        ]);

        $footer = $section->addFooter();
        $footer->addImage(asset('/img/footer-bandung.png'), [
            'marginBottom' => 0,
            'marginLeft' => 0,
            'wrappingStyle' => 'behind',
            'width' => 500,
            'height' => 100,
            'posHorizontalRel' => 'margin',
            'posVerticalRel' => 'line',
            'positioning' => 'absolute',
        ]);

        $fancyTableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'alignment' => \PhpOffice\PhpWord\SimpleType\JcTable::CENTER,
            'layout' => \PhpOffice\PhpWord\Style\Table::LAYOUT_FIXED,
        ];

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(5000)->addText('Agar yang bersangkutan melaksanakan tugas dengan baik dan penuh tanggung jawab.');
        $table->addRow();
        $table->addCell(5000);
        $table = $section->addTable($fancyTableStyle);
        $table->addRow();
        $table->addCell(2000)->addText('Menimbang');
        $table->addCell(100)->addText(':');
        // foreach ($data->kontenMenimbang as $key => $item) {

        //     $table->addCell(500)->addText(chr(97 + ($key++)));
        //     $table->addCell(5000)->addText($item->menimbang->menimbang, [
        //         'lineHeight' => 1,
        //         'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::JUSTIFY,
        //     ]);
        // }

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(1500);

        $table = $section->addTable();
        // foreach ($data->kontenDasar as $key => $item) {
        //     $table->addRow();
        //     $table->addCell(1500)->addText('Dasar');
        //     $table->addCell(100)->addText(':');
        //     $table->addCell(100)->addText($key + 1);
        //     $table->addCell(4000, $item)->addText($item->dasar->dasar, ['lineHeight' => 1.5]);
        // }
        $table = $section->addTable();
        $table->addRow();
        $table->addCell(5500);

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(5500)->addText('Memberi Perintah', null, ['align' => 'center']);

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(5500);

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(1500)->addText('Kepada');
        $table->addCell(100)->addText(':');
        $table->addCell(5500)->addText('Daftar Terlampir');

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(5500);

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(1500)->addText('Untuk');
        $table->addCell(100)->addText(':');
        $table->addCell(100)->addText('1.');
        $table->addCell(4000)->addText(ucfirst($data->maksud->maksud . ' di ' . $data->city->name . ' dan ' . $data->city2->name . ';'), ['lineHeight' => 1.5]);
        $table->addRow();
        $table->addCell(1500)->addText('');
        $table->addCell(100)->addText('');
        $table->addCell(100)->addText('2.');
        $table->addCell(4000)->addText('Melaksanakan tugas tersebut dengan seksama dan penuh tanggung jawab serta melaporkan hasil kegiatan kepada Kepala Balai Besar Pengawas Obat dan Makanan di Bandung;', ['lineHeight' => 1.5]);
        $table->addRow();
        $table->addCell(1500)->addText('');
        $table->addCell(100)->addText('');
        $table->addCell(100)->addText('3.');
        $table->addCell(4000)->addText('Biaya yang dikeluarkan atas kegiatan ini dibebankan pada anggaran DIPA Balai Besar POM di Bandung SP-DIPA 063.01.2.432753/' . date('Y') . ' MAK: ' . $data->mak . ' Tahun Anggaran ' . date('Y') . ';', ['lineHeight' => 1.5]);
        $table->addRow();
        $table->addCell(1500)->addText('');
        $table->addCell(100)->addText('');
        $table->addCell(100)->addText('4.');
        $table->addCell(4000)->addText('Surat tugas ini berlaku pada tanggal ' . tanggal_local($data->tgl_berangkat) . ' - ' . tanggal_local($data->tgl_kembali) . '.', ['lineHeight' => 1.5]);

        $table = $section->addTable();
        $table->addRow();
        $table->addCell(5500);
        $table->addRow();
        $table->addCell(5000);
        $table->addRow();
        $table->addCell(3000)->addText('');
        $table->addCell(2500)->addText('Bandung, ' . tanggal_local($data->tgl_st), ['lineHeight' => 1.5]);
        $table->addRow();
        $table->addCell(3000)->addText('');
        $table->addCell(2500)->addText($data->penandatangan->jabatan, ['lineHeight' => 1.5]);
        $table->addRow();
        $table->addCell(3000)->addText('');
        $table->addCell(2500)->addText('${ttd_pengirim}', ['lineHeight' => 1.5]);
        $table->addRow();
        $table->addCell(3000)->addText('');
        $table->addCell(2500)->addText($data->penandatangan->name, ['lineHeight' => 1.5]);
        $table->addRow();
        $table->addCell(3000)->addText('');
        $table->addCell(2500)->addText('');

        $table = $section->addTable(['borderSize' => 3]);
        $table->addRow();
        $table->addCell(1000)->addText('No');
        $table->addCell(1000)->addText('Nama');
        $table->addCell(1000)->addText('NIP');
        $table->addCell(1000)->addText('Pangkat/Golongan');
        $table->addCell(1000)->addText('Jabatan');

        foreach ($data->nominatif as $key => $item) {
            $table->addRow();
            $table->addCell()->addText($key + 1);
            $table->addCell()->addText($item->pegawai->nama_lengkap);
            $table->addCell()->addText($item->pegawai->nip_baru);
            $table->addCell()->addText($item->pegawai->golongan->nama_golongan);
            $table->addCell()->addText($item->pegawai->jabatan->nama_jabatan);
        }

        $footer = $section->addFooter();
        $footer->addImage(asset('/img/footer-st.png'), [
            'wrappingStyle' => 'behind',
            'width' => 700,
            'height' => 80,
            'positioning' => 'absolute',
        ]);

        $writer = new Word2007($phpWord);
        $file_name = strtotime(date('Y-m-d')) . 'st.docx';
        header("Content-type: application/vnd.ms-word");
        header("Content-Disposition: attachment;Filename=".rand().".doc"); 
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
    
    public function wordExport($id)
    {
        $data = Surtug::all()->find($id);
    
        $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('assets/format-st.docx');
    
        $no_bukti = $doc->no_bukti;
        $tgl_bukti = $doc->tgl_bukti;
    
        $templateProcessor->setValue('no_bukti', $no_bukti);
        $templateProcessor->setValue('tgl_bukti', $tgl_bukti);
    
        $fileName = $no_bukti;
        $templateProcessor->saveAs($fileName . '.docx');
        return response()->download($fileName . '.docx')->deleteFileAfterSend(true);
    }

    public function doc($id)
    {
        $data = Surtug::all()->find($id);
        $phpWord = new \PhpOffice\PhpWord\PhpWord();

        $section = $phpWord->addSection(
            [
                'paperSize' => 'A4',
                'orientation' => 'portrait',
                'marginLeft' => 0,
                'marginRight' => 0,
                'marginTop' => -1,
                'marginBottom' => -1,
            ]
        );

        $header = $section->addHeader();
        $header->addImage(asset('/img/header_bogor.png'), [
            'marginTop' => -1,
            'width' => 600,
            'height' => 120,
        ]);

        $footer = $section->addFooter();
        $footer->addImage(asset('/img/footer_bogor.png'), [
            'marginBottom' => -1,
            'width' => 600,
            'height' => 120,
        ]);

        $writer = new Word2007($phpWord);
        $file_name = strtotime(date('Y-m-d')) . 'st.docx';
        header('Content-Type: application/msword');
        header('Content-Disposition: attachment; Filename=' . $file_name);
        header('Cache-Control: max-age=0');

        $writer->save('php://output');

        //        $tgl_cetak = now();
        //        $data = Surtug::all()->find($id);
        //
        //        $phpWord = new PhpWord;
        //        $phpWord->setDefaultFontSize(12);
        //        $phpWord->setDefaultFontName('Bookman Old Style');
        //        $phpWord->addTitleStyle(1, ['size' => 12, 'font' => 'Bookman Old Style'], ['alignment' => 'center', 'lineHeight' => 1]);
        //        $section = $phpWord->addSection(['orientation' => 'portrait']);
        //
        //        //        $data = Transaction::with('nominatif', 'kontenMenimbang', 'kontenDasar')->get();
        //        $view_content = view('form.internal.st', compact('tgl_cetak', 'data'))->render();
        //
        //        $dom = new DOMDocument;
        //        $dom->loadHTML($view_content);
        //        $dom->saveHTML();
        //
        //        $phpWord = new PhpWord;
        //        //        $section = $phpWord->addSection();
        //        \Html::addHtml($phpWord->addSection(), $dom->saveHTML(), true);
        //        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        //        $objWriter->save('doc_index_' . \Carbon::now()->format('d-m-y h-i') . '.docx');
        //
        //        $fileName = "st_{$tgl_cetak}.docx";
        //        $headers = [
        //            'Content-Type' => 'application/vnd.ms-word',
        //            'Content-Disposition' => 'attachment; Filename=' . $fileName,
        //            'Cache-Control' => 'max-age=0',
        //        ];
        //        //        $headers = [
        //        //            'Content-type' => 'application/vnd.ms-word',
        //        //            'Content-Disposition' => 'attachment; Filename=' . $fileName,
        //        //            'Pragma' => 'no-cache',
        //        //            'Expires' => 0,
        //        //        ];
        //
        //        //        return Response::make(view('form.internal.st'), 200, $headers);
        //        return Response::make($view_content, 200, $headers);
    }

    public function print($id)
    {
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('assets/format-st.docx');

        $templateProcessor->setValues(
            [
                'no_st' => 'TU.123',
                'nama' => 'Yadi Cahyadi',
                'nip' => '198403062007121001',
            ]
        );

        // $templateProcessor->setImageValue(
        //     ''
        //     [
        //         'path' => '{{ asset("img/logo-M.png") }}',
        //         'width' => 100,
        //         'height' => 100,
        //         'ratio' => false
        //     ]
        // );

        // $pathToSave = asset('storage/ST.docx');
        // $templateProcessor->saveAs($pathToSave);

        // header('Content-Description: File Transfer');
        // header('Content-Disposition: attachment; filename=ST.docx');
        // header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        // readfile($pathToSave);

        $writer = new Word2007($phpWord);
        $file_name = strtotime(date('Y-m-d')) . 'st.docx';
        header('Content-Type: application/msword');
        header('Content-Disposition: attachment; Filename=' . $file_name);
        header('Cache-Control: max-age=0');

        $writer->save('php://output');

    }
}
