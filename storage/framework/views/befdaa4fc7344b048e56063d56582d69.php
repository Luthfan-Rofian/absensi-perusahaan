<?php $__env->startSection('title', 'Pengaturan & Audit Log'); ?>
<?php $__env->startSection('page_title', 'Pengaturan Sistem & Audit Log'); ?>
<?php $__env->startSection('page_subtitle', 'Konfigurasi profil perusahaan, kebijakan absensi, dan log jejak audit keamanan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{ activeTab: 'settings' }">

    <!-- Tab Buttons -->
    <div class="flex items-center space-x-3">
        <button @click="activeTab = 'settings'" 
                :class="activeTab === 'settings' ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200/80'"
                class="px-5 py-2.5 rounded-2xl text-xs font-bold transition-all flex items-center space-x-2">
            <i class="fa-solid fa-sliders"></i>
            <span>Kebijakan & Profil Perusahaan</span>
        </button>

        <button @click="activeTab = 'audit'" 
                :class="activeTab === 'audit' ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200/80'"
                class="px-5 py-2.5 rounded-2xl text-xs font-bold transition-all flex items-center space-x-2">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Log Jejak Audit Keamanan (50 Terakhir)</span>
        </button>

        <a href="<?php echo e(route('backups.index')); ?>" 
           class="px-5 py-2.5 rounded-2xl text-xs font-bold transition-all flex items-center space-x-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200">
            <i class="fa-solid fa-cloud-arrow-up"></i>
            <span>Backup & Restore Data</span>
        </a>
    </div>

    <!-- TAB 1: COMPANY SETTINGS -->
    <div x-show="activeTab === 'settings'" class="max-w-3xl space-y-6">
        <form method="POST" action="<?php echo e(route('settings.update')); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>

            <!-- Profil Perusahaan -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-800 pb-3 border-b border-slate-100 flex items-center">
                    <i class="fa-solid fa-building mr-2 text-indigo-500"></i> Profil Identitas Perusahaan
                </h3>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Perusahaan *</label>
                        <input type="text" name="company_name" required value="<?php echo e($settings['company_name']); ?>" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email Resmi HR *</label>
                            <input type="email" name="company_email" required value="<?php echo e($settings['company_email']); ?>" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Telepon Kantor</label>
                            <input type="text" name="company_phone" value="<?php echo e($settings['company_phone']); ?>" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Kantor Pusat</label>
                        <textarea name="company_address" rows="2" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs"><?php echo e($settings['company_address']); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Kebijakan Presensi & Geofencing -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-800 pb-3 border-b border-slate-100 flex items-center">
                    <i class="fa-solid fa-shield-check mr-2 text-emerald-500"></i> Aturan Ketat Presensi & Geofencing
                </h3>

                <div class="space-y-4">
                    <div class="flex items-start justify-between p-3.5 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="pr-4">
                            <span class="text-xs font-bold text-slate-800 block">Validasi Geofencing Ketat (Strict GPS)</span>
                            <span class="text-[11px] text-slate-500">Jika aktif, sistem otomatis menolak presensi jika jarak karyawan melebihi radius kantor cabang. Nonaktifkan jika ingin mode fleksibel saat demo.</span>
                        </div>
                        <input type="checkbox" name="strict_gps" value="1" <?php echo e($settings['strict_gps'] === '1' ? 'checked' : ''); ?> class="w-5 h-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    </div>

                    <div class="flex items-start justify-between p-3.5 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="pr-4">
                            <span class="text-xs font-bold text-slate-800 block">Wajib Foto Selfie (Webcam Capture)</span>
                            <span class="text-[11px] text-slate-500">Mewajibkan karyawan mengambil potret wajah saat melakukan absen masuk dan pulang untuk mencegah titip absen.</span>
                        </div>
                        <input type="checkbox" name="require_photo" value="1" <?php echo e($settings['require_photo'] === '1' ? 'checked' : ''); ?> class="w-5 h-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Default Kuota Cuti Tahunan Karyawan Baru (Hari)</label>
                        <input type="number" name="default_leave_quota" required min="0" max="50" value="<?php echo e($settings['default_leave_quota']); ?>" class="w-32 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-purple-600">
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-8 py-3.5 bg-brand-600 hover:bg-brand-500 text-white text-xs font-extrabold rounded-2xl shadow-lg shadow-brand-600/30 transition-all">
                    Simpan Pengaturan Sistem
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: AUDIT LOGS TABLE -->
    <div x-show="activeTab === 'audit'" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Log Aktivitas & Jejak Audit</h3>
                <p class="text-xs text-slate-500">Rekaman keamanan setiap aksi pengguna dalam sistem</p>
            </div>
            <span class="text-xs text-slate-400">50 Aktivitas Terakhir</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3">Waktu (WIB)</th>
                        <th class="px-5 py-3">Pengguna</th>
                        <th class="px-5 py-3">Aksi / Event</th>
                        <th class="px-5 py-3">Rincian Deskripsi</th>
                        <th class="px-5 py-3 text-right">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/60 font-mono text-[11px]">
                        <td class="px-5 py-3 text-slate-700 whitespace-nowrap">
                            <?php echo e($log->created_at->format('d/m/Y H:i:s')); ?>

                        </td>
                        <td class="px-5 py-3 font-bold font-sans text-slate-800">
                            <?php echo e($log->user?->name ?? 'System'); ?>

                        </td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded font-bold text-[10px] bg-slate-100 text-slate-700">
                                <?php echo e($log->action); ?>

                            </span>
                        </td>
                        <td class="px-5 py-3 font-sans text-slate-600 max-w-md truncate" title="<?php echo e($log->description); ?>">
                            <?php echo e($log->description ?: '-'); ?>

                        </td>
                        <td class="px-5 py-3 text-right text-slate-400">
                            <?php echo e($log->ip_address ?: '127.0.0.1'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center py-8 text-slate-400">Belum ada riwayat audit log.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/settings/index.blade.php ENDPATH**/ ?>