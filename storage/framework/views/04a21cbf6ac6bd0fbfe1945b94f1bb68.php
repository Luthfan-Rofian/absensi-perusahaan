<?php $__env->startSection('title', 'Pengajuan Cuti & Izin'); ?>
<?php $__env->startSection('page_title', 'Pengajuan Cuti, Sakit & Izin'); ?>
<?php $__env->startSection('page_subtitle', 'Ajukan permohonan ketidakhadiran kerja dengan bukti pendukung'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{ showModal: false }">

    <!-- Quota Card & Action Header -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-umbrella-beach"></i>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Sisa Kuota Cuti Tahunan Anda</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-0.5">
                    <?php echo e($remainingQuota); ?> <span class="text-sm font-normal text-slate-500">Hari Tersisa (Tahun <?php echo e(date('Y')); ?>)</span>
                </h3>
            </div>
        </div>

        <button @click="showModal = true" class="w-full sm:w-auto px-6 py-3.5 bg-brand-600 hover:bg-brand-500 text-white font-extrabold text-xs rounded-2xl shadow-lg shadow-brand-600/30 transition-all flex items-center justify-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Ajukan Cuti / Izin Baru</span>
        </button>
    </div>

    <!-- Leaves History Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">Riwayat Pengajuan Cuti & Izin Saya</h3>
            <span class="text-xs text-slate-400">Total: <?php echo e($leaves->total()); ?> Pengajuan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Jenis</th>
                        <th class="px-5 py-3.5">Tanggal Mulai</th>
                        <th class="px-5 py-3.5">Tanggal Selesai</th>
                        <th class="px-5 py-3.5">Durasi</th>
                        <th class="px-5 py-3.5">Alasan</th>
                        <th class="px-5 py-3.5">Lampiran</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Catatan Persetujuan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $leaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-slate-800">
                            <?php echo e($l->type_label); ?>

                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-700">
                            <?php echo e($l->start_date->translatedFormat('d M Y')); ?>

                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-700">
                            <?php echo e($l->end_date->translatedFormat('d M Y')); ?>

                        </td>
                        <td class="px-5 py-3.5 font-bold text-slate-800">
                            <?php echo e($l->total_days); ?> Hari
                        </td>
                        <td class="px-5 py-3.5 max-w-xs truncate" title="<?php echo e($l->reason); ?>">
                            <?php echo e($l->reason); ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <?php if($l->attachment): ?>
                                <a href="<?php echo e(asset('storage/' . $l->attachment)); ?>" target="_blank" class="inline-flex items-center text-brand-600 hover:text-brand-700 font-semibold">
                                    <i class="fa-solid fa-paperclip mr-1"></i> Lihat Dokumen
                                </a>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5">
                            <?php echo $l->status_badge; ?>

                        </td>
                        <td class="px-5 py-3.5 text-slate-500">
                            <?php echo e($l->approval_notes ?? '-'); ?>

                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <?php if($l->status === 'pending'): ?>
                            <form method="POST" action="<?php echo e(route('leaves.destroy', $l)); ?>" onsubmit="return confirm('Batalkan pengajuan ini?')" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="px-2.5 py-1 text-rose-600 hover:bg-rose-50 rounded-lg text-xs font-semibold transition-colors">
                                    Batalkan
                                </button>
                            </form>
                            <?php else: ?>
                                <span class="text-slate-300">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-12 text-slate-400">
                            <i class="fa-regular fa-calendar-plus text-4xl mb-2 text-slate-300 block"></i>
                            Anda belum pernah mengajukan cuti atau izin.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($leaves->hasPages()): ?>
        <div class="p-4 border-t border-slate-100">
            <?php echo e($leaves->links()); ?>

        </div>
        <?php endif; ?>
    </div>

    <!-- MODAL PENGAJUAN CUTI & IZIN -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl p-6" @click.outside="showModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-bold text-slate-800">Form Pengajuan Cuti / Izin</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form method="POST" action="<?php echo e(route('leaves.store')); ?>" enctype="multipart/form-data" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Pengajuan</label>
                    <select name="type" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white">
                        <option value="cuti">Cuti Tahunan (Sisa: <?php echo e($remainingQuota); ?> hari)</option>
                        <option value="sakit">Sakit (Dengan/Tanpa Surat Dokter)</option>
                        <option value="izin">Izin Pribadi / Kepentingan Mendesak</option>
                        <option value="wfh">Work From Home (WFH)</option>
                        <option value="dinas">Perjalanan Dinas / Tugas Luar</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" required min="<?php echo e(date('Y-m-d')); ?>" value="<?php echo e(date('Y-m-d')); ?>" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" required min="<?php echo e(date('Y-m-d')); ?>" value="<?php echo e(date('Y-m-d')); ?>" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alasan Lengkap</label>
                    <textarea name="reason" rows="3" required placeholder="Jelaskan keperluan cuti atau sakit Anda secara singkat dan jelas..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Unggah Dokumen / Surat Dokter (Opsional)</label>
                    <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, atau PDF. Maksimal 5MB.</p>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <button type="button" @click="showModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold shadow-md shadow-brand-600/30">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/leaves/index.blade.php ENDPATH**/ ?>