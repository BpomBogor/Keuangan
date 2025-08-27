<html>

<head>
<meta http-equiv=Content-Type content="text/html; charset=utf-8">
<meta name=Generator content="Microsoft Word 15 (filtered)">
<style>
<!--
 /* Font Definitions */
 @font-face
	{font-family:"Cambria Math";
	panose-1:2 4 5 3 5 4 6 3 2 4;}
@font-face
	{font-family:Calibri;
	panose-1:2 15 5 2 2 2 4 3 2 4;}
@font-face
	{font-family:"Arial Narrow";
	panose-1:2 11 6 6 2 2 2 3 2 4;}
@font-face
	{font-family:"Bookman Old Style";
	panose-1:2 5 6 4 5 5 5 2 2 4;}
 /* Style Definitions */
 p.MsoNormal, li.MsoNormal, div.MsoNormal
	{margin-top:0in;
	margin-right:0in;
	margin-bottom:10.0pt;
	margin-left:0in;
	line-height:115%;
	font-size:11.0pt;
	font-family:"Calibri",sans-serif;}
p.MsoHeader, li.MsoHeader, div.MsoHeader
	{mso-style-link:"Header Char";
	margin:0in;
	font-size:11.0pt;
	font-family:"Calibri",sans-serif;}
p.MsoFooter, li.MsoFooter, div.MsoFooter
	{mso-style-link:"Footer Char";
	margin:0in;
	font-size:11.0pt;
	font-family:"Calibri",sans-serif;}
span.HeaderChar
	{mso-style-name:"Header Char";
	mso-style-link:Header;}
span.FooterChar
	{mso-style-name:"Footer Char";
	mso-style-link:Footer;}
.MsoChpDefault
	{font-size:10.0pt;
	font-family:"Calibri",sans-serif;}
 /* Page Definitions */
 @page WordSection1
	{size:612.1pt 936.1pt;
	margin:1.0in 59.25pt 25.0pt 85.05pt;}
div.WordSection1
	{page:WordSection1;}
@page WordSection2
	{size:8.5in 11.0in;
	margin:1.0in 1.0in 1.0in 1.0in;}
div.WordSection2
	{page:WordSection2;}
-->
</style>

</head>

<body lang=EN-US style='word-wrap:break-word'>

<div class=WordSection1>
<img src="{{ asset('img/header-st.jpg') }}" style="padding: 0; margin-left: 0; margin-top: 0; display: flex; justify-content: center; align-items: center; height: auto; width: 750px;" alt="">
<p class=MsoNormal align=center style='margin-top:0in;margin-right:14.15pt;
margin-bottom:0in;margin-left:0in;text-align:center;line-height:normal'><span
lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<p class=MsoNormal align=center style='margin-top:0in;margin-right:14.15pt;
margin-bottom:0in;margin-left:0in;text-align:center;line-height:normal'><span
style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>SURAT TUGAS</span></p>

<p class=MsoNormal align=center style='margin-top:0in;margin-right:14.15pt;
margin-bottom:0in;margin-left:0in;text-align:center;line-height:normal'><span
style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Nomor :
{{ $data->no_st }}</span></p>

<p class=MsoNormal align=center style='margin-top:0in;margin-right:14.15pt;
margin-bottom:0in;margin-left:0in;text-align:center;line-height:normal'><span
lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<p class=MsoNormal align=center style='margin-top:0in;margin-right:14.15pt;
margin-bottom:0in;margin-left:0in;text-align:center;line-height:normal'><span
lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<p class=MsoNormal align=center style='margin-top:0in;margin-right:14.15pt;
margin-bottom:0in;margin-left:0in;text-align:center;line-height:normal'><span
lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<table class=MsoTableGrid border=0 cellspacing=0 cellpadding=0 align=left
 width=621 style='width:466.1pt;border-collapse:collapse;border:none;
 margin-left:6.75pt;margin-right:6.75pt'>
 @foreach ($data->kontenMenimbang as $item)

 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Menimbang</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>:</span></p>
  </td>
  <td width=38 valign=top style='width:28.3pt;padding:0in 5.4pt 0in 5.4pt'>
    <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
    normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ chr(96+ $loop->iteration) }}.</span></p>
  </td>
  <td width=454 valign=top style='width:340.2pt;padding:0in 5.4pt 0in 5.4pt'>
    <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
    normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $item->menimbang }};</span></p>
  </td>
 </tr>
 @endforeach

 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=38 valign=top style='width:28.3pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=454 valign=top style='width:340.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
 </tr>

