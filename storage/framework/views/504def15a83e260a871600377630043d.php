<?php $__env->startSection('title', 'Persetujuan Lembur'); ?>
<?php $__env->startSection('page_title', 'Persetujuan Lembur Kerja'); ?>
<?php $__env->startSection('page_subtitle', 'Tinjau dan verifikasi pengajuan jam lembur karyawan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{ rejectModal: false, activeOtId: '' }">

    <!-- Filters & Tabs -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-2">
            <a href="<?php echo e(route('overtimes.admin', ['status' => 'all'])); ?>" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all <?php echo e($status === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'); ?>">
                Semua
            </a>
            <a href="<?php echo e(route('overtimes.admin', ['status' => 'pending'])); ?>" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center <?php echo e($status === 'pending' ? 'bg-cyan-600 text-white' : 'bg-cyan-50 text-cyan-700 hover:bg-cyan-100'); ?>">
                <span>Menunggu</span>
                <span class="ml-1.5 px-1.5 py-0.2 bg-white/20 rounded-full text-[10px]"><?php echo e($pendingCount); ?></span>
            </a>
            <a href="<?php echo e(route('overtimes.admin', ['status' => 'approved'])); ?>" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all <?php echo e($status === 'approved' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'); ?>">
                Disetujui (<?php echo e($approvedCount); ?>)
            </a>
            <a href="<?php echo e(route('overtimes.admin', ['status' => 'rejected'])); ?>" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all <?php echo e($status === 'rejected' ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700 hover:bg-rose-100'); ?>">
                Ditolak (<?php echo e($rejectedCount); ?>)
            </a>
        </div>

        <form method="GET" action="<?php echo e(route('overtimes.admin')); ?>" class="flex items-center space-x-2">
            <input type="hidden" name="status" value="<?php echo e($status); ?>">
            <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Cari nama karyawan..." 
                   class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
            <button type="submit" class="px-3.5 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>

    <!-- Overtimes Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Karyawan</th>
                        <th class="px-5 py-3.5">Departemen</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Jam Lembur</th>
                        <th class="px-5 py-3.5">Total Durasi</th>
                        <th class="px-5 py-3.5">Alasan</th>
                        <th class="px-5 py-3.5">Rincian Tugas</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $overtimes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-slate-900 block"><?php echo e($o->employee->user->name); ?></span>
                            <span class="text-[11px] text-slate-400 font-mono"><?php echo e($o->employee->employee_code); ?></span>
                        </td>
                        <td class="px-5 py-3.5 font-medium text-slate-700">
                            <?php echo e($o->employee->department?->name ?? '-'); ?>

                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">
                            <?php echo e($o->date->translatedFormat('d M Y')); ?>

                        </td>
                        <td class="px-5 py-3.5 font-mono">
                            <?php echo e(substr($o->start_time, 0, 5)); ?> - <?php echo e(substr($o->end_time, 0, 5)); ?> WIB
                        </td>
                        <td class="px-5 py-3.5 font-extrabold text-cyan-700">
                            <?php echo e($o->duration_hours); ?> Jam
                        </td>
                        <td class="px-5 py-3.5 max-w-xs truncate" title="<?php echo e($o->reason); ?>">
                            <?php echo e($o->reason); ?>

                        </td>
                        <td class="px-5 py-3.5 max-w-xs truncate text-slate-500" title="<?php echo e($o->task_summary); ?>">
                            <?php echo e($o->task_summary ?? '-'); ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <?php echo $o->status_badge; ?>

                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <?php if($o->status === 'pending'): ?>
                            <div class="flex items-center justify-end space-x-2">
                                <form method="POST" action="<?php echo e(route('overtimes.approve', $o)); ?>" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg text-xs font-bold shadow-sm transition-colors">
                                        Setujui
                                    </button>
                                </form>

                                <button type="button" @click="rejectModal = true; activeOtId = '<?php echo e($o->id); ?>'" 
                                        class="px-3 py-1 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg text-xs font-bold transition-colors">
                                    Tolak
                                </button>
                            </div>
                            <?php else: ?>
                            <span class="text-slate-400 text-[11px]">
                                Oleh: <?php echo e($o->approver?->name ?? 'Manager'); ?>

                            </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-12 text-slate-400">
                            Tidak ada data lembur dalam daftar ini.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($overtimes->hasPages()): ?>
        <div class="p-4 border-t border-slate-100">
            <?php echo e($overtimes->links()); ?>

        </div>
        <?php endif; ?>
    </div>

    <!-- MODAL PENOLAKAN LEMBUR -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl p-6" @click.outside="rejectModal = false">
            <h3 class="text-base font-bold text-slate-800 mb-2">Tolak Permohonan Lembur</h3>
            <form :action="'<?php echo e(url('persetujuan-lembur')); ?>/' + activeOtId + '/reject'" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alasan Penolakan</label>
                    <textarea name="approval_notes" rows="3" required placeholder="Contoh: Belum ada urgensi lembur, dapat diselesaikan esok hari" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 text-white rounded-xl text-xs font-bold">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/overtimes/admin.blade.php ENDPATH**/ ?>