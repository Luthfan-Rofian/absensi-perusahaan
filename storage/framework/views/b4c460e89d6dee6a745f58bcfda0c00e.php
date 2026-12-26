<?php $__env->startSection('title', 'Monitoring & Kelola Absensi'); ?>
<?php $__env->startSection('page_title', 'Monitoring & Kelola Absensi'); ?>
<?php $__env->startSection('page_subtitle', 'Pantau kehadiran, foto selfie masuk/pulang, koordinat GPS, dan input absensi manual'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="attendanceMonitor()">

    <!-- Filter Card & Summary Pills -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
        
        <form method="GET" action="<?php echo e(route('attendance.index')); ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Cari Karyawan</label>
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Nama atau NIK..." 
                       class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tanggal Absensi</label>
                <input type="date" name="date" value="<?php echo e($date); ?>" 
                       class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Departemen</label>
                <select name="department_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                    <option value="">Semua Departemen</option>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($d->id); ?>" <?php echo e($departmentId == $d->id ? 'selected' : ''); ?>><?php echo e($d->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kantor Cabang</label>
                <select name="branch_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                    <option value="">Semua Cabang</option>
                    <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($b->id); ?>" <?php echo e($branchId == $b->id ? 'selected' : ''); ?>><?php echo e($b->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Status Kehadiran</label>
                <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="present" <?php echo e($status == 'present' ? 'selected' : ''); ?>>Tepat Waktu</option>
                    <option value="late" <?php echo e($status == 'late' ? 'selected' : ''); ?>>Terlambat</option>
                    <option value="early_leave" <?php echo e($status == 'early_leave' ? 'selected' : ''); ?>>Pulang Cepat</option>
                    <option value="wfh" <?php echo e($status == 'wfh' ? 'selected' : ''); ?>>WFH</option>
                    <option value="sick" <?php echo e($status == 'sick' ? 'selected' : ''); ?>>Sakit</option>
                    <option value="leave" <?php echo e($status == 'leave' ? 'selected' : ''); ?>>Cuti</option>
                    <option value="permission" <?php echo e($status == 'permission' ? 'selected' : ''); ?>>Izin</option>
                    <option value="absent" <?php echo e($status == 'absent' ? 'selected' : ''); ?>>Alpa</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 py-2 px-4 bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center justify-center">
                    <i class="fa-solid fa-filter mr-1.5"></i> Filter
                </button>
                <a href="<?php echo e(route('attendance.index')); ?>" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl" title="Reset">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>

        <!-- KPI Status Pills for Selected Date -->
        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-full font-semibold">
                    <i class="fa-solid fa-check mr-1"></i> Hadir: <strong><?php echo e($totalPresent); ?></strong>
                </span>
                <span class="px-3 py-1 bg-amber-50 text-amber-800 border border-amber-200 rounded-full font-semibold">
                    <i class="fa-solid fa-clock mr-1"></i> Terlambat: <strong><?php echo e($totalLate); ?></strong>
                </span>
                <span class="px-3 py-1 bg-pink-50 text-pink-800 border border-pink-200 rounded-full font-semibold">
                    <i class="fa-solid fa-heart-pulse mr-1"></i> Sakit: <strong><?php echo e($totalSick); ?></strong>
                </span>
                <span class="px-3 py-1 bg-purple-50 text-purple-800 border border-purple-200 rounded-full font-semibold">
                    <i class="fa-solid fa-umbrella-beach mr-1"></i> Cuti: <strong><?php echo e($totalLeave); ?></strong>
                </span>
            </div>

            <button @click="manualModal = true" class="px-4 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-bold shadow-sm flex items-center">
                <i class="fa-solid fa-plus mr-1.5"></i> Input Absen Manual
            </button>
        </div>

    </div>

    <!-- Attendance Records Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Selfie (In / Out)</th>
                        <th class="px-5 py-3.5">Karyawan</th>
                        <th class="px-5 py-3.5">Departemen</th>
                        <th class="px-5 py-3.5">Shift & Cabang</th>
                        <th class="px-5 py-3.5">Jam Masuk</th>
                        <th class="px-5 py-3.5">Jam Pulang</th>
                        <th class="px-5 py-3.5">Durasi</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Lokasi GPS</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center space-x-1.5">
                                <?php if($att->in_photo): ?>
                                    <img src="<?php echo e(asset('storage/' . $att->in_photo)); ?>" 
                                         alt="Selfie In" 
                                         @click='openPhoto("<?php echo e(asset('storage/' . $att->in_photo)); ?>", "Foto Masuk: <?php echo e(addslashes($att->employee->user->name)); ?>")'
                                         class="w-9 h-9 rounded-lg object-cover border border-emerald-200 shadow-sm cursor-pointer hover:ring-2 hover:ring-emerald-500 transition-all" title="Selfie Masuk">
                                <?php else: ?>
                                    <div class="w-9 h-9 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400" title="Tidak ada foto masuk">
                                        <i class="fa-regular fa-image text-[11px]"></i>
                                    </div>
                                <?php endif; ?>

                                <?php if($att->out_photo): ?>
                                    <img src="<?php echo e(asset('storage/' . $att->out_photo)); ?>" 
                                         alt="Selfie Out" 
                                         @click='openPhoto("<?php echo e(asset('storage/' . $att->out_photo)); ?>", "Foto Pulang: <?php echo e(addslashes($att->employee->user->name)); ?>")'
                                         class="w-9 h-9 rounded-lg object-cover border border-blue-200 shadow-sm cursor-pointer hover:ring-2 hover:ring-blue-500 transition-all" title="Selfie Pulang">
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-slate-900 block"><?php echo e($att->employee->user->name); ?></span>
                            <span class="text-[11px] text-slate-400 font-mono"><?php echo e($att->employee->employee_code); ?></span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-medium text-slate-700"><?php echo e($att->employee->department?->name ?? '-'); ?></span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="block text-slate-700 font-medium"><?php echo e($att->shift?->name ?? 'Regular'); ?></span>
                            <span class="text-[11px] text-slate-400"><?php echo e($att->branch?->name ?? '-'); ?></span>
                        </td>
                        <td class="px-5 py-3.5 font-bold font-mono text-slate-800">
                            <?php echo e($att->check_in_time_formatted); ?> WIB
                        </td>
                        <td class="px-5 py-3.5 font-mono text-slate-700">
                            <?php echo e($att->check_out_time_formatted); ?> WIB
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-700">
                            <?php echo e($att->work_duration_formatted); ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <?php echo $att->status_badge; ?>

                            <?php if($att->in_notes): ?>
                                <p class="text-[10px] text-slate-400 mt-0.5 truncate max-w-[150px]" title="<?php echo e($att->in_notes); ?>">
                                    <?php echo e($att->in_notes); ?>

                                </p>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5">
                            <?php if($att->in_latitude && $att->in_longitude): ?>
                                <button type="button"
                                        @click='openGpsMap("<?php echo e(addslashes($att->employee->user->name)); ?>", <?php echo e($att->in_latitude); ?>, <?php echo e($att->in_longitude); ?>, <?php echo e($att->branch?->latitude ?? $att->in_latitude); ?>, <?php echo e($att->branch?->longitude ?? $att->in_longitude); ?>, <?php echo e($att->branch?->radius_meters ?? 100); ?>, "<?php echo e(addslashes($att->branch?->name ?? 'Kantor')); ?>")'
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold transition-colors <?php echo e(($att->in_distance_meters ?? 0) <= ($att->branch?->radius_meters ?? 100) ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 hover:bg-rose-100'); ?>">
                                    <i class="fa-solid fa-map-pin mr-1"></i> <?php echo e($att->in_distance_meters ?? 0); ?> m
                                </button>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form method="POST" action="<?php echo e(route('attendance.destroy', $att)); ?>" onsubmit="return confirm('Hapus catatan absensi ini?')" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="text-center py-12 text-slate-400">
                            <i class="fa-regular fa-folder-open text-4xl mb-2 text-slate-300 block"></i>
                            Tidak ada data presensi yang sesuai dengan filter pencarian.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($attendances->hasPages()): ?>
        <div class="p-4 border-t border-slate-100">
            <?php echo e($attendances->links()); ?>

        </div>
        <?php endif; ?>
    </div>

    <!-- MODAL: PREVIEW FOTO SELFIE -->
    <div x-show="photoModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl p-6" @click.outside="photoModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-sm font-bold text-slate-800" x-text="activePhotoTitle"></h3>
                <button @click="photoModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200">
                <img :src="activePhoto" class="w-full h-auto object-cover max-h-[70vh]">
            </div>
        </div>
    </div>

    <!-- MODAL: PREVIEW PETA GPS -->
    <div x-show="gpsModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl p-6" @click.outside="gpsModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-800" x-text="'Titik Lokasi Presensi: ' + gpsEmployee"></h3>
                    <p class="text-[11px] text-slate-500 font-mono" x-text="gpsCoordsText"></p>
                </div>
                <button @click="gpsModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div id="monitorGpsMap" class="w-full h-72 rounded-2xl border border-slate-200 overflow-hidden shadow-inner"></div>
        </div>
    </div>

    <!-- MODAL: INPUT ABSENSI MANUAL -->
    <div x-show="manualModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl p-6" @click.outside="manualModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-bold text-slate-800">Input Presensi Manual</h3>
                <button @click="manualModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form method="POST" action="<?php echo e(route('attendance.manual')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Pilih Karyawan</label>
                    <select name="employee_id" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white">
                        <option value="">-- Pilih Karyawan --</option>
                        <?php $__currentLoopData = \App\Models\Employee::with('user')->where('is_active', true)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($emp->id); ?>"><?php echo e($emp->user->name); ?> (<?php echo e($emp->employee_code); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal</label>
                        <input type="date" name="date" required value="<?php echo e($date); ?>" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status</label>
                        <select name="status" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                            <option value="present">Hadir (Tepat Waktu)</option>
                            <option value="late">Terlambat</option>
                            <option value="wfh">WFH</option>
                            <option value="sick">Sakit</option>
                            <option value="leave">Cuti</option>
                            <option value="permission">Izin</option>
                            <option value="absent">Alpa</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jam Masuk</label>
                        <input type="time" name="check_in_time" value="08:00" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jam Pulang</label>
                        <input type="time" name="check_out_time" value="17:00" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alasan / Catatan Manual</label>
                    <input type="text" name="notes" placeholder="Contoh: Kendala perangkat seluler, tugas dinas luar" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <button type="button" @click="manualModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-600/30">Simpan Presensi</button>
                </div>
            </form>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let monitorMap, monitorOfficeMarker, monitorUserMarker, monitorCircle;

    function attendanceMonitor() {
        return {
            manualModal: false,
            photoModal: false,
            activePhoto: '',
            activePhotoTitle: '',
            gpsModal: false,
            gpsEmployee: '',
            gpsCoordsText: '',
            openPhoto(url, title) {
                this.activePhoto = url;
                this.activePhotoTitle = title;
                this.photoModal = true;
            },
            openGpsMap(name, uLat, uLng, oLat, oLng, radius, branchName) {
                this.gpsEmployee = name;
                this.gpsCoordsText = `Lat: ${uLat.toFixed(6)}, Lng: ${uLng.toFixed(6)}`;
                this.gpsModal = true;
                this.$nextTick(() => {
                    if (!monitorMap) {
                        monitorMap = L.map('monitorGpsMap').setView([uLat, uLng], 16);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(monitorMap);
                    } else {
                        monitorMap.setView([uLat, uLng], 16);
                    }

                    if (monitorOfficeMarker) monitorMap.removeLayer(monitorOfficeMarker);
                    if (monitorUserMarker) monitorMap.removeLayer(monitorUserMarker);
                    if (monitorCircle) monitorMap.removeLayer(monitorCircle);

                    monitorOfficeMarker = L.marker([oLat, oLng]).addTo(monitorMap).bindPopup(`<b>${branchName}</b>`);
                    monitorCircle = L.circle([oLat, oLng], { color: '#4f46e5', fillColor: '#6366f1', fillOpacity: 0.15, radius }).addTo(monitorMap);
                    const userIcon = L.divIcon({
                        className: 'custom-user-pin',
                        html: '<div style="background-color:#10b981;width:16px;height:16px;border-radius:50%;border:3px solid white;box-shadow:0 0 8px rgba(0,0,0,0.4);"></div>',
                        iconSize: [16, 16],
                        iconAnchor: [8, 8]
                    });
                    monitorUserMarker = L.marker([uLat, uLng], { icon: userIcon }).addTo(monitorMap).bindPopup(`<b>${name}</b>`).openPopup();

                    setTimeout(() => monitorMap.invalidateSize(), 150);
                });
            }
        };
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/attendance/index.blade.php ENDPATH**/ ?>