@foreach ($data->kontenDasar as $item)
 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Dasar</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>:</span></p>
  </td>

  <td width=38 valign=top style='width:28.3pt;padding:0in 5.4pt 0in 5.4pt'>
    <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
    normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $loop->iteration }}.</span></p>
  </td>

  <td width=454 valign=top style='width:340.2pt;padding:0in 5.4pt 0in 5.4pt'>
    <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
    normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $item->dasar }};</span></p>
  </td>
 </tr>
 @endforeach

 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=38 valign=top style='width:28.3pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=454 valign=top style='width:340.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=16 valign=top style='width:11.8pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=16 valign=top style='width:11.8pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=590 colspan=4 valign=top style='width:442.5pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Memberi
  Perintah</span></p>
  </td>
 </tr>
 <tr>
  <td width=16 valign=top style='width:11.8pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=16 valign=top style='width:11.8pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=590 colspan=4 valign=top style='width:442.5pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Kepada</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>:</span></p>
  </td>
  <td width=491 colspan=2 valign=top style='width:368.5pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Daftar
  Terlampir</span></p>
  </td>
 </tr>
 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=491 colspan=2 valign=top style='width:368.5pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
 </tr>
 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Untuk</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>:</span></p>
  </td>
  <td width=38 valign=top style='width:28.3pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>1.</span></p>
  </td>
  <td width=454 valign=top style='width:340.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $data->maksud->maksud }} di {{ $data->city->name }};</span></p>
  </td>
 </tr>
 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=38 valign=top style='width:28.3pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>2.</span></p>
  </td>
  <td width=454 valign=top style='width:340.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Melaksanakan
  tugas tersebut dengan seksama dan penuh tanggung jawab serta melaporkan hasil
  kegiatan kepada Kepala Balai Besar Pengawas Obat dan Makanan di Bandung;</span></p>
  </td>
 </tr>
 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=38 valign=top style='width:28.3pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>3.</span></p>
  </td>
  <td width=454 valign=top style='width:340.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Biaya
  yang dikeluarkan atas kegiatan ini dibebankan pada anggaran DIPA Balai Besar
  POM di Bandung SP-DIPA 063.01.2.432753/2023 Tahun Anggaran 2023;</span></p>
  </td>
 </tr>
 <tr>
  <td width=111 colspan=3 valign=top style='width:83.4pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=19 valign=top style='width:14.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>
  </td>
  <td width=38 valign=top style='width:28.3pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>4.</span></p>
  </td>
  <td width=454 valign=top style='width:340.2pt;padding:0in 5.4pt 0in 5.4pt'>
  <p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
  normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Surat
  tugas ini berlaku pada tanggal 10 Juli 2023.</span></p>
  </td>
 </tr>
 <tr height=0>
  <td width=16 style='border:none'></td>
  <td width=16 style='border:none'></td>
  <td width=80 style='border:none'></td>
  <td width=20 style='border:none'></td>
  <td width=38 style='border:none'></td>
  <td width=453 style='border:none'></td>
 </tr>
</table>

<p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Agar
yang bersangkutan melaksanakan tugas dengan baik dan penuh tanggung jawab.</span></p>

<p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
normal'><span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>                                                   </span></p>

<p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
normal'><span lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-align:justify;line-height:normal'><span
style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Bandung, {{ tanggal_local($data->tgl_st) }}</span></p>

<p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
normal'><span lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-align:justify;@if($data->penandatangan->is_plh == 1)text-indent:-28.35pt@else @endif;line-height:normal'><span
lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>@if($data->penandatangan->is_plh == 1)Plt. @else @endif
Kepala Balai Besar Pengawas Obat dan Makanan di Bandung,</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-align:justify;line-height:normal'><span
style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>${ttd_pengirim}</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-align:justify;line-height:normal'><span lang=IN
style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $data->penandatangan->name }}</span></p>

<p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span lang=IN
style='font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

</div>

<span lang=IN style='font-size:11.0pt;font-family:"Bookman Old Style",serif'><br
clear=all style='page-break-before:always'>
</span>

<div class=WordSection2>

<p class=MsoNormal align=center style='margin-bottom:0in;text-align:center'><span
style='font-size:12.0pt;line-height:115%;font-family:"Bookman Old Style",serif'>-2-</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:200.3pt'><span style='font-size:12.0pt;line-height:115%;font-family:
"Bookman Old Style",serif'>Lampiran </span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:200.3pt'><span lang=IN style='font-size:12.0pt;line-height:115%;
font-family:"Bookman Old Style",serif'>Surat Tugas </span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:200.3pt'><span lang=IN style='font-size:12.0pt;line-height:115%;
font-family:"Bookman Old Style",serif'>Nomor  : {{ $data->no_st }}</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:200.3pt'><span lang=IN style='font-size:12.0pt;line-height:115%;
font-family:"Bookman Old Style",serif'>Tanggal  : {{ tanggal_local($data->tgl_st) }}</span></p>

<p class=MsoNormal style='margin-left:184.3pt;line-height:150%'><span lang=IN
style='font-size:12.0pt;line-height:150%;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<p class=MsoNormal align=center style='text-align:center;line-height:150%'><span
lang=IN style='font-size:12.0pt;line-height:150%;font-family:"Bookman Old Style",serif'>DAFTAR
PEJABAT/PEGAWAI YANG DITUGASKAN</span></p>

