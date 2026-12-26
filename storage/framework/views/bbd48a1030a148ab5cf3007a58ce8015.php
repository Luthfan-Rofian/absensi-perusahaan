<?php $__env->startSection('title', 'Dashboard Karyawan'); ?>
<?php $__env->startSection('page_title', 'Presensi Saya'); ?>
<?php $__env->startSection('page_subtitle', 'Portal mandiri presensi, cuti, dan jadwal kerja Anda'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Welcome Hero Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 opacity-10 text-white pointer-events-none">
            <i class="fa-solid fa-fingerprint text-[200px]"></i>
        </div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center space-x-4 sm:space-x-5">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-400 border-2 border-indigo-400/40 flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-indigo-600/30 shrink-0">
                    <?php echo e(substr($employee->user->name, 0, 2)); ?>

                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-white"><?php echo e($employee->user->name); ?></h2>
                        <?php echo $employee->status_badge; ?>

                    </div>
                    <p class="text-indigo-200 text-xs sm:text-sm mt-0.5"><?php echo e($employee->position); ?> • <?php echo e($employee->department?->name ?? 'Semua Departemen'); ?></p>
                    <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-slate-300">
                        <span class="inline-flex items-center"><i class="fa-solid fa-id-badge mr-1.5 text-indigo-400"></i> NIK: <?php echo e($employee->employee_code); ?></span>
                        <span class="inline-flex items-center"><i class="fa-solid fa-building mr-1.5 text-indigo-400"></i> <?php echo e($branch?->name ?? 'Pusat'); ?></span>
                        <span class="inline-flex items-center"><i class="fa-solid fa-clock mr-1.5 text-indigo-400"></i> <?php echo e($shift?->name ?? 'Regular'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Digital Clock Badge -->
            <div class="bg-white/10 backdrop-blur-md border border-white/10 p-4 rounded-2xl text-center shrink-0">
                <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-300">Waktu Server (WIB)</p>
                <p class="text-2xl font-extrabold tracking-wider font-mono text-white mt-0.5" id="emp-live-clock">--:--:--</p>
                <p class="text-[11px] text-slate-300 mt-0.5"><?php echo e(\Carbon\Carbon::now()->translatedFormat('l, d F Y')); ?></p>
            </div>
        </div>
    </div>

    <!-- Today's Attendance Action Hero Widget -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
            
            <div class="space-y-2 text-center lg:text-left">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Status Presensi Hari Ini</span>
                
                <?php if(!$todayAttendance || !$todayAttendance->check_in_at): ?>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-800">Anda Belum Melakukan Absen Masuk</h3>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-xl">
                        Jadwal shift Anda dimulai pukul <strong class="text-slate-700"><?php echo e($shift ? substr($shift->start_time, 0, 5) : '08:00'); ?> WIB</strong>. Pastikan Anda berada dalam radius kantor dan aktifkan kamera selfie.
                    </p>
                <?php elseif(!$todayAttendance->check_out_at): ?>
                    <div class="flex items-center justify-center lg:justify-start space-x-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-800">Sedang Bekerja (Checked In)</h3>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Absen masuk dicatat pukul <strong class="text-emerald-600 font-mono"><?php echo e($todayAttendance->check_in_at->format('H:i')); ?> WIB</strong> (<?php echo $todayAttendance->status_badge; ?>). Shift berakhir pukul <strong class="text-slate-700"><?php echo e($shift ? substr($shift->end_time, 0, 5) : '17:00'); ?> WIB</strong>.
                    </p>
                <?php else: ?>
                    <div class="flex items-center justify-center lg:justify-start space-x-2">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-2xl"></i>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-800">Presensi Hari Ini Selesai</h3>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Masuk: <strong class="font-mono"><?php echo e($todayAttendance->check_in_at->format('H:i')); ?></strong> • Pulang: <strong class="font-mono"><?php echo e($todayAttendance->check_out_at->format('H:i')); ?></strong> • Total Durasi: <strong class="text-indigo-600"><?php echo e($todayAttendance->work_duration_formatted); ?></strong>.
                    </p>
                <?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-center">
                <?php if(!$todayAttendance || !$todayAttendance->check_in_at): ?>
                    <a href="<?php echo e(route('attendance.checkin')); ?>" 
                       class="w-full sm:w-auto px-8 py-4 bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-emerald-600/30 transition-all flex items-center justify-center space-x-3">
                        <i class="fa-solid fa-camera-retro text-lg"></i>
                        <span>Absen Masuk Sekarang</span>
                    </a>
                <?php elseif(!$todayAttendance->check_out_at): ?>
                    <a href="<?php echo e(route('attendance.checkout')); ?>" 
                       class="w-full sm:w-auto px-8 py-4 bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-blue-600/30 transition-all flex items-center justify-center space-x-3">
                        <i class="fa-solid fa-arrow-right-from-bracket text-lg"></i>
                        <span>Absen Pulang Sekarang</span>
                    </a>
                <?php else: ?>
                    <div class="px-6 py-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-bold flex items-center">
                        <i class="fa-solid fa-badge-check text-emerald-600 text-lg mr-2"></i>
                        Terima kasih atas kerja keras Anda hari ini!
                    </div>
                <?php endif; ?>

                <a href="<?php echo e(route('attendance.my')); ?>" class="px-5 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-2xl transition-colors">
                    <i class="fa-solid fa-calendar-days mr-1.5"></i> Riwayat Bulan Ini
                </a>
            </div>

        </div>
    </div>

    <!-- Monthly Stats Summary Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-400 uppercase">Hadir Bulan Ini</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>
            <h3 class="text-2xl font-extrabold text-slate-800"><?php echo e($monthPresent); ?> <span class="text-xs font-normal text-slate-400">Hari</span></h3>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-400 uppercase">Terlambat</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>
            <h3 class="text-2xl font-extrabold text-slate-800"><?php echo e($monthLate); ?> <span class="text-xs font-normal text-slate-400">Kali</span></h3>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-400 uppercase">Total Jam Kerja</span>
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
            <h3 class="text-2xl font-extrabold text-slate-800"><?php echo e($totalWorkHours); ?> <span class="text-xs font-normal text-slate-400">Jam</span></h3>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-400 uppercase">Sisa Cuti Tahunan</span>
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-umbrella-beach"></i>
                </div>
            </div>
            <h3 class="text-2xl font-extrabold text-slate-800"><?php echo e($employee->remaining_leave_quota); ?> <span class="text-xs font-normal text-slate-400">Hari</span></h3>
        </div>

    </div>

    <!-- Quick Shortcuts & Recent Personal Attendance -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Quick Request Forms Shortcuts -->
        <div class="space-y-4">
            
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Cuti, Izin & Sakit</h4>
                        <p class="text-xs text-slate-500">Ajukan permohonan ketidakhadiran</p>
                    </div>
                </div>
                <p class="text-xs text-slate-600 mb-4">Sisa kuota cuti tahunan Anda: <strong><?php echo e($employee->remaining_leave_quota); ?> hari</strong>.</p>
                <a href="<?php echo e(route('leaves.index')); ?>" class="w-full py-2.5 bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold text-xs rounded-xl transition-colors block text-center">
                    Ajukan Cuti / Sakit Sekarang
                </a>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Lembur Kerja</h4>
                        <p class="text-xs text-slate-500">Form pengajuan jam kerja lembur</p>
                    </div>
                </div>
                <p class="text-xs text-slate-600 mb-4">Ajukan lembur kerja sebelum pelaksanaan tugas lembur.</p>
                <a href="<?php echo e(route('overtimes.index')); ?>" class="w-full py-2.5 bg-cyan-50 hover:bg-cyan-100 text-cyan-700 font-bold text-xs rounded-xl transition-colors block text-center">
                    Ajukan Lembur
                </a>
            </div>

        </div>

        <!-- Right: Recent 7 Days Logs -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Aktivitas Presensi Terakhir</h3>
                    <p class="text-xs text-slate-500">Catatan 7 hari kerja terakhir Anda</p>
                </div>
                <a href="<?php echo e(route('attendance.my')); ?>" class="text-xs font-semibold text-brand-600 hover:text-brand-700">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Jam Masuk</th>
                            <th class="px-5 py-3">Jam Pulang</th>
                            <th class="px-5 py-3">Total Durasi</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $recentAttendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-3 font-semibold text-slate-800">
                                <?php echo e($r->date->translatedFormat('d M Y')); ?>

                            </td>
                            <td class="px-5 py-3 font-mono font-bold text-slate-700">
                                <?php echo e($r->check_in_time_formatted); ?>

                            </td>
                            <td class="px-5 py-3 font-mono">
                                <?php echo e($r->check_out_time_formatted); ?>

                            </td>
                            <td class="px-5 py-3 font-semibold">
                                <?php echo e($r->work_duration_formatted); ?>

                            </td>
                            <td class="px-5 py-3">
                                <?php echo $r->status_badge; ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-6 text-slate-400">
                                Belum ada data absensi.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function updateEmpClock() {
        const el = document.getElementById('emp-live-clock');
        if (!el) return;
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        el.textContent = `${h}:${m}:${s}`;
    }
    setInterval(updateEmpClock, 1000);
    updateEmpClock();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/dashboard/employee.blade.php ENDPATH**/ ?>