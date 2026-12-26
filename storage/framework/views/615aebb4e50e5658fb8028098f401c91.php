<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - <?php echo e(\App\Models\CompanySetting::get('company_name', 'PresensiPro')); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Leaflet.js Map CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="h-full flex flex-col font-sans text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <div class="min-h-full flex">
        <!-- Sidebar Backdrop for Mobile -->
        <div x-show="sidebarOpen" 
             x-cloak
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden transition-opacity"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
               class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-white flex flex-col transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 shrink-0 shadow-2xl lg:shadow-none">
            
            <!-- Logo & Brand -->
            <div class="h-20 flex items-center px-6 border-b border-slate-800/80 bg-slate-950/40">
                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-3.5">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-400 flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                        <i class="fa-solid fa-fingerprint text-2xl"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight text-white flex items-center">
                            Presensi<span class="text-indigo-400">Pro</span>
                        </span>
                        <p class="text-[11px] font-medium text-slate-400 truncate max-w-[150px]">
                            <?php echo e(\App\Models\CompanySetting::get('company_name', 'Sistem Perusahaan')); ?>

                        </p>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-5 space-y-7 overflow-y-auto custom-scrollbar">
                
                <!-- Main Navigation -->
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Utama</p>
                    <div class="space-y-1">
                        <a href="<?php echo e(route('dashboard')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('dashboard') ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-gauge-high w-5 text-center mr-3 text-base <?php echo e(request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400'); ?>"></i>
                            Dashboard
                        </a>
                    </div>
                </div>

                <!-- Karyawan Self-Service Navigation -->
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Presensi Karyawan</p>
                    <div class="space-y-1">
                        <a href="<?php echo e(route('attendance.checkin')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('attendance.checkin') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-camera-retro w-5 text-center mr-3 text-base <?php echo e(request()->routeIs('attendance.checkin') ? 'text-white' : 'text-emerald-400'); ?>"></i>
                            Absen Masuk (Live)
                        </a>

                        <a href="<?php echo e(route('attendance.checkout')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('attendance.checkout') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center mr-3 text-base <?php echo e(request()->routeIs('attendance.checkout') ? 'text-white' : 'text-blue-400'); ?>"></i>
                            Absen Pulang (Live)
                        </a>

                        <a href="<?php echo e(route('attendance.my')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('attendance.my') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-calendar-check w-5 text-center mr-3 text-base text-slate-400"></i>
                            Riwayat Absensi Saya
                        </a>

                        <a href="<?php echo e(route('leaves.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('leaves.index') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-file-signature w-5 text-center mr-3 text-base text-slate-400"></i>
                            Pengajuan Cuti & Izin
                        </a>

                        <a href="<?php echo e(route('overtimes.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('overtimes.index') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-clock-rotate-left w-5 text-center mr-3 text-base text-slate-400"></i>
                            Pengajuan Lembur
                        </a>
                    </div>
                </div>

                <!-- Management Navigation (Admin, HR, Manager) -->
                <?php if(auth()->user()->canManage()): ?>
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Manajemen & Verifikasi</p>
                    <div class="space-y-1">
                        <a href="<?php echo e(route('attendance.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('attendance.index') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-clipboard-user w-5 text-center mr-3 text-base text-indigo-400"></i>
                            Monitoring Absensi
                        </a>

                        <a href="<?php echo e(route('leaves.admin')); ?>" 
                           class="flex items-center justify-between px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('leaves.admin') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <div class="flex items-center">
                                <i class="fa-solid fa-stamp w-5 text-center mr-3 text-base text-amber-400"></i>
                                Persetujuan Cuti & Izin
                            </div>
                            <?php $pendingLeaveCount = \App\Models\Leave::where('status', 'pending')->count(); ?>
                            <?php if($pendingLeaveCount > 0): ?>
                                <span class="bg-amber-500 text-white text-[11px] font-bold px-2 py-0.5 rounded-full"><?php echo e($pendingLeaveCount); ?></span>
                            <?php endif; ?>
                        </a>

                        <a href="<?php echo e(route('overtimes.admin')); ?>" 
                           class="flex items-center justify-between px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('overtimes.admin') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <div class="flex items-center">
                                <i class="fa-solid fa-business-time w-5 text-center mr-3 text-base text-cyan-400"></i>
                                Persetujuan Lembur
                            </div>
                            <?php $pendingOtCount = \App\Models\Overtime::where('status', 'pending')->count(); ?>
                            <?php if($pendingOtCount > 0): ?>
                                <span class="bg-cyan-500 text-white text-[11px] font-bold px-2 py-0.5 rounded-full"><?php echo e($pendingOtCount); ?></span>
                            <?php endif; ?>
                        </a>

                        <a href="<?php echo e(route('reports.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('reports.*') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-chart-pie w-5 text-center mr-3 text-base text-teal-400"></i>
                            Rekap & Laporan
                        </a>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Super Admin & HR Admin Master Data Navigation -->
                <?php if(auth()->user()->isAdmin()): ?>
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Master Data & Organisasi</p>
                    <div class="space-y-1">
                        <a href="<?php echo e(route('employees.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('employees.*') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-users w-5 text-center mr-3 text-base text-slate-400"></i>
                            Kelola Karyawan
                        </a>

                        <a href="<?php echo e(route('departments.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('departments.index') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-sitemap w-5 text-center mr-3 text-base text-slate-400"></i>
                            Departemen
                        </a>

                        <a href="<?php echo e(route('branches.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('branches.index') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-map-location-dot w-5 text-center mr-3 text-base text-slate-400"></i>
                            Kantor & Geofencing
                        </a>

                        <a href="<?php echo e(route('shifts.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('shifts.index') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-user-clock w-5 text-center mr-3 text-base text-slate-400"></i>
                            Jadwal Shift Kerja
                        </a>

                        <a href="<?php echo e(route('holidays.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('holidays.index') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-calendar-xmark w-5 text-center mr-3 text-base text-slate-400"></i>
                            Hari Libur Nasional
                        </a>

                        <a href="<?php echo e(route('settings.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('settings.index') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-sliders w-5 text-center mr-3 text-base text-slate-400"></i>
                            Pengaturan & Audit
                        </a>

                        <a href="<?php echo e(route('backups.index')); ?>" 
                           class="flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('backups.*') ? 'bg-brand-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>">
                            <i class="fa-solid fa-cloud-arrow-up w-5 text-center mr-3 text-base text-emerald-400"></i>
                            Backup & Restore
                        </a>
                    </div>
                </div>
                <?php endif; ?>

            </nav>

            <!-- User Quick Footer Card -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/60">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 truncate">
                        <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-sm text-indigo-400 shrink-0">
                            <?php echo e(substr(auth()->user()->name, 0, 2)); ?>

                        </div>
                        <div class="truncate">
                            <p class="text-sm font-semibold text-white truncate leading-tight"><?php echo e(auth()->user()->name); ?></p>
                            <span class="text-[11px] text-slate-400 capitalize"><?php echo e(str_replace('_', ' ', auth()->user()->role)); ?></span>
                        </div>
                    </div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" title="Logout" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-slate-800 rounded-lg transition-colors">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50">
            
            <!-- Top Navbar -->
            <header class="h-20 bg-white border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between shadow-sm sticky top-0 z-30">
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2.5 text-slate-500 hover:bg-slate-100 rounded-xl lg:hidden focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1>
                        <p class="text-xs text-slate-500 hidden sm:block"><?php echo $__env->yieldContent('page_subtitle', 'Sistem Absensi & Manajemen Kehadiran Perusahaan'); ?></p>
                    </div>
                </div>

                <!-- Right Toolbar: Live Clock & Profile Dropdown -->
                <div class="flex items-center space-x-3 sm:space-x-5">
                    
                    <!-- Live Digital Clock (WIB) -->
                    <div class="hidden md:flex items-center space-x-2.5 bg-slate-100/80 px-4 py-2 rounded-xl border border-slate-200/60 text-slate-700">
                        <i class="fa-regular fa-clock text-brand-600 text-sm"></i>
                        <span id="live-clock" class="text-xs font-semibold tabular-nums tracking-wide">--:--:-- WIB</span>
                        <span class="text-slate-300">|</span>
                        <span class="text-xs font-medium text-slate-500"><?php echo e(\Carbon\Carbon::now()->translatedFormat('l, d M Y')); ?></span>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="flex items-center space-x-3 p-1.5 rounded-xl hover:bg-slate-100 transition-colors focus:outline-none">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-500 text-white font-bold text-xs flex items-center justify-center shadow-sm">
                                <?php echo e(substr(auth()->user()->name, 0, 2)); ?>

                            </div>
                            <div class="text-left hidden sm:block">
                                <p class="text-xs font-bold text-slate-800 leading-tight"><?php echo e(auth()->user()->name); ?></p>
                                <p class="text-[11px] text-slate-400 capitalize"><?php echo e(str_replace('_', ' ', auth()->user()->role)); ?></p>
                            </div>
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs hidden sm:block transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                            
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-800"><?php echo e(auth()->user()->name); ?></p>
                                <p class="text-[11px] text-slate-400 truncate"><?php echo e(auth()->user()->email); ?></p>
                            </div>

                            <a href="<?php echo e(route('profile.show')); ?>" class="flex items-center px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                                <i class="fa-regular fa-user mr-2.5 text-slate-400"></i>
                                Pengaturan Profil
                            </a>

                            <div class="my-1 border-t border-slate-100"></div>

                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full flex items-center px-4 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 transition-colors">
                                    <i class="fa-solid fa-arrow-right-from-bracket mr-2.5 text-rose-400"></i>
                                    Keluar / Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto px-4 sm:px-8 py-6 custom-scrollbar">
                
                <!-- Flash Messages -->
                <?php if(session('success')): ?>
                <div class="mb-6 flex items-center p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 shadow-sm transition-all" x-data="{ show: true }" x-show="show">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mr-3 shrink-0">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="flex-1 text-sm font-medium"><?php echo e(session('success')); ?></div>
                    <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 p-1"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                <div class="mb-6 flex items-center p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 shadow-sm transition-all" x-data="{ show: true }" x-show="show">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center mr-3 shrink-0">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="flex-1 text-sm font-medium"><?php echo e(session('error')); ?></div>
                    <button @click="show = false" class="text-rose-500 hover:text-rose-700 p-1"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <?php endif; ?>

                <?php if(session('info')): ?>
                <div class="mb-6 flex items-center p-4 bg-sky-50 border border-sky-200 rounded-2xl text-sky-800 shadow-sm transition-all" x-data="{ show: true }" x-show="show">
                    <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center mr-3 shrink-0">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div class="flex-1 text-sm font-medium"><?php echo e(session('info')); ?></div>
                    <button @click="show = false" class="text-sky-500 hover:text-sky-700 p-1"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 shadow-sm" x-data="{ show: true }" x-show="show">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center text-sm font-bold text-rose-900">
                            <i class="fa-solid fa-circle-exclamation mr-2"></i> Mohon periksa kembali input Anda:
                        </div>
                        <button @click="show = false" class="text-rose-500 hover:text-rose-700 p-1"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 text-rose-700">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Yield Content -->
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <!-- Live Digital Clock Script -->
    <script>
        function updateClock() {
            const clockEl = document.getElementById('live-clock');
            if (!clockEl) return;
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            clockEl.textContent = `${hours}:${minutes}:${seconds} WIB`;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\absensi-perusahaan\resources\views/layouts/app.blade.php ENDPATH**/ ?>