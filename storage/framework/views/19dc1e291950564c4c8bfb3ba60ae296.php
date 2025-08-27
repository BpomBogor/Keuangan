<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    body{
        font-family:'Arial', 'Helvetica', Calibri, 'Trebuchet MS', sans-serif;
        color:#333;
        text-align:left;
        font-size:12px;
        margin:0;
        line-height: 1.8;
    }
    .container{
        margin:0 auto;
        margin-top:35px;
        padding:40px;
        width:720px;
        height:auto;
        background-color:#fff; 
    }
    .topleft {
      position: absolute;
      left: 16px;
    }

    .topright {
      position: absolute;
      right: 16px;
    }
    caption{
        font-size:20px;
        margin-bottom:15px;
    }
    table{
        /* border:1px solid #333; */
        border-collapse:collapse;
        margin:0 auto;
        width:720px;
        height: 2px;
    }
    td, tr, th{
        padding:2px;
        /* border:1px solid #333; */
        width:auto;
        height:auto;
    }
    th{
        background-color: #f0f0f0;
    }
    h4, p{
        margin:0px;
    }
</style>
  <link rel="stylesheet" href="">
    <title>SPD Depan</title>
</head>
<body>
	  <table>
    	<tr style="">
          <td style="font-weight:bold; font-size:14px;">BADAN PENGAWAS OBAT DAN MAKANAN RI</td>
        </tr>
        <tr>
          <td style="font-weight:bold; font-size:14px;">BALAI PENGAWAS OBAT DAN MAKANAN DI BOGOR</td>
        </tr>
        <tr>
          <td>JL. RAYA BOGOR NO. 27 B, NANGGEWER, CIBINONG</td>
        </tr>
        <tr>
            <td>KABUPATEN BOGOR 16912</td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="width:450px;">&nbsp;</td>
            <td style="width:100px;">Lembar Ke</td>
            <td style="width:10px;">:</td>
            <td style="text-align:left;"></td>
        </tr>
        <tr>
            <td style="width:450px;">&nbsp;</td>
            <td style="width:100px;">Kode</td>
            <td style="width:10px;">:</td>
            <td style="text-align:left;"><?php echo e($data->nominatif->no_st); ?></td>
        </tr>
        <tr>
            <td style="width:450px;">&nbsp;</td>
            <td style="width:100px;">Nomor</td>
            <td style="width:10px;">:</td>
            <td style="text-align:left;"></td>
        </tr>
    </table>

    <table style="border:0px;">
        <tbody>
            <tr>
                <td style="text-align:center; " colspan="4" height="200">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align:center; font-size:14px;" colspan="4" height="200"><strong>SURAT PERJALANAN DINAS (SPD)</strong></td>
            </tr>
        </tbody>
    </table>
    <br>
    <!-- Row konten SPD -->
    <table style="border:1px solid #333;">
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px;">1.</td>
        <td style="text-align:left; padding:5px; width:250px;">Pejabat Pembuat Komitmen</td>
        <td style="width:20px;">:</td>
        <td style="text-align:left; padding:5px;"><?php echo e($data->nominatif->ppk->name); ?></td>
      </tr>
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px; vertical-align:top; padding-top:10px;">2.</td>
        <td style="text-align:left; padding:5px; width:250px;">Nama/NIP Pegawai yang melaksanakan perjalanan dinas</td>
        <td style="width:20px;">:</td>
        <td style="text-align:left; padding:5px;">
            <?php if($data->nominatif->is_internal == 1): ?>
            <?php echo e($data->pegawai->nama_lengkap); ?> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <?php if($data->pegawai->nip_baru == null): ?> <?php else: ?> NIP. <?php echo e($data->pegawai->nip_baru); ?><?php endif; ?>
            <?php else: ?>
            <?php echo e($data->pegawaiEksternal->nama_lengkap); ?> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <?php if($data->pegawaiEksternal->nip_baru == null): ?> <?php else: ?> NIP. <?php echo e($data->pegawaiEksternal->nip_baru); ?><?php endif; ?>
            <?php endif; ?>
        </td>
      </tr>
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px; vertical-align:top; padding-top:10px;">3.</td>
        <td style="text-align:left; padding:5px; width:250px;">
          <div>a. Pangkat dan Golongan</div>
          <div>b. Jabatan/Instansi</div>
          <div>c. Tingkat Biaya Perjalanan Dinas</div>
        </td>
        <td style="width:20px;">
          <div>:</div>
          <div>:</div>
          <div>:</div>
        </td>
        <td style="text-align:left; padding:5px;">
          <div>
              <?php if($data->nominatif->is_internal == 1): ?>
                <?php if($data->pegawai->golongan_id == null): ?> - <?php else: ?><?php echo e($data->pegawai->golongan->nama_golongan); ?> / <?php echo e($data->pegawai->golongan->pangkat); ?><?php endif; ?>
              <?php else: ?>
                <?php if($data->pegawaiEksternal->golongan_id == null): ?> - <?php else: ?><?php echo e($data->pegawaiEksternal->golongan->nama_golongan); ?> / <?php echo e($data->pegawaiEksternal->golongan->pangkat); ?><?php endif; ?>
              <?php endif; ?>
          </div>
          <div>
              <?php if($data->nominatif->is_internal == 1): ?>
              <?php echo e($data->pegawai->jabatan->nama_jabatan); ?>

              <?php else: ?>
              <?php echo e($data->pegawaiEksternal->jabatan->nama_jabatan); ?>

              <?php endif; ?>
          </div>
          <div><?php echo e($data->tingkat_biaya); ?></div>
        </td>
      </tr>
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px; vertical-align:top; padding-top:10px;">4.</td>
        <td style="text-align:left; padding:5px; width:250px;">Maksud perjalanan dinas</td>
        <td style="width:20px;">:</td>
        <td style="text-align:left; padding:5px;"><?php echo e($data->nominatif->maksud->maksud); ?></td>
      </tr>
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px; ">5.</td>
        <td style="text-align:left; padding:5px; width:250px;">Alat angkutan yang digunakan</td>
        <td style="width:20px;">:</td>
        <td style="text-align:left; padding:5px;">Kendaraan Umum/Kendaraan Operasional Kantor</td>
      </tr>
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px; vertical-align:top; padding-top:10px;">6.</td>
        <td style="text-align:left; padding:5px; width:250px;">
          <div>a. Tempat berangkat</div>
          <div>b. Tempat tujuan</div>
        </td>
        <td style="width:20px;">
          <div>:</div>
          <div>:</div>
        </td>
        <td style="text-align:left; padding:5px;">
          <div>Kab. BOGOR</div>
          <div><?php echo e($data->nominatif->city->name); ?></div>
        </td>
      </tr>
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px; vertical-align:top; padding-top:10px;">7.</td>
        <td style="text-align:left; padding:5px; width:250px;">
          <div>a. Lamanya perjalanan dinas</div>
          <div>b. Tanggal berangkat</div>
          <div>c. Tanggal harus kembali/tiba di tempat baru*)</div>
        </td>
        <td style="width:20px;">
          <div>:</div>
          <div>:</div>
          <div>:</div>
        </td>
        <td style="text-align:left; padding:5px;">
          <div><?php echo e($data->nominatif->lama_tugas); ?> <?php echo e(terbilang($data->nominatif->lama_tugas)); ?> hari</div>
          <div><?php echo e(tanggal_local($data->nominatif->tgl_berangkat)); ?></div>
          <div><?php echo e(tanggal_local($data->nominatif->tgl_kembali)); ?></div>
        </td>
      </tr>
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px; ">8.</td>
        <td style="text-align:left; padding:5px; width:250px;">
          <table style="width:200px;">
            <tr>
              <td style="text-align:left; padding:5px; width:100px;">Pengikut :</td>
              <td colspan="2" style="width:100px;">Nama</td>
              </tr>
          </table>
        </td>
        <td style="border:1px solid #333;"></td>
        <td style="padding:5px;">
          <table style="width:200px;">
            <tr>
              <td style="text-align:left; padding:5px; width:100px;">Tanggal Lahir</td>
              <td colspan="2" style="width:100px;">Keterangan</td>
              </tr>
          </table>
        </td>
      </tr>
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px; ">&nbsp;</td>
        <td style="text-align:left; padding:5px; width:250px;">
          <table style="width:200px;">
            <tr>
              <td style="text-align:left; padding:5px; width:100px;">&nbsp;</td>
              <td style="width:100px;">&nbsp;</td>
              </tr>
          </table>
        </td>
        <td style="border:1px solid #333; ">&nbsp;</td>
        <td style="padding:5px;">&nbsp;</td>
      </tr>
      <tr style="text-align:center; ">
        <td rowspan="2" style="border:1px solid #333; width:30px; vertical-align:top; padding:5px;">9.</td>
        <td style="text-align:left; padding:5px; width:250px;">Pembebanan Anggaran</td>
        <td style="width:20px;">
        <td style="text-align:left; padding:5px;">
      </tr>
      <tr style="text-align:center; ">
        <td style="text-align:left; vertical-align:top; padding-top:5px; width:250px;">
          <div>a. Instansi</div>
          <div>b. Akun</div>
        </td>
        <td style="width:20px; vertical-align:top; padding-top:5px;">
          <div>:</div>
          <div>:</div>
        </td>
        <td style="text-align:left; padding:5px;">
          <div>Balai Pengawas Obat dan Makanan di Bogor</div>
          <div>Kode Satker Akun 672846</div>
          <table style="width:200px; margin-left:0px;">
            <tr>
            	<td>MAK</td>
                <td>:</td>
                <td><?php echo e($data->nominatif->mak); ?></td>
            </tr>
            <tr>
            	<td>Tahun</td>
                <td>:</td>
                <td><?php echo e(date('Y')); ?></td>
            </tr>
          </table>
        </td>
      </tr>
      <tr style="text-align:center; border:1px solid #333;">
        <td style="border:1px solid #333; width:30px; ">10.</td>
        <td style="text-align:left; padding:5px; width:250px;">Keterangan lain-lain</td>
        <td style="width:20px;">:</td>
        <td style="text-align:left; padding:5px;">&nbsp;</td>
      </tr>
    </table>

    <br>

    <table>
        <tr>
            <td style="width:350px;">&nbsp;</td>
            <td style="width:100px;">Dikeluarkan di</td>
            <td style="width:10px;">:</td>
            <td style="text-align:left;">Kab. BOGOR</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td style="border-bottom: 1pt solid black;">Tanggal</td>
            <td style="border-bottom: 1pt solid black;">:</td>
            <td style="border-bottom: 1pt solid black;"><?php echo e(tanggal_local($data->nominatif->tgl_bukti)); ?></td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>Pejabat Pembuat Komitmen</td>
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
            <td></td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td><?php echo e($data->nominatif->ppk->name); ?></td>
        </tr>
        <tr>
            <td></td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>NIP. <?php echo e($data->nominatif->ppk->nip); ?></td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH /home/situgasc/public_html/eperdana/resources/views/form/lsrampung/spd-depan.blade.php ENDPATH**/ ?>