<table class=MsoNormalTable border=1 cellspacing=0 cellpadding=0 width=667 style='width:500.0pt;border-collapse:collapse;border:none'>
 <tr>
  <td width=39 style='width:29.3pt;border:solid black 1.0pt;background:#F2F2F2;padding:0in 0in 0in 0in'>
    <p class=MsoNormal align=center style='text-align:center;line-height:150%'><span style='font-size:12.0pt;line-height:150%;font-family:"Bookman Old Style",serif'>No</span></p>
  </td>
  <td width=203 style='width:152.5pt;border:solid black 1.0pt;border-left:none; background:#F2F2F2;padding:0in 0in 0in 0in'>
    <p class=MsoNormal align=center style='text-align:center;line-height:150%'><span style='font-size:12.0pt;line-height:150%;font-family:"Bookman Old Style",serif; color:black'>Nama</span></p>
  </td>
  <td width=120 style='width:90.25pt;border:solid black 1.0pt;border-left:none; background:#F2F2F2;padding:0in 0in 0in 0in'>
    <p class=MsoNormal align=center style='text-align:center;line-height:150%'><span style='font-size:12.0pt;line-height:150%;font-family:"Bookman Old Style",serif; color:black'>NIP</span></p>
  </td>
  <td width=121 style='width:90.5pt;border:solid black 1.0pt;border-left:none; background:#F2F2F2;padding:0in 0in 0in 0in'>
    <p class=MsoNormal align=center style='text-align:center;line-height:150%'><span style='font-size:12.0pt;line-height:150%;font-family:"Bookman Old Style",serif; color:black'>Pangkat/Golongan</span></p>
  </td>
  <td width=187 style='width:140.0pt;border:solid black 1.0pt;border-left:none; background:#F2F2F2;padding:0in 0in 0in 0in'>
    <p class=MsoNormal align=center style='text-align:center;line-height:150%'><span style='font-size:12.0pt;line-height:150%;font-family:"Bookman Old Style",serif; color:black'>Jabatan</span></p>
  </td>
 </tr>
@foreach ($data->nominatif as $item)
 <tr>
  <td width=39 valign=top style='width:29.3pt;border:solid black 1.0pt; border-top:none;padding:0in 0in 0in 0in'>
    <p class=MsoNormal align=center style='margin-top:6.0pt;margin-right:0in; margin-bottom:6.0pt;margin-left:0in;text-align:center;line-height:normal'>
        <span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $loop->iteration }}</span>
    </p>
  </td>
  <td width=203 valign=top style='width:152.5pt;border-top:none;border-left: none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt; padding:0in 0in 0in 0in'>
    <p class=MsoNormal style='margin-top:6.0pt;margin-right:0in;margin-bottom: 6.0pt;margin-left:0in;line-height:normal'><span style='font-size:12.0pt; font-family:"Bookman Old Style",serif'>{{ $item->pegawai->nama_lengkap }}</span></p>
  </td>
  <td width=120 valign=top style='width:90.25pt;border-top:none;border-left: none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt; padding:0in 0in 0in 0in'>
    <p class=MsoNormal align=center style='margin-top:6.0pt;margin-right:0in; margin-bottom:6.0pt;margin-left:0in;text-align:center;line-height:normal'>
        <span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $item->pegawai->nip_baru }}</span></p>
  </td>
  <td width=121 valign=top style='width:90.5pt;border-top:none;border-left: none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt; padding:0in 0in 0in 0in'>
    <p class=MsoNormal align=center style='margin-top:6.0pt;margin-right:0in; margin-bottom:6.0pt;margin-left:0in;text-align:center;line-height:normal'>
        <span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $item->pegawai->golongan->nama_golongan }}</span></p>
  </td>
  <td width=187 valign=top style='width:140.0pt;border-top:none;border-left: none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt; padding:0in 0in 0in 0in'>
    <p class=MsoNormal align=center style='margin-top:6.0pt;margin-right:0in; margin-bottom:6.0pt;margin-left:0in;text-align:center;line-height:normal'>
        <span style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $item->pegawai->jabatan->nama_jabatan }}</span></p>
  </td>
 </tr>
 @endforeach
</table>

<p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
line-height:150%'><span lang=IN style='font-size:12.0pt;line-height:150%;
font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
normal'><span lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-align:justify;line-height:normal'><span
style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>Bandung, {{ tanggal_local($data->tgl_st) }}</span></p>

<p class=MsoNormal style='margin-bottom:0in;text-align:justify;line-height:
normal'><span lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>&nbsp;</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-align:justify;@if($data->penandatangan->is_plh == 1)text-indent:-28.35pt@else @endif;line-height:normal'><span
lang=IN style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>@if($data->penandatangan->is_plh == 1)Plt. @else @endif
Kepala Balai Besar Pengawas Obat dan Makanan di Bandung,</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-align:justify;line-height:normal'><span
style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>${ttd_pengirim}</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:170.1pt;text-align:justify;line-height:normal'><span lang=IN
style='font-size:12.0pt;font-family:"Bookman Old Style",serif'>{{ $data->penandatangan->name }}</span></p>

<p class=MsoNormal style='margin-top:0in;margin-right:0in;margin-bottom:0in;
margin-left:2.0in;text-indent:.5in;line-height:normal'><span style='font-family:
"Bookman Old Style",serif'>&nbsp;</span></p>

</div>

</body>

</html>
