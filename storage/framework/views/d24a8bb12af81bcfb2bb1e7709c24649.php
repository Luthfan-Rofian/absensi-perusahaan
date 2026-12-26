<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('page_title', 'Dashboard Manajemen'); ?>
<?php $__env->startSection('page_subtitle', 'Monitoring kehadiran karyawan real-time hari ini: ' . \Carbon\Carbon::now()->translatedFormat('l, d F Y')); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        <!-- Total Karyawan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Karyawan</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1"><?php echo e($totalEmployees); ?></h3>
                <p class="text-[11px] text-slate-500 mt-1">Aktif di seluruh cabang</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Hadir Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Hadir Hari Ini</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1"><?php echo e($presentCount); ?></h3>
                <span class="inline-flex items-center text-[11px] text-emerald-600 font-semibold mt-1">
                    <i class="fa-solid fa-arrow-trend-up mr-1"></i> <?php echo e($attendanceRate); ?>% kehadiran
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <!-- Terlambat -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-amber-500 uppercase tracking-wider">Terlambat</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1"><?php echo e($lateCount); ?></h3>
                <p class="text-[11px] text-slate-500 mt-1">> toleransi shift</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-user-clock"></i>
            </div>
        </div>

        <!-- Izin / Cuti / Sakit -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-sky-500 uppercase tracking-wider">Izin / Cuti</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1"><?php echo e($todayLeaves); ?></h3>
                <p class="text-[11px] text-slate-500 mt-1">Telah disetujui HR</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-file-medical"></i>
            </div>
        </div>

        <!-- Belum Hadir / Alpa -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-rose-500 uppercase tracking-wider">Belum Hadir</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1"><?php echo e($absentCount); ?></h3>
                <p class="text-[11px] text-slate-500 mt-1">Belum melakukan presensi</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-user-xmark"></i>
            </div>
        </div>

    </div>

    <!-- Attendance Rate Progress Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Tingkat Partisipasi Kehadiran Hari Ini</span>
            <span class="text-sm font-extrabold text-brand-600"><?php echo e($attendanceRate); ?>% (<?php echo e($presentCount); ?> dari <?php echo e($totalEmployees); ?> Karyawan)</span>
        </div>
        <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden flex">
            <div class="bg-emerald-500 h-full transition-all duration-500" style="width: <?php echo e($totalEmployees > 0 ? ($onTimeCount / $totalEmployees) * 100 : 0); ?>%" title="Tepat Waktu: <?php echo e($onTimeCount); ?>"></div>
            <div class="bg-amber-400 h-full transition-all duration-500" style="width: <?php echo e($totalEmployees > 0 ? ($lateCount / $totalEmployees) * 100 : 0); ?>%" title="Terlambat: <?php echo e($lateCount); ?>"></div>
            <div class="bg-blue-400 h-full transition-all duration-500" style="width: <?php echo e($totalEmployees > 0 ? ($wfhCount / $totalEmployees) * 100 : 0); ?>%" title="WFH: <?php echo e($wfhCount); ?>"></div>
            <div class="bg-sky-400 h-full transition-all duration-500" style="width: <?php echo e($totalEmployees > 0 ? ($todayLeaves / $totalEmployees) * 100 : 0); ?>%" title="Cuti/Izin: <?php echo e($todayLeaves); ?>"></div>
        </div>
        <div class="flex flex-wrap gap-4 mt-3 text-xs text-slate-600">
            <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-1.5"></span> Tepat Waktu: <?php echo e($onTimeCount); ?></span>
            <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-amber-400 mr-1.5"></span> Terlambat: <?php echo e($lateCount); ?></span>
            <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-blue-400 mr-1.5"></span> WFH: <?php echo e($wfhCount); ?></span>
            <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-sky-400 mr-1.5"></span> Cuti/Sakit: <?php echo e($todayLeaves); ?></span>
            <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-slate-300 mr-1.5"></span> Belum Hadir: <?php echo e($absentCount); ?></span>
        </div>
    </div>

    <!-- Charts and Pending Approvals Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- 7-Day Trend Chart -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Tren Kehadiran (7 Hari Terakhir)</h3>
                    <p class="text-xs text-slate-500">Statistik perbandingan hadir tepat waktu vs terlambat</p>
                </div>
                <a href="<?php echo e(route('reports.index')); ?>" class="text-xs font-semibold text-brand-600 hover:text-brand-700 flex items-center">
                    Lihat Rekap Lengkap <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
                </a>
            </div>
            <div class="h-64">
                <canvas id="attendanceTrendChart"></canvas>
            </div>
        </div>

        <!-- Pending Approvals Widget -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-800">Menunggu Persetujuan</h3>
                <span class="bg-amber-100 text-amber-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                    <?php echo e($pendingLeaves->count() + $pendingOvertimes->count()); ?> Permohonan
                </span>
            </div>

            <!-- Pending Leaves List -->
            <div class="space-y-3 flex-1 overflow-y-auto max-h-72 custom-scrollbar">
                <?php if($pendingLeaves->isEmpty() && $pendingOvertimes->isEmpty()): ?>
                    <div class="text-center py-10">
                        <i class="fa-solid fa-circle-check text-slate-300 text-4xl mb-2"></i>
                        <p class="text-xs text-slate-400 font-medium">Semua permohonan telah ditinjau!</p>
                    </div>
                <?php else: ?>
                    <?php $__currentLoopData = $pendingLeaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-3 bg-slate-50 hover:bg-slate-100 rounded-xl border border-slate-200/60 transition-colors flex items-start justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                                <?php echo e($pl->type_label); ?>

                            </span>
                            <p class="text-xs font-bold text-slate-800 mt-1"><?php echo e($pl->employee->user->name); ?></p>
                            <p class="text-[11px] text-slate-500"><?php echo e($pl->start_date->format('d M')); ?> - <?php echo e($pl->end_date->format('d M Y')); ?> (<?php echo e($pl->total_days); ?> hari)</p>
                        </div>
                        <a href="<?php echo e(route('leaves.admin')); ?>" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold p-1">
                            Tinjau
                        </a>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php $__currentLoopData = $pendingOvertimes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-3 bg-slate-50 hover:bg-slate-100 rounded-xl border border-slate-200/60 transition-colors flex items-start justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-cyan-600 bg-cyan-50 px-2 py-0.5 rounded border border-cyan-200">
                                Lembur (<?php echo e($po->duration_hours); ?> Jam)
                            </span>
                            <p class="text-xs font-bold text-slate-800 mt-1"><?php echo e($po->employee->user->name); ?></p>
                            <p class="text-[11px] text-slate-500"><?php echo e($po->date->format('d M Y')); ?> • <?php echo e(substr($po->start_time,0,5)); ?>-<?php echo e(substr($po->end_time,0,5)); ?></p>
                        </div>
                        <a href="<?php echo e(route('overtimes.admin')); ?>" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold p-1">
                            Tinjau
                        </a>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>

            <div class="pt-4 border-t border-slate-100 mt-auto">
                <a href="<?php echo e(route('leaves.admin')); ?>" class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors text-center block">
                    Buka Panel Persetujuan
                </a>
            </div>
        </div>

    </div>

    <!-- Live Real-Time Today Attendance Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-800">Log Presensi Hari Ini (Live Feed)</h3>
                <p class="text-xs text-slate-500">Daftar kehadiran real-time tercatat hari ini</p>
            </div>
            <a href="<?php echo e(route('attendance.index')); ?>" class="inline-flex items-center justify-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition-colors">
                <i class="fa-solid fa-list-check mr-2"></i> Buka Manajemen Absensi Lengkap
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50/80 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Foto Masuk</th>
                        <th class="px-5 py-3.5">Karyawan</th>
                        <th class="px-5 py-3.5">Departemen & Cabang</th>
                        <th class="px-5 py-3.5">Jam Masuk</th>
                        <th class="px-5 py-3.5">Jam Pulang</th>
                        <th class="px-5 py-3.5">Durasi Kerja</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Jarak Kantor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $recentAttendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5">
                            <?php if($att->in_photo): ?>
                                <img src="<?php echo e(asset('storage/' . $att->in_photo)); ?>" alt="Selfie" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shadow-sm cursor-pointer hover:scale-110 transition-transform" onclick="window.open('<?php echo e(asset('storage/' . $att->in_photo)); ?>')">
                            <?php else: ?>
                                <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                                    <i class="fa-regular fa-image"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 font-medium text-slate-800">
                            <span class="font-bold text-slate-900 block"><?php echo e($att->employee->user->name); ?></span>
                            <span class="text-[11px] text-slate-400 font-mono"><?php echo e($att->employee->employee_code); ?></span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="block font-medium text-slate-700"><?php echo e($att->employee->department?->name ?? '-'); ?></span>
                            <span class="text-[11px] text-slate-400"><?php echo e($att->branch?->name ?? '-'); ?></span>
                        </td>
                        <td class="px-5 py-3.5 font-bold text-slate-800 font-mono">
                            <?php echo e($att->check_in_time_formatted); ?> WIB
                        </td>
                        <td class="px-5 py-3.5 font-mono">
                            <?php echo e($att->check_out_time_formatted); ?> WIB
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-700">
                            <?php echo e($att->work_duration_formatted); ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <?php echo $att->status_badge; ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <?php if($att->in_distance_meters !== null): ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold <?php echo e($att->in_distance_meters <= ($att->branch?->radius_meters ?? 100) ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'); ?>">
                                    <i class="fa-solid fa-location-dot mr-1"></i> <?php echo e($att->in_distance_meters); ?> m
                                </span>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-8 text-slate-400 text-xs">
                            Belum ada karyawan yang melakukan presensi hari ini.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('attendanceTrendChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($chartDates); ?>,
                datasets: [
                    {
                        label: 'Hadir Tepat Waktu',
                        data: <?php echo json_encode($chartPresent); ?>,
                        backgroundColor: '#10b981',
                        borderRadius: 6,
                    },
                    {
                        label: 'Terlambat',
                        data: <?php echo json_encode($chartLate); ?>,
                        backgroundColor: '#f59e0b',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 12, font: { family: 'Plus Jakarta Sans', size: 11 } }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 }
                    }
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>