<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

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
    <h3 style="margin: 2px; text-align:center;"><?php echo e(strtoupper($data->maksud->maksud)); ?></h3>
    <h3 style="margin: 2px; text-align:center;">BALAI PENGAWAS OBAT DAN MAKANAN DI BOGOR</h3>
    <br>
    <table>
        <tr style="border: 0px;">
            <td colspan="13" style="border: 0px; width:900px; font-weight: bold; text-align:left">MAK.
                <?php echo e(strtoupper($data->mak)); ?></td>
            <td bgcolor="aliceblue" style="border: 1px solid; font-weight: bold;">&nbsp;&nbsp;LS AWAL&nbsp;&nbsp;</td>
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
                <td colspan="14" style="text-align: left; font-weight: bold;"><?php echo e($data->no_bukti); ?> Tanggal
                    <?php echo e(tanggal_local($data->tgl_bukti)); ?></td>
            </tr>
            <?php $__currentLoopData = $data->nominatif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td style="text-align: left; width: 150px;">
                        <div><?php echo e($item->pegawai->nama_lengkap); ?></div>
                        <div>NIP. <?php echo e($item->pegawai->nip_baru); ?></div>
                    </td>
                    <td>
                        <div><?php echo e($item->pegawai->golongan->nama_golongan); ?></div>
                        <div><?php echo e($item->pegawai->golongan->pangkat); ?></div>
                    </td>
                    <td style="text-align: left;"><?php echo e($item->pegawai->jabatan->nama_jabatan); ?></td>
                    <td><?php echo e($item->nominatif->city->name); ?>

                        <?php if($data->city_id2 != null): ?>
                            dan <?php echo e($item->nominatif->city2->name); ?>

                        <?php endif; ?>
                    </td>
                    <td><?php echo e(tanggal_local($item->nominatif->tgl_berangkat)); ?></td>
                    <td><?php echo e(tanggal_local($item->nominatif->tgl_kembali)); ?></td>
                    <td><?php echo e($item->nominatif->lama_tugas); ?> hari</td>
                    <td>
                        <?php $__currentLoopData = $item->biayaTransport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e(format_uang($transport->total)); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <?php $__currentLoopData = $item->biayaPenginapan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $penginapan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e(format_uang($penginapan->total)); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <?php $__currentLoopData = $item->biayaUangHarian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uang_harian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e(format_uang($uang_harian->total)); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <?php $__currentLoopData = $item->biayaRepresentatif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $representatif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e(format_uang($representatif->total)); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <?php
                            $total = $transport->total + $penginapan->total + $uang_harian->total;
                        ?>
                        <?php echo e(format_uang($total)); ?>

                    </td>
                    <td style="text-align: left;">
                        <?php if($item->rek_bendahara == 0): ?>
                            <div><?php echo e($item->pegawai->rekening); ?></div>
                            <div><?php echo e($item->pegawai->bank); ?></div>
                        <?php else: ?>
                            <div>Rekening Bendahara</div>
                            <div></div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr style="font-weight:bold;">
                <td colspan="8">Total</td>
                <td><?php echo e(format_uang($total_transport)); ?></td>
                <td><?php echo e(format_uang($total_penginapan)); ?></td>
                <td><?php echo e(format_uang($total_uang_harian)); ?></td>
                <td><?php echo e(format_uang($total_representatif)); ?></td>
                <td><?php echo e(format_uang($total_nominatif)); ?></td>
                <td>&nbsp;</td>
            </tr>
        </tbody>
    </table>

    <!-- Realisasi -->
    <br>
    <table>
        <tr style="border: 0px;">
            <td colspan="13" style="border: 0px; width:860px; font-weight: bold; text-align:left">&nbsp;</td>
            <td bgcolor="aliceblue" style="border: 1px solid; font-weight: bold;">REALISASI LS AWAL</td>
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
                <td colspan="14" style="text-align: left; font-weight: bold;"><?php echo e($data->no_bukti); ?>

                    Tanggal <?php echo e(tanggal_local($data->tgl_bukti)); ?></td>
            </tr>
            <?php $__currentLoopData = $data->nominatif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td style="text-align: left; width: 150px;">
                        <div><?php echo e($item->pegawai->nama_lengkap); ?></div>
                        <div>NIP. <?php echo e($item->pegawai->nip_baru); ?></div>
                    </td>
                    <td>
                        <div><?php echo e($item->pegawai->golongan->nama_golongan); ?></div>
                        <div><?php echo e($item->pegawai->golongan->pangkat); ?></div>
                    </td>
                    <td style="text-align: left;"><?php echo e($item->pegawai->jabatan->nama_jabatan); ?></td>
                    <td><?php echo e($item->nominatif->city->name); ?><?php if($data->city_id2 != null): ?>
                            dan <?php echo e($item->nominatif->city2->name); ?>

                        <?php endif; ?>
                    </td>
                    <td><?php echo e(tanggal_local($item->nominatif->tgl_berangkat)); ?></td>
                    <td><?php echo e(tanggal_local($item->nominatif->tgl_kembali)); ?></td>
                    <td><?php echo e($item->nominatif->lama_tugas); ?> hari</td>
                    <td>
                        <?php $__currentLoopData = $item->biayaTransport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e(format_uang($transport->total_realisasi)); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <?php $__currentLoopData = $item->biayaPenginapan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $penginapan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e(format_uang($penginapan->total_realisasi)); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <?php $__currentLoopData = $item->biayaUangHarian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uang_harian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e(format_uang($uang_harian->total_realisasi)); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <?php $__currentLoopData = $item->biayaRepresentatif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $representatif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e(format_uang($representatif->total_realisasi)); ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <?php
                            $total =
                                $transport->total_realisasi +
                                $penginapan->total_realisasi +
                                $uang_harian->total_realisasi;
                        ?>
                        <?php echo e(format_uang($total)); ?>

                    </td>
                    <td>
                        <?php if($item->rek_bendahara == 0): ?>
                            <div><?php echo e($item->pegawai->rekening); ?></div>
                            <div><?php echo e($item->pegawai->bank); ?></div>
                        <?php else: ?>
                            <div>Rekening Bendahara</div>
                            <div></div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr style="font-weight:bold;">
                <td colspan="8">Total</td>
                <td><?php echo e(format_uang($total_transport_realisasi)); ?></td>
                <td><?php echo e(format_uang($total_penginapan_realisasi)); ?></td>
                <td><?php echo e(format_uang($total_uang_harian_realisasi)); ?></td>
                <td><?php echo e(format_uang($total_representatif_realisasi)); ?></td>
                <td><?php echo e(format_uang($total_nominatif_realisasi)); ?></td>
                <td>&nbsp;</td>
            </tr>
        </tbody>
    </table>
    <br>
    <br>
    <table class="nominatif">
        <thead>
            <tr>
                <td style="padding: 2px; text-align:left; width: 160px;"><strong>Total Pengembalian</strong></td>
                <td style="padding: 2px; text-align:left; width: 160px;"><strong>
                        <?php if($total_pengembalian > $total_kekurangan): ?>
                            Rp. <?php echo e(format_uang($total_pengembalian, 0)); ?>

                        <?php else: ?>
                            0
                        <?php endif; ?>
                    </strong></td>
            </tr>
            <tr>
                <td style="padding: 2px; text-align:left; width: 160px;"><strong>Total Kekurangan</strong></td>
                <td style="padding: 2px; text-align:left; width: 160px;"><strong>
                        <?php if($total_kekurangan > $total_pengembalian): ?>
                            Rp. <?php echo e(format_uang($total_kekurangan, 0)); ?>

                        <?php else: ?>
                            0
                        <?php endif; ?>
                    </strong></td>
            </tr>
        </thead>

    </table>

    <!-- Penanggung jawab -->
    <table>
        <tr>
            <td style="width:10px;">&nbsp;</td>
            <td style="width:200px;">&nbsp;</td>
            <td style="width:500px;">&nbsp;</td>
            <td style="width:200px;">Bogor, <?php echo e(tanggal_local($data->tgl_bukti)); ?></td>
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
                <?php if($data->ppk_id == null): ?>
                    ......................................
                <?php else: ?>
                    <?php echo e($data->ppk->name); ?>

                <?php endif; ?>
            </td>
            <td>&nbsp;</td>
            <td colspan="12"><?php echo e($data->penanggungjawab->name); ?></td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>
                <?php if($data->ppk_id == null): ?>
                    NIP. ..............................
                <?php else: ?>
                    NIP. <?php echo e($data->ppk->nip); ?>

                <?php endif; ?>
            </td>
            <td>&nbsp;</td>
            <td colspan="12">NIP. <?php echo e($data->penanggungjawab->nip); ?></td>
        </tr>
    </table>
</body>

</html>
<?php /**PATH /home/situgasc/public_html/eperdana/resources/views/form/lsawal/nominatif.blade.php ENDPATH**/ ?>