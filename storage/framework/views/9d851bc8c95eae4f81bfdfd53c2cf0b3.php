<?php $__env->startSection('title', 'Master Jadwal Shift Kerja'); ?>
<?php $__env->startSection('page_title', 'Master Jadwal Shift Kerja'); ?>
<?php $__env->startSection('page_subtitle', 'Atur jam mulai kerja, jam pulang, dan batas toleransi keterlambatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{ createModal: false, editModal: false, activeShift: { id: '', name: '', start_time: '08:00', end_time: '17:00', late_tolerance_minutes: 15, is_night_shift: false, is_active: true, description: '' } }">

    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-slate-800">Daftar Jadwal Shift</h3>
            <p class="text-xs text-slate-500">Total: <?php echo e($shifts->count()); ?> Pola Jadwal Shift</p>
        </div>
        <button @click="createModal = true" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-500 text-white rounded-2xl text-xs font-bold shadow-md shadow-brand-600/30 flex items-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Shift</span>
        </button>
    </div>

    <!-- Shifts Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $shifts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full text-xs font-bold">
                        <?php echo e($s->employees_count); ?> Karyawan
                    </span>
                    <div class="flex items-center space-x-1">
                        <button type="button"
                                @click='activeShift = { id: "<?php echo e($s->id); ?>", name: <?php echo json_encode($s->name, 15, 512) ?>, start_time: "<?php echo e(substr($s->start_time, 0, 5)); ?>", end_time: "<?php echo e(substr($s->end_time, 0, 5)); ?>", late_tolerance_minutes: <?php echo e($s->late_tolerance_minutes); ?>, is_night_shift: <?php echo e($s->is_night_shift ? "true" : "false"); ?>, is_active: <?php echo e($s->is_active ? "true" : "false"); ?>, description: <?php echo json_encode($s->description ?? "", 15, 512) ?> }; editModal = true'
                                class="p-1.5 text-slate-400 hover:text-brand-600 rounded-lg hover:bg-brand-50" title="Edit Shift">
                            <i class="fa-regular fa-pen-to-square text-sm"></i>
                        </button>
                        <form method="POST" action="<?php echo e(route('shifts.destroy', $s)); ?>" onsubmit="return confirm('Hapus shift <?php echo e(addslashes($s->name)); ?>?')" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50" title="Hapus Shift">
                                <i class="fa-regular fa-trash-can text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <h4 class="text-base font-bold text-slate-800"><?php echo e($s->name); ?></h4>
                <p class="text-xs text-slate-500 mt-1 mb-4"><?php echo e($s->description ?: 'Shift kerja standar.'); ?></p>

                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Jam Masuk:</span>
                        <span class="font-bold text-slate-800 font-mono text-sm"><?php echo e(substr($s->start_time, 0, 5)); ?> WIB</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Jam Pulang:</span>
                        <span class="font-bold text-slate-800 font-mono text-sm"><?php echo e(substr($s->end_time, 0, 5)); ?> WIB</span>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-200/60">
                        <span class="text-slate-500">Toleransi Telat:</span>
                        <span class="font-bold text-amber-600 font-mono"><?php echo e($s->late_tolerance_minutes); ?> Menit</span>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-400 flex items-center justify-between">
                <span><?php echo e($s->is_night_shift ? '🌙 Shift Malam (Lintas Hari)' : '☀️ Shift Pagi/Siang'); ?></span>
                <?php if($s->is_active): ?>
                    <span class="text-emerald-600 font-bold">Aktif</span>
                <?php else: ?>
                    <span class="text-slate-400 font-bold">Nonaktif</span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-3 text-center py-12 text-slate-400 bg-white rounded-3xl border border-slate-200/80">
            Belum ada jadwal shift.
        </div>
        <?php endif; ?>
    </div>

    <!-- MODAL CREATE SHIFT -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl p-6" @click.outside="createModal = false">
            <h3 class="text-base font-bold text-slate-800 mb-4">Tambah Jadwal Shift Baru</h3>
            <form method="POST" action="<?php echo e(route('shifts.store')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Shift *</label>
                    <input type="text" name="name" required placeholder="Contoh: Shift Malam Operasional" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jam Mulai (Masuk) *</label>
                        <input type="time" name="start_time" required value="08:00" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jam Selesai (Pulang) *</label>
                        <input type="time" name="end_time" required value="17:00" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Toleransi Keterlambatan (Menit) *</label>
                    <input type="number" name="late_tolerance_minutes" required min="0" max="120" value="15" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-amber-600">
                </div>

                <label class="flex items-center text-xs text-slate-700 font-semibold cursor-pointer">
                    <input type="checkbox" name="is_night_shift" value="1" class="w-4 h-4 rounded border-slate-300 text-brand-600">
                    <span class="ml-2">Shift Malam (Jam pulang melewati tengah malam)</span>
                </label>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold shadow-md shadow-brand-600/30">Simpan Shift</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT SHIFT -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl p-6" @click.outside="editModal = false">
            <h3 class="text-base font-bold text-slate-800 mb-4">Edit Jadwal Shift</h3>
            <form :action="'<?php echo e(url('shifts')); ?>/' + activeShift.id" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Shift *</label>
                    <input type="text" name="name" x-model="activeShift.name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jam Mulai (Masuk) *</label>
                        <input type="time" name="start_time" x-model="activeShift.start_time" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jam Selesai (Pulang) *</label>
                        <input type="time" name="end_time" x-model="activeShift.end_time" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Toleransi Keterlambatan (Menit) *</label>
                    <input type="number" name="late_tolerance_minutes" x-model="activeShift.late_tolerance_minutes" required min="0" max="120" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-amber-600">
                </div>

                <div class="space-y-2">
                    <label class="flex items-center text-xs text-slate-700 font-semibold cursor-pointer">
                        <input type="checkbox" name="is_night_shift" value="1" x-model="activeShift.is_night_shift" class="w-4 h-4 rounded border-slate-300 text-brand-600">
                        <span class="ml-2">Shift Malam (Jam pulang melewati tengah malam)</span>
                    </label>
                    <label class="flex items-center text-xs text-slate-700 font-semibold cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" x-model="activeShift.is_active" class="w-4 h-4 rounded border-slate-300 text-brand-600">
                        <span class="ml-2">Shift Aktif</span>
                    </label>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Singkat</label>
                    <textarea name="description" x-model="activeShift.description" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold shadow-md shadow-brand-600/30">Perbarui Shift</button>
                </div>
            </form>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/shifts/index.blade.php ENDPATH**/ ?>