<?php $__env->startSection('title', 'Master Kantor Cabang & Geofencing'); ?>
<?php $__env->startSection('page_title', 'Master Kantor & Geofencing GPS'); ?>
<?php $__env->startSection('page_subtitle', 'Tentukan lokasi presensi kantor cabang dan radius toleransi jarak (geofencing meter)'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="branchPage()">

    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-slate-800">Daftar Kantor Cabang & Titik Presensi</h3>
            <p class="text-xs text-slate-500">Total: <?php echo e($branches->count()); ?> Lokasi Kantor</p>
        </div>
        <button @click="openCreate()" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-500 text-white rounded-2xl text-xs font-bold shadow-md shadow-brand-600/30 flex items-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kantor Cabang</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Nama Kantor</th>
                        <th class="px-5 py-3.5">Alamat Lokasi</th>
                        <th class="px-5 py-3.5">Koordinat GPS (Lat, Lng)</th>
                        <th class="px-5 py-3.5 text-center">Radius Geofence</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-center">Karyawan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-bold font-mono text-brand-600">
                            <?php echo e($b->code); ?>

                        </td>
                        <td class="px-5 py-3.5 font-bold text-slate-800">
                            <?php echo e($b->name); ?>

                        </td>
                        <td class="px-5 py-3.5 text-slate-500 max-w-xs truncate" title="<?php echo e($b->address); ?>">
                            <?php echo e($b->address ?: '-'); ?>

                        </td>
                        <td class="px-5 py-3.5 font-mono text-slate-700">
                            <?php echo e(number_format($b->latitude, 5)); ?>, <?php echo e(number_format($b->longitude, 5)); ?>

                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-bold rounded-full text-xs">
                                <i class="fa-solid fa-circle-dot mr-1 text-[10px]"></i> <?php echo e($b->radius_meters); ?> Meter
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <?php if($b->is_active): ?>
                                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 rounded-full text-[11px] font-bold">Aktif</span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-500 rounded-full text-[11px] font-bold">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-center font-bold text-slate-800">
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full text-xs">
                                <?php echo e($b->employees_count); ?> Orang
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                            <button type="button"
                                    @click='openEdit(<?php echo json_encode($b, 15, 512) ?>)'
                                    class="p-1.5 text-slate-500 hover:text-brand-600 rounded-lg hover:bg-brand-50" title="Edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <form method="POST" action="<?php echo e(route('branches.destroy', $b)); ?>" onsubmit="return confirm('Hapus lokasi kantor <?php echo e(addslashes($b->name)); ?>?')" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-rose-50" title="Hapus">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-center py-8 text-slate-400">Belum ada lokasi kantor.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL CREATE BRANCH -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl p-6" @click.outside="createModal = false">
            <h3 class="text-base font-bold text-slate-800 mb-4">Tambah Kantor Cabang Baru</h3>
            <form method="POST" action="<?php echo e(route('branches.store')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kode Cabang *</label>
                        <input type="text" name="code" required placeholder="JKT-02" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs uppercase font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Kantor *</label>
                        <input type="text" name="name" required placeholder="Kantor Cabang Sudirman" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" placeholder="Jl. Jend. Sudirman Kav. 25..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tentukan Titik di Peta (Klik / Geser Pin untuk setel GPS)</label>
                    <div id="createBranchMap" class="w-full h-48 rounded-xl border border-slate-200 overflow-hidden shadow-inner"></div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Latitude *</label>
                        <input type="text" name="latitude" id="createLat" required value="-6.198305" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Longitude *</label>
                        <input type="text" name="longitude" id="createLng" required value="106.822850" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Radius (Meter) *</label>
                        <input type="number" name="radius_meters" required min="10" max="10000" value="150" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-emerald-600">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold shadow-md shadow-brand-600/30">Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT BRANCH -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl p-6" @click.outside="editModal = false">
            <h3 class="text-base font-bold text-slate-800 mb-4">Edit Lokasi Kantor Cabang</h3>
            <form :action="'<?php echo e(url('branches')); ?>/' + activeBranch.id" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kode Cabang *</label>
                        <input type="text" name="code" x-model="activeBranch.code" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs uppercase font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Kantor *</label>
                        <input type="text" name="name" x-model="activeBranch.name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Lengkap</label>
                    <textarea name="address" x-model="activeBranch.address" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Perbarui Titik di Peta (Klik / Geser Pin)</label>
                    <div id="editBranchMap" class="w-full h-48 rounded-xl border border-slate-200 overflow-hidden shadow-inner"></div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Latitude *</label>
                        <input type="text" name="latitude" x-model="activeBranch.latitude" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Longitude *</label>
                        <input type="text" name="longitude" x-model="activeBranch.longitude" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Radius (Meter) *</label>
                        <input type="number" name="radius_meters" x-model="activeBranch.radius_meters" required min="10" max="10000" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-emerald-600">
                    </div>
                </div>

                <label class="flex items-center text-xs text-slate-700 font-semibold cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" x-model="activeBranch.is_active" class="w-4 h-4 rounded border-slate-300 text-brand-600">
                    <span class="ml-2">Kantor Cabang Aktif</span>
                </label>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold shadow-md shadow-brand-600/30">Perbarui Lokasi</button>
                </div>
            </form>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let cMap, cMarker, eMap, eMarker;

    function branchPage() {
        return {
            createModal: false,
            editModal: false,
            activeBranch: { id: '', code: '', name: '', address: '', latitude: -6.198305, longitude: 106.822850, radius_meters: 150, is_active: true },
            openCreate() {
                this.createModal = true;
                this.$nextTick(() => initCreateMap());
            },
            openEdit(branch) {
                this.activeBranch = {
                    id: branch.id,
                    code: branch.code,
                    name: branch.name,
                    address: branch.address || '',
                    latitude: branch.latitude,
                    longitude: branch.longitude,
                    radius_meters: branch.radius_meters,
                    is_active: Boolean(branch.is_active),
                };
                this.editModal = true;
                this.$nextTick(() => initEditMap(this.activeBranch, (lat, lng) => {
                    this.activeBranch.latitude = lat;
                    this.activeBranch.longitude = lng;
                }));
            }
        }
    }

    function initCreateMap() {
        if (cMap) {
            setTimeout(() => cMap.invalidateSize(), 100);
            return;
        }
        cMap = L.map('createBranchMap').setView([-6.198305, 106.822850], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(cMap);
        cMarker = L.marker([-6.198305, 106.822850], { draggable: true }).addTo(cMap);

        function setCoords(lat, lng) {
            document.getElementById('createLat').value = lat.toFixed(7);
            document.getElementById('createLng').value = lng.toFixed(7);
        }
        cMarker.on('dragend', e => { const p = e.target.getLatLng(); setCoords(p.lat, p.lng); });
        cMap.on('click', e => { cMarker.setLatLng(e.latlng); setCoords(e.latlng.lat, e.latlng.lng); });
    }

    function initEditMap(branch, onUpdate) {
        const lat = parseFloat(branch.latitude) || -6.198305;
        const lng = parseFloat(branch.longitude) || 106.822850;
        if (eMap) {
            eMap.setView([lat, lng], 15);
            eMarker.setLatLng([lat, lng]);
            setTimeout(() => eMap.invalidateSize(), 100);
            return;
        }
        eMap = L.map('editBranchMap').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(eMap);
        eMarker = L.marker([lat, lng], { draggable: true }).addTo(eMap);

        eMarker.on('dragend', e => { const p = e.target.getLatLng(); onUpdate(p.lat.toFixed(7), p.lng.toFixed(7)); });
        eMap.on('click', e => { eMarker.setLatLng(e.latlng); onUpdate(e.latlng.lat.toFixed(7), e.latlng.lng.toFixed(7)); });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/branches/index.blade.php ENDPATH**/ ?>