<?php $__env->startSection('title', 'Master Departemen'); ?>
<?php $__env->startSection('page_title', 'Master Departemen'); ?>
<?php $__env->startSection('page_subtitle', 'Kelola divisi, unit kerja, dan struktur departemen organisasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{ createModal: false, editModal: false, activeDept: { id: '', name: '', code: '', description: '' } }">

    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-slate-800">Daftar Departemen</h3>
            <p class="text-xs text-slate-500">Total: <?php echo e($departments->count()); ?> Departemen Terdaftar</p>
        </div>
        <button @click="createModal = true" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-500 text-white rounded-2xl text-xs font-bold shadow-md shadow-brand-600/30 flex items-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Departemen</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Nama Departemen</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                        <th class="px-5 py-3.5 text-center">Jumlah Karyawan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-bold font-mono text-brand-600">
                            <?php echo e($d->code); ?>

                        </td>
                        <td class="px-5 py-3.5 font-bold text-slate-800">
                            <?php echo e($d->name); ?>

                        </td>
                        <td class="px-5 py-3.5 text-slate-500 max-w-sm truncate" title="<?php echo e($d->description); ?>">
                            <?php echo e($d->description ?: '-'); ?>

                        </td>
                        <td class="px-5 py-3.5 text-center font-bold text-slate-800">
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full text-xs">
                                <?php echo e($d->employees_count); ?> Orang
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1.5">
                            <button @click="activeDept = { id: '<?php echo e($d->id); ?>', name: '<?php echo e(addslashes($d->name)); ?>', code: '<?php echo e($d->code); ?>', description: '<?php echo e(addslashes($d->description)); ?>' }; editModal = true" 
                                    class="p-1.5 text-slate-500 hover:text-brand-600 rounded-lg hover:bg-brand-50" title="Edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <form method="POST" action="<?php echo e(route('departments.destroy', $d)); ?>" onsubmit="return confirm('Hapus departemen <?php echo e($d->name); ?>?')" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-rose-50" title="Hapus">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center py-8 text-slate-400">Belum ada departemen.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL CREATE -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl p-6" @click.outside="createModal = false">
            <h3 class="text-base font-bold text-slate-800 mb-4">Tambah Departemen Baru</h3>
            <form method="POST" action="<?php echo e(route('departments.store')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kode Departemen *</label>
                    <input type="text" name="code" required placeholder="Contoh: IT, HR, FIN" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs uppercase font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Departemen *</label>
                    <input type="text" name="name" required placeholder="Contoh: Information Technology" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold shadow-md shadow-brand-600/30">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl p-6" @click.outside="editModal = false">
            <h3 class="text-base font-bold text-slate-800 mb-4">Edit Departemen</h3>
            <form :action="'<?php echo e(url('departments')); ?>/' + activeDept.id" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kode Departemen *</label>
                    <input type="text" name="code" x-model="activeDept.code" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs uppercase font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Departemen *</label>
                    <input type="text" name="name" x-model="activeDept.name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Singkat</label>
                    <textarea name="description" x-model="activeDept.description" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold shadow-md shadow-brand-600/30">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/departments/index.blade.php ENDPATH**/ ?>