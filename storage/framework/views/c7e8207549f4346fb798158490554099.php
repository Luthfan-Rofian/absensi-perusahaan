<?php $__env->startSection('title', 'Profil Karyawan: ' . $employee->user->name); ?>
<?php $__env->startSection('page_title', 'Detail Karyawan: ' . $employee->user->name); ?>
<?php $__env->startSection('page_subtitle', 'Informasi profil lengkap, penugasan, riwayat presensi, dan cuti'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{ tab: 'attendance' }">

    <!-- Profile Header Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="flex items-center space-x-5">
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-500 text-white font-extrabold text-2xl flex items-center justify-center shadow-lg shadow-brand-500/30 shrink-0">
                <?php echo e(substr($employee->user->name, 0, 2)); ?>

            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-800"><?php echo e($employee->user->name); ?></h2>
                    <?php echo $employee->status_badge; ?>

                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    <?php echo e($employee->position); ?> • <?php echo e($employee->department?->name ?? 'Tanpa Departemen'); ?>

                </p>
                <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-slate-600">
                    <span><i class="fa-solid fa-id-badge text-slate-400 mr-1"></i> NIK: <strong class="font-mono"><?php echo e($employee->employee_code); ?></strong></span>
                    <span><i class="fa-regular fa-envelope text-slate-400 mr-1"></i> <?php echo e($employee->user->email); ?></span>
                    <span><i class="fa-solid fa-phone text-slate-400 mr-1"></i> <?php echo e($employee->phone ?: '-'); ?></span>
                </div>
            </div>
        </div>

        <div class="flex items-center space-x-3 w-full md:w-auto">
            <a href="<?php echo e(route('employees.edit', $employee)); ?>" class="flex-1 md:flex-none px-5 py-2.5 bg-brand-600 hover:bg-brand-500 text-white rounded-xl text-xs font-bold shadow-md shadow-brand-600/30 transition-all text-center">
                <i class="fa-regular fa-pen-to-square mr-1.5"></i> Edit Karyawan
            </a>
            <a href="<?php echo e(route('employees.index')); ?>" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                Kembali
            </a>
        </div>
    </div>

    <!-- Quick Stat Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Kantor Cabang</p>
            <p class="text-sm font-bold text-slate-800 mt-1 truncate"><?php echo e($employee->branch?->name ?? '-'); ?></p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Shift Kerja</p>
            <p class="text-sm font-bold text-slate-800 mt-1 truncate"><?php echo e($employee->shift?->name ?? 'Regular Pagi'); ?></p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Total Kehadiran</p>
            <p class="text-sm font-extrabold text-emerald-600 mt-1"><?php echo e($totalPresent); ?> Kali Tercatat</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Sisa Kuota Cuti</p>
            <p class="text-sm font-extrabold text-purple-600 mt-1"><?php echo e($employee->remaining_leave_quota); ?> Hari</p>
        </div>
    </div>

    <!-- Tabbed Logs (Attendance, Leaves, Overtimes) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="border-b border-slate-100 px-6 pt-4 flex space-x-6 text-xs font-bold">
            <button @click="tab = 'attendance'" :class="tab === 'attendance' ? 'text-brand-600 border-b-2 border-brand-600 pb-3' : 'text-slate-400 hover:text-slate-600 pb-3'">
                <i class="fa-solid fa-calendar-check mr-1.5"></i> Riwayat Absensi (20 Terakhir)
            </button>
            <button @click="tab = 'leaves'" :class="tab === 'leaves' ? 'text-brand-600 border-b-2 border-brand-600 pb-3' : 'text-slate-400 hover:text-slate-600 pb-3'">
                <i class="fa-solid fa-file-signature mr-1.5"></i> Pengajuan Cuti & Izin
            </button>
            <button @click="tab = 'overtimes'" :class="tab === 'overtimes' ? 'text-brand-600 border-b-2 border-brand-600 pb-3' : 'text-slate-400 hover:text-slate-600 pb-3'">
                <i class="fa-solid fa-clock-rotate-left mr-1.5"></i> Riwayat Lembur
            </button>
        </div>

        <!-- Tab 1: Attendance -->
        <div x-show="tab === 'attendance'" class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Jam Masuk</th>
                        <th class="px-5 py-3">Jam Pulang</th>
                        <th class="px-5 py-3">Durasi</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Jarak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3 font-semibold text-slate-800"><?php echo e($a->date->translatedFormat('d M Y')); ?></td>
                        <td class="px-5 py-3 font-mono font-bold"><?php echo e($a->check_in_time_formatted); ?></td>
                        <td class="px-5 py-3 font-mono"><?php echo e($a->check_out_time_formatted); ?></td>
                        <td class="px-5 py-3"><?php echo e($a->work_duration_formatted); ?></td>
                        <td class="px-5 py-3"><?php echo $a->status_badge; ?></td>
                        <td class="px-5 py-3"><?php echo e($a->in_distance_meters !== null ? $a->in_distance_meters . 'm' : '-'); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center py-6 text-slate-400">Belum ada riwayat absensi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Tab 2: Leaves -->
        <div x-show="tab === 'leaves'" class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Jenis</th>
                        <th class="px-5 py-3">Periode</th>
                        <th class="px-5 py-3">Durasi</th>
                        <th class="px-5 py-3">Alasan</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $leaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3 font-bold text-slate-800"><?php echo e($l->type_label); ?></td>
                        <td class="px-5 py-3"><?php echo e($l->start_date->format('d/m/Y')); ?> - <?php echo e($l->end_date->format('d/m/Y')); ?></td>
                        <td class="px-5 py-3 font-bold"><?php echo e($l->total_days); ?> Hari</td>
                        <td class="px-5 py-3 max-w-xs truncate"><?php echo e($l->reason); ?></td>
                        <td class="px-5 py-3"><?php echo $l->status_badge; ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center py-6 text-slate-400">Belum ada pengajuan cuti.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Tab 3: Overtimes -->
        <div x-show="tab === 'overtimes'" class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Jam Lembur</th>
                        <th class="px-5 py-3">Durasi</th>
                        <th class="px-5 py-3">Alasan</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $overtimes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3 font-bold text-slate-800"><?php echo e($o->date->translatedFormat('d M Y')); ?></td>
                        <td class="px-5 py-3 font-mono"><?php echo e(substr($o->start_time,0,5)); ?> - <?php echo e(substr($o->end_time,0,5)); ?></td>
                        <td class="px-5 py-3 font-bold text-cyan-600"><?php echo e($o->duration_hours); ?> Jam</td>
                        <td class="px-5 py-3 max-w-xs truncate"><?php echo e($o->reason); ?></td>
                        <td class="px-5 py-3"><?php echo $o->status_badge; ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center py-6 text-slate-400">Belum ada riwayat lembur.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/employees/show.blade.php ENDPATH**/ ?>