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
    <title>DPR <?php echo e($data->nominatif->no_st); ?></title>
</head>
<body>
    <table style="border:0px;">
        <tbody>
            <tr>
                <td style="text-align:center; " colspan="4" height="200">&nbsp;</td>
            </tr>
            <tr>
                <td style="text-align:center; font-size:14px; text-decoration:underline; " colspan="4" height="200"><strong>DAFTAR PENGELUARAN RIIL</strong></td>
            </tr>
            <tr>
                <td style="text-align:center;" colspan="4" height="200">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="3">Yang bertanda tangan dibawah ini:</td>
            </tr>
            <tr>
                <td style="width:150px;">Nama</td>
                <td style="width:20px;">:</td>
                <td>
                    <?php if($data->nominatif->is_internal == 1): ?>
                    <?php echo e($data->pegawai->nama_lengkap); ?>

                    <?php else: ?>
                    <?php echo e($data->pegawaiEksternal->nama_lengkap); ?>

                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>:</td>
                <td colspan="3">
                    <?php if($data->nominatif->is_internal == 1): ?>
                    <?php echo e($data->pegawai->nip_baru); ?>

                    <?php else: ?>
                    <?php echo e($data->pegawaiEksternal->nip_baru); ?>

                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td colspan="3">
                    <?php if($data->nominatif->is_internal == 1): ?>
                    <?php echo e($data->pegawai->jabatan->nama_jabatan); ?>

                    <?php else: ?>
                    <?php echo e($data->pegawaiEksternal->jabatan->nama_jabatan); ?>

                    <?php endif; ?>
                </td>
            </tr>
            	<td colspan="3">&nbsp;</td>
            <tr>
            </tr>
            <tr>
            	<td colspan="4" style="width:900px;">Berdasarkan Surat Perjalanan Dinas (SPD) tanggal <?php echo e(tanggal_local($data->nominatif->tgl_bukti)); ?> Nomor
<?php echo e($data->nominatif->no_st); ?>, dengan ini kami yang menyatakan dengan sesungguhnya bahwa:</td>
            </tr>
        </tbody>
    </table>

    <table>
    	<tr>
          <td style="width:20px; vertical-align:top;">1.</td>
          <td colspan="2" style="width:400px;">Biaya transport pegawai dan/atau penginapan di bawah ini yang tidak dapat diperoleh bukti-bukti
pengeluarannya, meliputi:
			<table style="width:680px; border:1px solid; margin-left:0px;">
              <tr style="font-weight:bold;">
                <th style="border:1px solid; text-align:center; width:20px;">No</th>
                <th style="border:1px solid; text-align:center; width:250px;">Uraian</th>
                <th style="border:1px solid; text-align:center; width:150px;">Jumlah</th>
              </tr>
                <tr>
                    <td style="border:1px solid; text-align:center; width:20px;"><div>&nbsp;</div>
                        <table style="width: 20px; border:0px; margin-left:0px;">
                            <?php for($i = 1; $i <= $count_transport; $i++): ?>
                                <tr>
                                    <td>
                                        <div><?php echo e($i); ?></div>
                                        <div>&nbsp;</div>
                                    </td>
                                </tr>
                            <?php endfor; ?>
                        </table>
                    </td>
                    <td style="border:1px solid; text-align:left; width:250px;"><div>Biaya Transport:</div>
                        <table style="width: 200px; border:0px; margin-left:0px;">
                            <?php $__currentLoopData = $data->biayaTransport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div><?php echo e($item->rincian); ?></div>
                                        <div><?php echo e($item->satuan); ?> x <?php echo e(format_uang($item->biaya,0)); ?></div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </table>
                    </td>
                    <td style="border:1px solid; text-align:center;">
                        <table style="width: 240px; border:0px; margin-left:0px;">
                                <?php $__currentLoopData = $data->biayaTransport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td style="text-align: center;">
                                            <div>&nbsp;</div>
                                            <div>Rp. <?php echo e(format_uang($item->total,0)); ?></div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="border:1px solid; text-align:center; font-weight:bold;">Jumlah</td>
                    <td style="border:1px solid; text-align:center; font-weight:bold;">Rp. <?php echo e(format_uang($total_transport,0)); ?></td>
                </tr>
            </table>
		  </td>
        </tr>
        <tr>
          <td style="width:20px; vertical-align:top;">2.</td>
          <td colspan="2" style="width:400px;">Jumlah uang tersebut pada angka 1 di atas benar-benar dikeluarkan untuk pelaksanaan perjalanan
dinas dimaksud dan apabila dikemudian hari terdapat kelebihan atas pembayaran, kami bersedia untuk
menyetorkan kelebihan tersebut ke Kas Negara</td>
        </tr>
    </table>

    <br><br><br>

    <table>
        <tr>
            <td style="text-align:center;">Mengetahui / Menyetujui,</td>
            <td>&nbsp;</td>
            <td style="text-align:center;">Pejabat Negara / Pegawai Negeri</td>
        </tr>
        <tr>
            <td style="text-align:center;">Pejabat Pembuat Komitmen</td>
            <td>&nbsp;</td>
            <td style="text-align:center;">Yang melaksanakan perjalanan dinas</td>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td style="text-align:center;"><?php echo e($data->nominatif->ppk->name); ?></td>
            <td>&nbsp;</td>
            <td colspan="12" style="text-align:center;">
                <?php if($data->nominatif->is_internal == 1): ?>
                <?php echo e($data->pegawai->nama_lengkap); ?>

                <?php else: ?>
                <?php echo e($data->pegawaiEksternal->nama_lengkap); ?>

                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td style="text-align:center;" >NIP. <?php echo e($data->nominatif->ppk->nip); ?></td>
            <td>&nbsp;</td>
            <td colspan="12" style="text-align:center;">
                <?php if($data->nominatif->is_internal == 1): ?>
                NIP. <?php echo e($data->pegawai->nip_baru); ?>

                <?php else: ?>
                NIP. <?php echo e($data->pegawaiEksternal->nip_baru); ?>

                <?php endif; ?>
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH /home/situgasc/public_html/eperdana/resources/views/form/lsrampung/dpr.blade.php ENDPATH**/ ?>