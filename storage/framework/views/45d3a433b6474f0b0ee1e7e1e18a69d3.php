<?php $__env->startSection('title', 'Edit Karyawan'); ?>
<?php $__env->startSection('page_title', 'Edit Karyawan: ' . $employee->user->name); ?>
<?php $__env->startSection('page_subtitle', 'Perbarui informasi identitas, jabatan, departemen, dan hak akses karyawan'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">

    <form method="POST" action="<?php echo e(route('employees.update', $employee)); ?>" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <!-- 1. Akun Login & Autentikasi -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold">1</div>
                <h3 class="text-sm font-bold text-slate-800">Informasi Akun Pengguna</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap Karyawan *</label>
                    <input type="text" name="name" required value="<?php echo e(old('name', $employee->user->name)); ?>" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Perusahaan *</label>
                    <input type="email" name="email" required value="<?php echo e(old('email', $employee->user->email)); ?>" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi Baru (Kosongkan jika tidak diganti)</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Hak Akses (Role) *</label>
                    <select name="role" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                        <option value="employee" <?php echo e(old('role', $employee->user->role) == 'employee' ? 'selected' : ''); ?>>Karyawan (Presensi Mandiri)</option>
                        <option value="manager" <?php echo e(old('role', $employee->user->role) == 'manager' ? 'selected' : ''); ?>>Manager (Presensi + Approval)</option>
                        <option value="admin_hr" <?php echo e(old('role', $employee->user->role) == 'admin_hr' ? 'selected' : ''); ?>>Admin HR (Kelola Karyawan & Master)</option>
                        <option value="super_admin" <?php echo e(old('role', $employee->user->role) == 'super_admin' ? 'selected' : ''); ?>>Super Admin (Semua Akses & Pengaturan)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Data Pekerjaan & Penempatan -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center text-sm font-bold">2</div>
                <h3 class="text-sm font-bold text-slate-800">Data Pekerjaan & Penugasan</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor Induk Karyawan (NIK / Code) *</label>
                    <input type="text" name="employee_code" required value="<?php echo e(old('employee_code', $employee->employee_code)); ?>" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-mono focus:bg-white focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">NIP (Opsional)</label>
                    <input type="text" name="nip" value="<?php echo e(old('nip', $employee->nip)); ?>" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jabatan / Posisi *</label>
                    <input type="text" name="position" required value="<?php echo e(old('position', $employee->position)); ?>" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Departemen</label>
                    <select name="department_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                        <option value="">-- Pilih Departemen --</option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($d->id); ?>" <?php echo e(old('department_id', $employee->department_id) == $d->id ? 'selected' : ''); ?>><?php echo e($d->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Lokasi Kantor Cabang (Geofence)</label>
                    <select name="branch_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                        <option value="">-- Pilih Kantor --</option>
                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($b->id); ?>" <?php echo e(old('branch_id', $employee->branch_id) == $b->id ? 'selected' : ''); ?>><?php echo e($b->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jadwal Shift Kerja</label>
                    <select name="shift_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                        <option value="">-- Pilih Shift --</option>
                        <?php $__currentLoopData = $shifts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s->id); ?>" <?php echo e(old('shift_id', $employee->shift_id) == $s->id ? 'selected' : ''); ?>><?php echo e($s->name); ?> (<?php echo e(substr($s->start_time,0,5)); ?>-<?php echo e(substr($s->end_time,0,5)); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Status Kepegawaian *</label>
                    <select name="employment_status" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                        <option value="tetap" <?php echo e(old('employment_status', $employee->employment_status) == 'tetap' ? 'selected' : ''); ?>>Karyawan Tetap</option>
                        <option value="kontrak" <?php echo e(old('employment_status', $employee->employment_status) == 'kontrak' ? 'selected' : ''); ?>>Karyawan Kontrak</option>
                        <option value="magang" <?php echo e(old('employment_status', $employee->employment_status) == 'magang' ? 'selected' : ''); ?>>Magang / Intern</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Mulai Bekerja</label>
                    <input type="date" name="join_date" value="<?php echo e(old('join_date', $employee->join_date?->format('Y-m-d'))); ?>" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kuota Cuti Tahunan (Hari) *</label>
                    <input type="number" name="annual_leave_quota" required min="0" max="50" value="<?php echo e(old('annual_leave_quota', $employee->annual_leave_quota)); ?>" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                </div>
            </div>
        </div>

        <!-- 3. Biodata Pribadi -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">3</div>
                <h3 class="text-sm font-bold text-slate-800">Biodata Pribadi</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Kelamin *</label>
                    <select name="gender" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                        <option value="L" <?php echo e(old('gender', $employee->gender) == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                        <option value="P" <?php echo e(old('gender', $employee->gender) == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" value="<?php echo e(old('phone', $employee->phone)); ?>" 
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Domisili</label>
                    <textarea name="address" rows="2" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none"><?php echo e(old('address', $employee->address)); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-3">
            <a href="<?php echo e(route('employees.show', $employee)); ?>" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-2xl transition-colors">
                Batal
            </a>
            <button type="submit" class="px-8 py-3 bg-brand-600 hover:bg-brand-500 text-white text-xs font-extrabold rounded-2xl shadow-lg shadow-brand-600/30 transition-all">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/employees/edit.blade.php ENDPATH**/ ?>