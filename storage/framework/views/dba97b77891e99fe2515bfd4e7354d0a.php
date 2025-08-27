<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Arial', 'Helvetica', Calibri, 'Trebuchet MS', sans-serif;
            color: #333;
            text-align: left;
            font-size: 12px;
            margin: 0;
            line-height: 1.2;
        }

        .container {
            margin: 0 auto;
            margin-top: 35px;
            padding: 40px;
            width: 720px;
            height: auto;
            background-color: #fff;
        }

        caption {
            font-size: 20px;
            margin-bottom: 15px;
        }

        table {
            /* border:1px solid #333; */
            border-collapse: collapse;
            margin: 0 auto;
            width: 720px;
            height: auto;
        }

        td,
        tr,
        th {
            padding: 2px;
            /* border:1px solid #333; */
            width: auto;
            height: auto;
        }

        th {
            background-color: #f0f0f0;
        }

        h4,
        p {
            margin: 0px;
        }
    </style>
    <link rel="stylesheet" href="">
    <title>SPD Belakang</title>
</head>

<body>
    <table>
        
        <tr style="text-align:center; border:1px solid #333;">
            <td style="width:20px;"></td>
            <td style="width:330px;"></td>
            <td style="border:1px solid #333; width:20px;">I</td>
            <td style="text-align:left; padding:5px; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Berangkat dari <div>(Tempat Kedudukan)</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">Kab. Bogor</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Ke</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">
                            <?php if($data->nominatif->city_id2 == null): ?>
                                <?php echo e($data->nominatif->city->name); ?>

                            <?php else: ?>
                                <?php echo e($data->nominatif->city->name); ?> dan <?php echo e($data->nominatif->city2->name); ?>

                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="width:150px;">Kepala Balai Pengawas Obat dan Makanan di
                            Bogor</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="width:150px; text-decoration:underline;">
                            <?php echo e($data->nominatif->penandatanganSpd->name); ?></td>
                    </tr>
                    <tr>
                        <td colspan="3" style="width:150px;">NIP. <?php echo e($data->nominatif->penandatanganSpd->nip); ?></td>
                    </tr>
                </table>
            </td>
        </tr>

        
        <tr style="text-align:center; border:1px solid #333;">
            <td style="vertical-align:top; width:20px; padding-top:7px;">II</td>
            <td style="text-align:left; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Tiba di</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"><?php echo e($data->nominatif->city->name); ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pada Tanggal</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"><?php echo e(tanggal_local($data->nominatif->tgl_berangkat)); ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Kepala</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px; text-align:left;">NIP.</td>
                    </tr>
                </table>
            </td>
            <td style="border:1px solid #333; width:20px;"></td>
            <td style="text-align:left; padding:5px; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Berangkat dari</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"><?php echo e($data->nominatif->city->name); ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Ke</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">
                            <?php if($data->nominatif->city_id2 == null): ?>
                                Kab. Bogor
                            <?php else: ?>
                                <?php echo e($data->nominatif->city2->name); ?>

                            <?php endif; ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pada tanggal</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"><?php echo e(tanggal_local($data->nominatif->tgl_kembali)); ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Kepala</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px; text-align:left;">NIP.</td>
                    </tr>
                </table>
            </td>
        </tr>

        
        <tr style="text-align:center; border:1px solid #333;">
            <td style="vertical-align:top; width:20px; padding-top:7px;">III</td>
            <td style="text-align:left; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Tiba di</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">
                            <?php if($data->nominatif->city_id2 == null): ?>
                            <?php else: ?>
                                <?php echo e($data->nominatif->city2->name); ?>

                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pada Tanggal</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px; text-indent: 1em;">
                            <?php if($data->nominatif->city_id2 == null): ?>
                            <?php else: ?>
                                <?php echo e($data->nominatif->tgl_kembali->isoFormat('MMMM Y')); ?>

                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Kepala</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px; text-align:left;">NIP.</td>
                    </tr>
                </table>
            </td>
            <td style="border:1px solid #333; width:20px;"></td>
            <td style="text-align:left; padding:5px; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Berangkat dari</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">
                            <?php if($data->nominatif->city_id2 == null): ?>
                            <?php else: ?>
                                <?php echo e($data->nominatif->city2->name); ?>

                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Ke</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">
                            <?php if($data->nominatif->city_id2 == null): ?>
                            <?php else: ?>
                                Kab. Bogor
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pada tanggal</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">
                            <?php if($data->nominatif->city_id2 == null): ?>
                            <?php else: ?>
                            <?php echo e(tanggal_local($data->nominatif->tgl_kembali)); ?>

                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Kepala</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px; text-align:left;">NIP.</td>
                    </tr>
                </table>
            </td>
        </tr>

        
        <tr style="text-align:center; border:1px solid #333;">
            <td style="vertical-align:top; width:20px; padding-top:7px;">IV</td>
            <td style="text-align:left; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Tiba di</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pada Tanggal</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Kepala</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px; text-align:left;">NIP.</td>
                    </tr>
                </table>
            </td>
            <td style="border:1px solid #333; width:20px;"></td>
            <td style="text-align:left; padding:5px; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Berangkat dari</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Ke</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pada tanggal</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Kepala</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px; text-align:left;">NIP.</td>
                    </tr>
                </table>
            </td>
        </tr>

        
        <tr style="text-align:center; border:1px solid #333;">
            <td style="vertical-align:top; width:20px; padding-top:7px;">V</td>
            <td style="text-align:left; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Tiba di</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pada Tanggal</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Kepala</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px; text-align:left;">NIP.</td>
                    </tr>
                </table>
            </td>
            <td style="border:1px solid #333; width:20px;"></td>
            <td style="text-align:left; padding:5px; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Berangkat dari</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Ke</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pada tanggal</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Kepala</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px;">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px;">&nbsp;</td>
                        <td style="width:20px;">&nbsp;</td>
                        <td style="width:150px; text-align:left;">NIP.</td>
                    </tr>
                </table>
            </td>
        </tr>

        
        <tr style="text-align:center; border:1px solid #333;">
            <td style="vertical-align:top; width:20px; padding-top:7px;">VI</td>
            <td style="text-align:left; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Tiba di</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;">Kab. Bogor</td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pada Tanggal</td>
                        <td style="width:20px;">:</td>
                        <td style="width:150px;"><?php echo e(tanggal_local($data->nominatif->tgl_kembali)); ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">Pejabat Pembuat Komitmen</td>
                    </tr>
                    <br><br><br><br><br>
                    <tr>
                        <td style="width:150px;" colspan="3"><?php echo e($data->nominatif->ppk->name); ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;" colspan="3">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px; text-align:left;" colspan="3">NIP.
                            <?php echo e($data->nominatif->ppk->nip); ?></td>
                    </tr>
                </table>
            </td>
            <td style="border:1px solid #333; width:20px;"></td>
            <td style="text-align:left; padding:5px; width:330px;">
                <table style="width:330px; margin-left:0;">
                    <tr>
                        <td style="width:150px;">Telah diperiksa dengan keterangan bahwa perjalanan tersebut atas
                            perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya.
                        </td>
                    </tr>
                    <br><br><br><br><br>
                    <tr>
                        <td style="width:150px;"><?php echo e($data->nominatif->ppk->name); ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:150px; text-align:left;">NIP. <?php echo e($data->nominatif->ppk->nip); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="border:1px solid #333; width:20px; padding:10px;">VII</td>
            <td colspan="3" style="text-align:left; border:1px solid #333; width:330px;">Catatan lain-lain :</td>
        </tr>
        <tr>
            <td style="border:1px solid #333; width:20px; padding:10px;">VIII</td>
            <td colspan="3" style="text-align:left; border:1px solid #333; width:330px;">PERHATIAN :</td>
        </tr>
        <tr>
            <td style="border:1px solid #333; width:20px; padding:10px;">&nbsp;</td>
            <td colspan="3"
                style="text-align:left; border:1px solid #333; width:330px; padding-top:10px; padding-bottom:10px;">PPK
                yang menerbitkan SPD, Pegawai yang melakukan perjalanan dinas, para pejabat yang mengesahkan tanggal
                berangkat/tiba, serta bendahara pengeluaran bertanggung jawab berdasarkan peraturan-peraturan Keuangan
                Negara apabila negara menderita rugi akibat kesalahan, kelalaian dan kealpaannya</td>
        </tr>
    </table>
</body>

</html>
<?php /**PATH /home/situgasc/public_html/eperdana/resources/views/form/lsrampung/spd-belakang.blade.php ENDPATH**/ ?>