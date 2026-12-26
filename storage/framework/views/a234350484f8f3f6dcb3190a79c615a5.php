<?php $__env->startSection('title', 'Laporan & Rekap Absensi'); ?>
<?php $__env->startSection('page_title', 'Rekapitulasi & Laporan Kehadiran'); ?>
<?php $__env->startSection('page_subtitle', 'Analisis komprehensif kehadiran karyawan, jam kerja, lembur, keterlambatan, dan ekspor data'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Filter Bar Card -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
        <form method="GET" action="<?php echo e(route('reports.index')); ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="<?php echo e($startDate); ?>" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" value="<?php echo e($endDate); ?>" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Departemen</label>
                <select name="department_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                    <option value="">Semua Departemen</option>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($d->id); ?>" <?php echo e($departmentId == $d->id ? 'selected' : ''); ?>><?php echo e($d->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kantor Cabang</label>
                <select name="branch_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                    <option value="">Semua Cabang</option>
                    <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($b->id); ?>" <?php echo e($branchId == $b->id ? 'selected' : ''); ?>><?php echo e($b->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Karyawan</label>
                <select name="employee_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                    <option value="">Semua Karyawan</option>
                    <?php $__currentLoopData = $allEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($emp->id); ?>" <?php echo e($employeeId == $emp->id ? 'selected' : ''); ?>><?php echo e($emp->user->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 py-2 px-4 bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center justify-center">
                    <i class="fa-solid fa-filter mr-1.5"></i> Terapkan
                </button>
                <a href="<?php echo e(route('reports.index')); ?>" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl" title="Reset">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>

        <!-- Actions Toolbar -->
        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs text-slate-500">
                Periode: <strong class="text-slate-800"><?php echo e(\Carbon\Carbon::parse($startDate)->translatedFormat('d M Y')); ?></strong> s/d <strong class="text-slate-800"><?php echo e(\Carbon\Carbon::parse($endDate)->translatedFormat('d M Y')); ?></strong> • Total Hari Kerja Efektif (Non-Libur): <strong class="text-indigo-600"><?php echo e($totalWorkDays); ?> Hari</strong>
            </div>

            <div class="flex items-center space-x-2">
                <a href="<?php echo e(route('reports.export', request()->all())); ?>" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center">
                    <i class="fa-solid fa-file-excel mr-1.5"></i> Ekspor Excel (CSV)
                </a>
                <a href="<?php echo e(route('reports.print', request()->all())); ?>" target="_blank" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center">
                    <i class="fa-solid fa-print mr-1.5"></i> Cetak / Print PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Comprehensive Recap Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3.5">Karyawan</th>
                        <th class="px-4 py-3.5">Departemen</th>
                        <th class="px-3 py-3.5 text-center text-emerald-700">Tepat Waktu</th>
                        <th class="px-3 py-3.5 text-center text-amber-700">Terlambat</th>
                        <th class="px-3 py-3.5 text-center text-blue-700">WFH</th>
                        <th class="px-3 py-3.5 text-center text-pink-700">Sakit</th>
                        <th class="px-3 py-3.5 text-center text-purple-700">Cuti</th>
                        <th class="px-3 py-3.5 text-center text-indigo-700">Izin</th>
                        <th class="px-3 py-3.5 text-center text-rose-700">Alpa</th>
                        <th class="px-4 py-3.5 text-center">Menit Telat</th>
                        <th class="px-4 py-3.5 text-center">Total Jam</th>
                        <th class="px-4 py-3.5 text-center text-cyan-700">Lembur</th>
                        <th class="px-4 py-3.5 text-right">% Hadir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 py-3.5">
                            <span class="font-bold text-slate-900 block"><?php echo e($r['employee']->user->name); ?></span>
                            <span class="text-[11px] text-slate-400 font-mono"><?php echo e($r['employee']->employee_code); ?></span>
                        </td>
                        <td class="px-4 py-3.5 font-medium text-slate-700">
                            <?php echo e($r['employee']->department?->name ?? '-'); ?>

                        </td>
                        <td class="px-3 py-3.5 text-center font-bold text-emerald-600 bg-emerald-50/40">
                            <?php echo e($r['present']); ?>

                        </td>
                        <td class="px-3 py-3.5 text-center font-bold text-amber-600 bg-amber-50/40">
                            <?php echo e($r['late']); ?>

                        </td>
                        <td class="px-3 py-3.5 text-center font-medium text-blue-600">
                            <?php echo e($r['wfh']); ?>

                        </td>
                        <td class="px-3 py-3.5 text-center font-medium text-pink-600">
                            <?php echo e($r['sick']); ?>

                        </td>
                        <td class="px-3 py-3.5 text-center font-medium text-purple-600">
                            <?php echo e($r['leave']); ?>

                        </td>
                        <td class="px-3 py-3.5 text-center font-medium text-indigo-600">
                            <?php echo e($r['permission']); ?>

                        </td>
                        <td class="px-3 py-3.5 text-center font-bold text-rose-600 bg-rose-50/40">
                            <?php echo e($r['absent']); ?>

                        </td>
                        <td class="px-4 py-3.5 text-center font-mono">
                            <?php echo e($r['late_minutes'] > 0 ? $r['late_minutes'] . ' m' : '-'); ?>

                        </td>
                        <td class="px-4 py-3.5 text-center font-bold text-slate-800">
                            <?php echo e($r['work_hours']); ?> Jam
                        </td>
                        <td class="px-4 py-3.5 text-center font-bold text-cyan-600">
                            <?php echo e($r['overtime_hours'] > 0 ? $r['overtime_hours'] . ' Jam' : '-'); ?>

                        </td>
                        <td class="px-4 py-3.5 text-right font-extrabold <?php echo e($r['attendance_pct'] >= 90 ? 'text-emerald-600' : ($r['attendance_pct'] >= 75 ? 'text-amber-600' : 'text-rose-600')); ?>">
                            <?php echo e($r['attendance_pct']); ?>%
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="13" class="text-center py-10 text-slate-400">
                            Tidak ada data karyawan yang ditemukan.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/reports/index.blade.php ENDPATH**/ ?>