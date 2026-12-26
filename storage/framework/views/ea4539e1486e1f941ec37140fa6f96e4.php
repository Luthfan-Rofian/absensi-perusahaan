<?php $__env->startSection('title', 'Backup & Restore Data'); ?>
<?php $__env->startSection('page_title', 'Backup & Restore Sistem'); ?>
<?php $__env->startSection('page_subtitle', 'Cadangkan seluruh database dan file media (foto selfie, avatar, lampiran cuti) atau pulihkan saat update aplikasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Highlight Banner: Panduan Saat Update Aplikasi -->
    <div class="bg-gradient-to-r from-indigo-950 via-slate-900 to-indigo-950 rounded-3xl p-6 text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-cloud-arrow-up"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-white">Siap Untuk Update Versi Aplikasi Tanpa Kehilangan Data</h3>
                <p class="text-xs text-slate-300 mt-1 max-w-2xl leading-relaxed">
                    Sebelum melakukan update kode aplikasi, klik <strong>Buat &amp; Download Backup (.zip)</strong>. Setelah versi baru terpasang, cukup unggah kembali file <code>.zip</code> tersebut di panel Restore. Sistem mendukung pemulihan lintas versi dan lintas database (SQLite/MySQL) sekaligus membuat backup pengaman otomatis sebelum menimpa data.
                </p>
            </div>
        </div>
        <div class="shrink-0">
            <form method="POST" action="<?php echo e(route('backups.create')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="download" value="1">
                <button type="submit" class="w-full md:w-auto px-5 py-3 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-xs rounded-2xl shadow-lg shadow-emerald-500/25 transition-all flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-download"></i>
                    <span>Buat &amp; Download Backup</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Action Cards Grid: Backup vs Upload Restore -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Card 1: Buat Backup -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-5">
            <div>
                <div class="flex items-center space-x-3 pb-3 border-b border-slate-100 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Buat Cadangan Data (Backup)</h3>
                        <p class="text-xs text-slate-500">Simpan snapshot lengkap ke server atau unduh ke komputer</p>
                    </div>
                </div>

                <ul class="text-xs text-slate-600 space-y-2 mb-4">
                    <li class="flex items-center"><i class="fa-solid fa-check text-emerald-500 mr-2"></i> Seluruh data karyawan, absensi, cuti, lembur, shift, cabang &amp; pengaturan</li>
                    <li class="flex items-center"><i class="fa-solid fa-check text-emerald-500 mr-2"></i> Seluruh file foto selfie absensi, avatar profil &amp; lampiran surat dokter</li>
                    <li class="flex items-center"><i class="fa-solid fa-check text-emerald-500 mr-2"></i> Format <code>.zip</code> portabel (kompatibel SQLite &amp; MySQL + manifest versi)</li>
                </ul>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-slate-100">
                <form method="POST" action="<?php echo e(route('backups.create')); ?>" class="flex-1">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-500 text-white text-xs font-extrabold rounded-xl shadow-md shadow-brand-600/25 transition-all flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Backup di Server</span>
                    </button>
                </form>

                <form method="POST" action="<?php echo e(route('backups.create')); ?>" class="flex-1">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="download" value="1">
                    <button type="submit" class="w-full py-3 px-4 bg-slate-900 hover:bg-slate-800 text-white text-xs font-extrabold rounded-xl shadow-md transition-all flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-file-zipper"></i>
                        <span>Backup &amp; Unduh ZIP</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Card 2: Upload & Restore -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-5">
            <div>
                <div class="flex items-center space-x-3 pb-3 border-b border-slate-100 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-rotate-left"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Upload &amp; Pulihkan Data (Restore)</h3>
                        <p class="text-xs text-slate-500">Unggah file <code>.zip</code> hasil backup untuk memulihkan sistem</p>
                    </div>
                </div>

                <form method="POST" action="<?php echo e(route('backups.restore.upload')); ?>" enctype="multipart/form-data"
                      onsubmit="return confirm('PERHATIAN: Data saat ini akan diganti dengan isi file backup yang diunggah (backup pengaman otomatis akan dibuat terlebih dahulu). Lanjutkan proses restore?')"
                      class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <div class="p-4 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih File Backup (.zip) *</label>
                        <input type="file" name="backup_file" accept=".zip" required
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-amber-800 hover:file:bg-amber-200 cursor-pointer">
                        <p class="text-[11px] text-slate-400 mt-2">Maksimal ukuran file 100 MB. Hanya menerima arsip <code>.zip</code> resmi dari PresensiPro.</p>
                    </div>

                    <button type="submit" class="w-full py-3 px-5 bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-extrabold rounded-xl shadow-md shadow-amber-500/25 transition-all flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-upload"></i>
                        <span>Upload &amp; Restore Sekarang</span>
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- History Table: Local Backups -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Riwayat File Backup Tersimpan</h3>
                <p class="text-xs text-slate-500">Lokasi penyimpanan: <code>storage/app/backups/</code></p>
            </div>
            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-bold"><?php echo e(count($backups)); ?> Arsip</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Nama File Arsip</th>
                        <th class="px-5 py-3.5">Waktu Dibuat</th>
                        <th class="px-5 py-3.5">Ukuran</th>
                        <th class="px-5 py-3.5">Ringkasan Isi Data</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $backups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $counts = $b['manifest']['record_counts'] ?? [];
                        $empCount = $counts['employees'] ?? 0;
                        $attCount = $counts['attendances'] ?? 0;
                        $userCount = $counts['users'] ?? 0;
                    ?>
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-mono font-bold text-slate-800">
                            <i class="fa-solid fa-file-zipper text-indigo-500 mr-2"></i><?php echo e($b['filename']); ?>

                            <?php if(str_starts_with($b['filename'], 'auto_pre_restore_')): ?>
                                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-sans font-bold bg-amber-50 text-amber-700 border border-amber-200">Auto Pengaman</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                            <?php echo e(\Carbon\Carbon::parse($b['created_at'])->translatedFormat('d M Y, H:i:s')); ?> WIB
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">
                            <?php echo e($b['size_formatted']); ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <?php if($b['manifest']): ?>
                                <span class="text-[11px] text-slate-600">
                                    <?php echo e($userCount); ?> User • <?php echo e($empCount); ?> Karyawan • <?php echo e($attCount); ?> Absensi
                                    <span class="text-slate-400">(Laravel <?php echo e($b['manifest']['laravel_version'] ?? '-'); ?>)</span>
                                </span>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                            <a href="<?php echo e(route('backups.download', $b['filename'])); ?>"
                               class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold transition-colors" title="Unduh">
                                <i class="fa-solid fa-download mr-1"></i> Unduh
                            </a>

                            <form method="POST" action="<?php echo e(route('backups.restore.existing', $b['filename'])); ?>"
                                  onsubmit="return confirm('Pulihkan seluruh data dari <?php echo e($b['filename']); ?>? Backup pengaman otomatis akan dibuat sebelum proses ini.')"
                                  class="inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-bold transition-colors" title="Restore dari arsip ini">
                                    <i class="fa-solid fa-rotate-left mr-1"></i> Restore
                                </button>
                            </form>

                            <form method="POST" action="<?php echo e(route('backups.destroy', $b['filename'])); ?>"
                                  onsubmit="return confirm('Hapus file backup <?php echo e($b['filename']); ?>?')"
                                  class="inline">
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
                        <td colspan="5" class="text-center py-12 text-slate-400">
                            <i class="fa-solid fa-box-open text-4xl mb-2 text-slate-300 block"></i>
                            Belum ada file backup tersimpan. Klik <strong>Simpan Backup di Server</strong> atau <strong>Buat &amp; Download Backup</strong> untuk mencadangkan data Anda.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/backups/index.blade.php ENDPATH**/ ?>