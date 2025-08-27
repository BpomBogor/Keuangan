<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Master\Pegawai;
use App\Models\Surtug\Dasar;
use App\Models\Surtug\KontenDasar;
use App\Models\Surtug\KontenMenimbang;
use App\Models\Surtug\Menimbang;
use App\Models\Surtug\Penginapan;
use App\Models\Surtug\Representatif;
use App\Models\Surtug\Surtug;
use App\Models\Surtug\SurtugItem;
use App\Models\Surtug\Transport;
use App\Models\Surtug\UangHarian;
use App\Models\Transaction\Transaction;
use DOMDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Shared\Html;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use PhpOffice\PhpWord\SimpleType\TextAlignment;
use PhpOffice\PhpWord\Writer\Word2007;

class SurtugController extends Controller
{
    public function index()
    {
        $data = Transaction::with('user.name','pegawai','penandatangan','maksud','nominatif.pegawai','nominatif.pegawai.jabatan','nominatif.pegawai.poksi','country','state','city','user.poksi')
                            ->where('jenis','LS')->whereIn('jenis_tagihan',['Awal','Rampung'])
                            ->latest()->paginate(5);

        return response()->json([
            'success' => true,
            'message' => 'List Surat Tugas',
            'data' => $data
        ],200);
    }

}
