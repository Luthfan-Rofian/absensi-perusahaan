<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi - <?php echo e($companyName); ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 3px 0 0; color: #64748b; font-size: 11px; }
        .meta-info { margin-bottom: 15px; display: flex; justify-content: space-between; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; font-size: 10px; text-transform: uppercase; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .signatures { display: flex; justify-content: space-between; margin-top: 50px; page-break-inside: avoid; }
        .sign-box { width: 220px; text-align: center; }
        .sign-space { height: 70px; }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background-color: #4f46e5; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            Cetak Dokumen (Print / Simpan PDF)
        </button>
    </div>

    <div class="header">
        <h1><?php echo e($companyName); ?></h1>
        <p>LAPORAN REKAPITULASI KEHADIRAN KARYAWAN</p>
        <p>Periode: <?php echo e(\Carbon\Carbon::parse($startDate)->translatedFormat('d F Y')); ?> s/d <?php echo e(\Carbon\Carbon::parse($endDate)->translatedFormat('d F Y')); ?></p>
    </div>

    <div class="meta-info">
        <div><strong>Hari Kerja Efektif:</strong> <?php echo e($totalWorkDays); ?> Hari</div>
        <div><strong>Tanggal Cetak:</strong> <?php echo e(\Carbon\Carbon::now()->translatedFormat('d F Y, H:i')); ?> WIB</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th>Departemen</th>
                <th class="text-center">Hadir</th>
                <th class="text-center">Telat</th>
                <th class="text-center">WFH</th>
                <th class="text-center">Sakit</th>
                <th class="text-center">Cuti</th>
                <th class="text-center">Izin</th>
                <th class="text-center">Alpa</th>
                <th class="text-center">Total Jam</th>
                <th class="text-center">Lembur</th>
                <th class="text-right">% Hadir</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="text-center"><?php echo e($no++); ?></td>
                <td><?php echo e($r['employee']->employee_code); ?></td>
                <td class="font-bold"><?php echo e($r['employee']->user->name); ?></td>
                <td><?php echo e($r['employee']->department?->name ?? '-'); ?></td>
                <td class="text-center font-bold"><?php echo e($r['present']); ?></td>
                <td class="text-center"><?php echo e($r['late']); ?></td>
                <td class="text-center"><?php echo e($r['wfh']); ?></td>
                <td class="text-center"><?php echo e($r['sick']); ?></td>
                <td class="text-center"><?php echo e($r['leave']); ?></td>
                <td class="text-center"><?php echo e($r['permission']); ?></td>
                <td class="text-center font-bold"><?php echo e($r['absent']); ?></td>
                <td class="text-center"><?php echo e($r['work_hours']); ?> Jam</td>
                <td class="text-center"><?php echo e($r['overtime_hours']); ?> Jam</td>
                <td class="text-right font-bold"><?php echo e($r['pct']); ?>%</td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="signatures">
        <div class="sign-box">
            <p>Dibuat Oleh,</p>
            <div class="sign-space"></div>
            <p class="font-bold">Staff HR & Presensi</p>
        </div>

        <div class="sign-box">
            <p>Mengetahui,</p>
            <div class="sign-space"></div>
            <p class="font-bold">HR Manager</p>
        </div>

        <div class="sign-box">
            <p>Disetujui Oleh,</p>
            <div class="sign-space"></div>
            <p class="font-bold">Direktur Operasional</p>
        </div>
    </div>

</body>
</html>
<?php /**PATH D:\absensi-perusahaan\resources\views/reports/print.blade.php ENDPATH**/ ?>