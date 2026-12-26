<?php $__env->startSection('title', 'Riwayat Absensi Saya'); ?>
<?php $__env->startSection('page_title', 'Riwayat Absensi Saya'); ?>
<?php $__env->startSection('page_subtitle', 'Rekap data kehadiran bulanan dan catatan waktu kerja pribadi'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Month Picker & Stats -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <form method="GET" action="<?php echo e(route('attendance.my')); ?>" class="flex items-center space-x-3 w-full sm:w-auto">
            <select name="month" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800">
                <?php for($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo e($m); ?>" <?php echo e($month == $m ? 'selected' : ''); ?>>
                        <?php echo e(\Carbon\Carbon::create(null, $m)->translatedFormat('F')); ?>

                    </option>
                <?php endfor; ?>
            </select>

            <select name="year" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800">
                <?php for($y = date('Y') - 1; $y <= date('Y') + 1; $y++): ?>
                    <option value="<?php echo e($y); ?>" <?php echo e($year == $y ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                <?php endfor; ?>
            </select>

            <button type="submit" class="px-4 py-2 bg-brand-600 hover:bg-brand-500 text-white rounded-xl text-xs font-bold transition-colors">
                Tampilkan
            </button>
        </form>

        <!-- Quick Counters -->
        <div class="flex items-center space-x-4 text-xs">
            <div class="text-right">
                <span class="text-slate-400 block text-[11px] font-bold uppercase">Kehadiran</span>
                <span class="font-bold text-emerald-600 text-sm"><?php echo e($presentDays); ?> Hari</span>
            </div>
            <div class="h-8 border-l border-slate-200"></div>
            <div class="text-right">
                <span class="text-slate-400 block text-[11px] font-bold uppercase">Terlambat</span>
                <span class="font-bold text-amber-600 text-sm"><?php echo e($lateDays); ?> Kali</span>
            </div>
            <div class="h-8 border-l border-slate-200"></div>
            <div class="text-right">
                <span class="text-slate-400 block text-[11px] font-bold uppercase">Jam Kerja</span>
                <span class="font-bold text-indigo-600 text-sm"><?php echo e($totalHours); ?> Jam</span>
            </div>
        </div>

    </div>

    <!-- Attendance Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Shift Kerja</th>
                        <th class="px-5 py-3.5">Jam Masuk</th>
                        <th class="px-5 py-3.5">Jam Pulang</th>
                        <th class="px-5 py-3.5">Total Jam Kerja</th>
                        <th class="px-5 py-3.5">Keterlambatan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-slate-900">
                            <?php echo e($att->date->translatedFormat('l, d M Y')); ?>

                        </td>
                        <td class="px-5 py-3.5 font-medium text-slate-700">
                            <?php echo e($att->shift?->name ?? 'Regular Pagi'); ?>

                        </td>
                        <td class="px-5 py-3.5 font-mono font-bold text-slate-800">
                            <?php echo e($att->check_in_time_formatted); ?> WIB
                        </td>
                        <td class="px-5 py-3.5 font-mono text-slate-700">
                            <?php echo e($att->check_out_time_formatted); ?> WIB
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">
                            <?php echo e($att->work_duration_formatted); ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <?php if($att->late_minutes > 0): ?>
                                <span class="text-amber-600 font-bold font-mono">+<?php echo e($att->late_minutes); ?> mnt</span>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5">
                            <?php echo $att->status_badge; ?>

                        </td>
                        <td class="px-5 py-3.5 text-slate-500 max-w-xs truncate" title="<?php echo e($att->in_notes ?? $att->out_notes); ?>">
                            <?php echo e($att->in_notes ?: ($att->out_notes ?: '-')); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-12 text-slate-400">
                            <i class="fa-regular fa-calendar-xmark text-4xl mb-2 text-slate-300 block"></i>
                            Tidak ada catatan presensi pada bulan ini.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/attendance/my.blade.php ENDPATH**/ ?>