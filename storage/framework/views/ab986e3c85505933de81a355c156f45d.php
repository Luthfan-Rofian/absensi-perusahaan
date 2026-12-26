<?php $__env->startSection('title', 'Kelola Karyawan'); ?>
<?php $__env->startSection('page_title', 'Manajemen Karyawan'); ?>
<?php $__env->startSection('page_subtitle', 'Kelola data identitas karyawan, departemen, kantor cabang, dan hak akses sistem'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Filters & Add Button -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <form method="GET" action="<?php echo e(route('employees.index')); ?>" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Cari nama, NIK, email..." 
                   class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none w-48 sm:w-64">

            <select name="department_id" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                <option value="">Semua Departemen</option>
                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($d->id); ?>" <?php echo e($departmentId == $d->id ? 'selected' : ''); ?>><?php echo e($d->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <select name="branch_id" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                <option value="">Semua Cabang</option>
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($b->id); ?>" <?php echo e($branchId == $b->id ? 'selected' : ''); ?>><?php echo e($b->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold transition-colors">
                <i class="fa-solid fa-filter mr-1"></i> Filter
            </button>
        </form>

        <a href="<?php echo e(route('employees.create')); ?>" class="w-full sm:w-auto px-5 py-3 bg-brand-600 hover:bg-brand-500 text-white text-xs font-extrabold rounded-2xl shadow-lg shadow-brand-600/30 transition-all flex items-center justify-center space-x-2">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah Karyawan</span>
        </a>
    </div>

    <!-- Employees Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Karyawan</th>
                        <th class="px-5 py-3.5">Departemen & Jabatan</th>
                        <th class="px-5 py-3.5">Kantor Cabang</th>
                        <th class="px-5 py-3.5">Shift Kerja</th>
                        <th class="px-5 py-3.5">Status Kerja</th>
                        <th class="px-5 py-3.5">Hak Akses Role</th>
                        <th class="px-5 py-3.5">Status Akun</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-500 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                    <?php echo e(substr($emp->user->name, 0, 2)); ?>

                                </div>
                                <div>
                                    <span class="font-bold text-slate-900 block"><?php echo e($emp->user->name); ?></span>
                                    <span class="text-[11px] text-slate-400 font-mono"><?php echo e($emp->employee_code); ?> • <?php echo e($emp->user->email); ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-slate-800 block"><?php echo e($emp->position); ?></span>
                            <span class="text-[11px] text-slate-400"><?php echo e($emp->department?->name ?? '-'); ?></span>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-medium text-slate-700"><?php echo e($emp->branch?->name ?? '-'); ?></span>
                        </td>
                        <td class="px-5 py-3.5 font-medium text-slate-700">
                            <?php echo e($emp->shift?->name ?? 'Regular Pagi'); ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <?php echo $emp->status_badge; ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold capitalize bg-slate-100 text-slate-700">
                                <?php echo e(str_replace('_', ' ', $emp->user->role)); ?>

                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            <?php if($emp->is_active): ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Aktif
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span> Nonaktif
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1.5">
                            <a href="<?php echo e(route('employees.show', $emp)); ?>" class="p-1.5 text-slate-500 hover:text-indigo-600 rounded-lg hover:bg-indigo-50" title="Detail">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                            <a href="<?php echo e(route('employees.edit', $emp)); ?>" class="p-1.5 text-slate-500 hover:text-brand-600 rounded-lg hover:bg-brand-50" title="Edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>
                            <form method="POST" action="<?php echo e(route('employees.toggle-status', $emp)); ?>" class="inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="p-1.5 text-slate-500 hover:text-amber-600 rounded-lg hover:bg-amber-50" title="<?php echo e($emp->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>">
                                    <i class="fa-solid fa-power-off"></i>
                                </button>
                            </form>
                            <form method="POST" action="<?php echo e(route('employees.destroy', $emp)); ?>" onsubmit="return confirm('Hapus karyawan <?php echo e($emp->user->name); ?> beserta akun pengguna?')" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-rose-50" title="Hapus">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-12 text-slate-400">
                            Tidak ada data karyawan yang cocok dengan pencarian.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($employees->hasPages()): ?>
        <div class="p-4 border-t border-slate-100">
            <?php echo e($employees->links()); ?>

        </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/employees/index.blade.php ENDPATH**/ ?>