<?php $__env->startSection('title', 'Absen Masuk (Check-In)'); ?>
<?php $__env->startSection('page_title', 'Absen Masuk (Live Check-In)'); ?>
<?php $__env->startSection('page_subtitle', 'Verifikasi wajah dengan kamera selfie dan validasi lokasi GPS kantor'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Information Card -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-camera-retro"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-800"><?php echo e($employee->user->name); ?> (<?php echo e($employee->employee_code); ?>)</h3>
                <p class="text-xs text-slate-500">
                    Kantor Cabang: <strong><?php echo e($branch?->name ?? 'Semua Lokasi'); ?></strong> • Shift: <strong><?php echo e($shift?->formatted_schedule ?? '08:00 - 17:00 WIB'); ?></strong>
                </p>
            </div>
        </div>
        <div class="text-right sm:border-l sm:border-slate-100 sm:pl-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Toleransi Keterlambatan</p>
            <p class="text-xs font-extrabold text-amber-600"><?php echo e($shift?->late_tolerance_minutes ?? 15); ?> Menit</p>
        </div>
    </div>

    <form id="checkInForm" method="POST" action="<?php echo e(route('attendance.checkin.process')); ?>" class="space-y-6">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        <input type="hidden" name="photo" id="photoData">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- 1. WEBCAM SELFIE CAPTURE -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">
                        <i class="fa-solid fa-camera mr-1.5 text-indigo-500"></i> 1. Foto Selfie Wajah
                    </span>
                    <span id="camStatusBadge" class="text-[11px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                        Kamera Siap
                    </span>
                </div>

                <!-- Video / Photo Container -->
                <div class="relative w-full aspect-video bg-slate-900 rounded-2xl overflow-hidden flex items-center justify-center shadow-inner border border-slate-800">
                    <!-- Live Video Element -->
                    <video id="webcam" autoplay playsinline class="w-full h-full object-cover"></video>
                    
                    <!-- Captured Image Preview (hidden until snap) -->
                    <img id="photoPreview" class="w-full h-full object-cover hidden" alt="Snapshot Preview">
                    
                    <!-- Canvas for Snapshot -->
                    <canvas id="canvas" class="hidden"></canvas>

                    <!-- Camera Placeholder or Error -->
                    <div id="camPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 p-4 text-center hidden">
                        <i class="fa-solid fa-video-slash text-4xl mb-2 text-slate-500"></i>
                        <p class="text-xs">Kamera tidak dapat diakses atau diblokir izinnya.</p>
                        <button type="button" onclick="startCamera()" class="mt-3 px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-bold">
                            Coba Akses Kamera
                        </button>
                    </div>

                    <!-- Overlay Face Guide Border -->
                    <div id="faceGuide" class="absolute inset-6 border-2 border-dashed border-white/50 rounded-2xl pointer-events-none flex items-end justify-center pb-2">
                        <span class="bg-black/60 backdrop-blur-sm text-[10px] text-white px-2 py-0.5 rounded-full">Posisikan wajah di dalam bingkai</span>
                    </div>
                </div>

                <!-- Camera Controls -->
                <div class="mt-4 flex items-center justify-between gap-3">
                    <button type="button" id="snapBtn" onclick="takeSnapshot()" 
                            class="flex-1 py-3 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-md shadow-indigo-600/20 transition-all flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-camera"></i>
                        <span>Ambil Foto Selfie</span>
                    </button>

                    <button type="button" id="retakeBtn" onclick="retakePhoto()" 
                            class="hidden py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>Foto Ulang</span>
                    </button>
                </div>
            </div>

            <!-- 2. GEOLOCATION GEOFENCING MAP -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">
                        <i class="fa-solid fa-location-dot mr-1.5 text-rose-500"></i> 2. Lokasi GPS & Radius
                    </span>
                    <span id="gpsStatusBadge" class="text-[11px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">
                        Mencari GPS...
                    </span>
                </div>

                <!-- Leaflet Map Container -->
                <div id="map" class="w-full aspect-video rounded-2xl overflow-hidden border border-slate-200 z-10 shadow-inner"></div>

                <!-- GPS Status Details -->
                <div class="mt-3 p-3 bg-slate-50 rounded-xl border border-slate-200/60 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Koordinat Anda:</span>
                        <span id="coordsDisplay" class="font-mono font-bold text-slate-800">Mendeteksi...</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Jarak ke Kantor (<?php echo e($branch?->name ?? 'Kantor'); ?>):</span>
                        <span id="distanceDisplay" class="font-bold text-slate-800">-</span>
                    </div>
                    <div class="flex items-center justify-between pt-1 border-t border-slate-200/50">
                        <span class="text-slate-500">Batas Radius Maksimal:</span>
                        <span class="font-bold text-slate-800"><?php echo e($branch?->radius_meters ?? 100); ?> Meter</span>
                    </div>
                </div>

                <div class="mt-2 text-[11px] text-slate-400 flex items-center">
                    <i class="fa-solid fa-circle-info mr-1.5 text-indigo-400"></i>
                    <span>Jika GPS akurat lambat, Anda dapat klik langsung pada peta untuk simulasi posisi Anda.</span>
                </div>
            </div>

        </div>

        <!-- 3. Notes & WFH Option -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div>
                <label for="notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Catatan / Keterangan (Opsional)
                </label>
                <input type="text" name="notes" id="notes" 
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white transition-all"
                       placeholder="Contoh: Bekerja dari kantor pusat, rapat pagi bersama klien, dll.">
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <label class="flex items-center text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="is_wfh" value="1" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-2.5 font-medium">Saya hari ini bertugas Work From Home (WFH) / Remote Resmi</span>
                </label>
                <span class="text-[11px] text-slate-400">Sistem akan menandai status sebagai WFH</span>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end space-x-4">
            <a href="<?php echo e(route('dashboard')); ?>" class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-2xl transition-colors">
                Batal
            </a>
            <button type="submit" id="submitCheckIn" 
                    class="px-8 py-3.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold rounded-2xl shadow-lg shadow-emerald-600/30 transition-all flex items-center space-x-2">
                <i class="fa-solid fa-check"></i>
                <span>Konfirmasi Absen Masuk</span>
            </button>
        </div>

    </form>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const officeLat = <?php echo e($branch ? $branch->latitude : -6.198305); ?>;
    const officeLng = <?php echo e($branch ? $branch->longitude : 106.822850); ?>;
    const officeRadius = <?php echo e($branch ? $branch->radius_meters : 150); ?>;
    let userLat = officeLat;
    let userLng = officeLng;
    let map, officeMarker, officeCircle, userMarker;

    // --- 1. WEBCAM HANDLING ---
    const video = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const photoPreview = document.getElementById('photoPreview');
    const photoInput = document.getElementById('photoData');
    const snapBtn = document.getElementById('snapBtn');
    const retakeBtn = document.getElementById('retakeBtn');
    const faceGuide = document.getElementById('faceGuide');
    const camStatusBadge = document.getElementById('camStatusBadge');
    const camPlaceholder = document.getElementById('camPlaceholder');
    let stream = null;

    async function startCamera() {
        camPlaceholder.classList.add('hidden');
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { width: { ideal: 640 }, height: { ideal: 480 }, facingMode: "user" },
                audio: false
            });
            video.srcObject = stream;
            camStatusBadge.textContent = "Kamera Aktif";
            camStatusBadge.className = "text-[11px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full";
        } catch (err) {
            console.warn("Camera access failed:", err);
            camStatusBadge.textContent = "Kamera Nonaktif";
            camStatusBadge.className = "text-[11px] font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full";
            camPlaceholder.classList.remove('hidden');
            faceGuide.classList.add('hidden');
            // If camera denied or unavailable in sandbox/desktop, create a synthetic avatar snapshot so user can test without webcam
            createFallbackSnapshot();
        }
    }

    function takeSnapshot() {
        if (!video.videoWidth) {
            createFallbackSnapshot();
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Watermark timestamp onto image
        ctx.fillStyle = "rgba(0, 0, 0, 0.5)";
        ctx.fillRect(10, canvas.height - 35, canvas.width - 20, 25);
        ctx.fillStyle = "#ffffff";
        ctx.font = "12px Plus Jakarta Sans, sans-serif";
        ctx.fillText("PresensiPro • " + new Date().toLocaleString('id-ID'), 20, canvas.height - 18);

        const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
        photoInput.value = dataUrl;
        photoPreview.src = dataUrl;

        photoPreview.classList.remove('hidden');
        video.classList.add('hidden');
        faceGuide.classList.add('hidden');
        snapBtn.classList.add('hidden');
        retakeBtn.classList.remove('hidden');
        camStatusBadge.textContent = "Foto Diambil";
    }

    function createFallbackSnapshot() {
        canvas.width = 400;
        canvas.height = 300;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = "#1e293b";
        ctx.fillRect(0, 0, 400, 300);
        ctx.fillStyle = "#6366f1";
        ctx.beginPath();
        ctx.arc(200, 130, 60, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = "#ffffff";
        ctx.font = "bold 20px Plus Jakarta Sans, sans-serif";
        ctx.textAlign = "center";
        ctx.fillText("<?php echo e(substr($employee->user->name, 0, 2)); ?>", 200, 137);
        ctx.font = "12px Plus Jakarta Sans, sans-serif";
        ctx.fillText("Selfie Simulasi • " + new Date().toLocaleString('id-ID'), 200, 240);

        const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
        photoInput.value = dataUrl;
        photoPreview.src = dataUrl;
        photoPreview.classList.remove('hidden');
        video.classList.add('hidden');
        camPlaceholder.classList.add('hidden');
        faceGuide.classList.add('hidden');
        snapBtn.classList.add('hidden');
        retakeBtn.classList.remove('hidden');
        camStatusBadge.textContent = "Foto Siap (Simulasi)";
    }

    function retakePhoto() {
        photoPreview.classList.add('hidden');
        video.classList.remove('hidden');
        faceGuide.classList.remove('hidden');
        snapBtn.classList.remove('hidden');
        retakeBtn.classList.add('hidden');
        photoInput.value = '';
        camStatusBadge.textContent = "Kamera Aktif";
    }

    // --- 2. LEAFLET MAP & GEOLOCATION ---
    function initMap() {
        map = L.map('map').setView([officeLat, officeLng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Office Marker & Radius Circle
        officeMarker = L.marker([officeLat, officeLng], {
            title: "<?php echo e($branch?->name ?? 'Kantor Cabang'); ?>"
        }).addTo(map).bindPopup("<b><?php echo e($branch?->name ?? 'Kantor Cabang'); ?></b><br>Radius: " + officeRadius + " meter").openPopup();

        officeCircle = L.circle([officeLat, officeLng], {
            color: '#4f46e5',
            fillColor: '#6366f1',
            fillOpacity: 0.15,
            radius: officeRadius
        }).addTo(map);

        // Click map to simulate user position if needed
        map.on('click', function(e) {
            updateUserPosition(e.latlng.lat, e.latlng.lng);
        });

        // Request Browser GPS
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    updateUserPosition(pos.coords.latitude, pos.coords.longitude);
                },
                (err) => {
                    console.warn("GPS error:", err.message);
                    // Default to office coordinates for demo
                    updateUserPosition(officeLat, officeLng);
                },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        } else {
            updateUserPosition(officeLat, officeLng);
        }
    }

    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return Math.round(R * c);
    }

    function updateUserPosition(lat, lng) {
        userLat = lat;
        userLng = lng;

        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);
        document.getElementById('coordsDisplay').textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;

        if (userMarker) {
            userMarker.setLatLng([lat, lng]);
        } else {
            const userIcon = L.divIcon({
                className: 'custom-user-marker',
                html: '<div style="background-color: #10b981; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 8px rgba(0,0,0,0.4);"></div>',
                iconSize: [16, 16],
                iconAnchor: [8, 8]
            });
            userMarker = L.marker([lat, lng], { icon: userIcon }).addTo(map).bindPopup("Lokasi Anda Saat Ini");
        }

        const distance = calculateDistance(officeLat, officeLng, lat, lng);
        const distanceEl = document.getElementById('distanceDisplay');
        const gpsBadge = document.getElementById('gpsStatusBadge');

        distanceEl.textContent = `${distance} Meter`;

        if (distance <= officeRadius) {
            gpsBadge.textContent = "Di Dalam Radius Kantor";
            gpsBadge.className = "text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full";
            distanceEl.className = "font-bold text-emerald-600";
        } else {
            gpsBadge.textContent = "Di Luar Radius Kantor";
            gpsBadge.className = "text-[11px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full";
            distanceEl.className = "font-bold text-rose-600";
        }
    }

    // Auto take snapshot if not taken yet on submit
    document.getElementById('checkInForm').addEventListener('submit', function(e) {
        if (!photoInput.value) {
            takeSnapshot();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        startCamera();
        initMap();
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\absensi-perusahaan\resources\views/attendance/check_in.blade.php ENDPATH**/ ?>