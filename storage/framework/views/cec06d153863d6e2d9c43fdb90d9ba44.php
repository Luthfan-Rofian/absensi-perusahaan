<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo e(\App\Models\CompanySetting::get('company_name', 'PresensiPro')); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: { 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca' }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="h-full font-sans antialiased bg-slate-950 flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8">

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center mb-8">
        <div class="inline-flex w-16 h-16 rounded-2xl bg-gradient-to-tr from-indigo-600 via-brand-600 to-indigo-400 items-center justify-center text-white shadow-xl shadow-indigo-500/25 mb-4">
            <i class="fa-solid fa-fingerprint text-3xl"></i>
        </div>
        <h2 class="text-3xl font-extrabold text-white tracking-tight">
            Presensi<span class="text-indigo-400">Pro</span>
        </h2>
        <p class="mt-2 text-sm text-slate-400 font-medium">
            <?php echo e(\App\Models\CompanySetting::get('company_name', 'PT Nusantara Solusindo Mandiri')); ?>

        </p>
    </div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-slate-900 border border-slate-800 py-8 px-6 sm:px-10 shadow-2xl rounded-3xl">
            
            <?php if(session('success')): ?>
            <div class="mb-5 p-3.5 bg-emerald-500/10 border border-emerald-500/30 rounded-xl text-emerald-400 text-xs flex items-center">
                <i class="fa-solid fa-check mr-2"></i> <?php echo e(session('success')); ?>

            </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
            <div class="mb-5 p-3.5 bg-rose-500/10 border border-rose-500/30 rounded-xl text-rose-400 text-xs flex items-center">
                <i class="fa-solid fa-circle-exclamation mr-2"></i> <?php echo e($errors->first()); ?>

            </div>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="<?php echo e(route('login.attempt')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Alamat Email Perusahaan</label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-regular fa-envelope text-sm"></i>
                        </div>
                        <input id="email" name="email" type="email" required autocomplete="email" 
                               value="<?php echo e(old('email', 'admin@nusantara.com')); ?>" 
                               class="block w-full pl-10 pr-4 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
                               placeholder="nama@nusantara.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Kata Sandi</label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               value="password123"
                               class="block w-full pl-10 pr-10 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
                               placeholder="••••••••">
                        <button type="button" onclick="togglePass()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-300">
                            <i id="passIcon" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between py-1">
                    <label class="flex items-center text-xs text-slate-400 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-800 border-slate-700 text-indigo-600 focus:ring-indigo-500">
                        <span class="ml-2">Ingat sesi saya</span>
                    </label>
                    <span class="text-xs text-indigo-400 font-medium">Laravel 13 • PHP 8.3</span>
                </div>

                <button type="submit" class="w-full py-3.5 px-4 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-500 shadow-lg shadow-indigo-600/30 transition-all duration-200 flex items-center justify-center">
                    <span>Masuk ke Dashboard</span>
                    <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                </button>
            </form>

            <!-- 1-Click Demo Accounts Switcher -->
            <div class="mt-8 pt-6 border-t border-slate-800">
                <p class="text-center text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">
                    <i class="fa-solid fa-bolt text-amber-400 mr-1.5"></i> 1-Klik Akun Demo Cepat
                </p>
                <div class="grid grid-cols-2 gap-2 text-left">
                    <button type="button" onclick="setDemo('admin@nusantara.com', 'password123')" 
                            class="p-2.5 bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 rounded-xl transition-all text-xs group">
                        <span class="font-bold text-white group-hover:text-indigo-400 block truncate">Super Admin</span>
                        <span class="text-[10px] text-slate-400">admin@nusantara.com</span>
                    </button>

                    <button type="button" onclick="setDemo('hr@nusantara.com', 'password123')" 
                            class="p-2.5 bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 rounded-xl transition-all text-xs group">
                        <span class="font-bold text-white group-hover:text-emerald-400 block truncate">Admin HR</span>
                        <span class="text-[10px] text-slate-400">hr@nusantara.com</span>
                    </button>

                    <button type="button" onclick="setDemo('manager.it@nusantara.com', 'password123')" 
                            class="p-2.5 bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 rounded-xl transition-all text-xs group">
                        <span class="font-bold text-white group-hover:text-cyan-400 block truncate">Manager IT</span>
                        <span class="text-[10px] text-slate-400">manager.it@nusantara.com</span>
                    </button>

                    <button type="button" onclick="setDemo('ahmad@nusantara.com', 'password123')" 
                            class="p-2.5 bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 rounded-xl transition-all text-xs group">
                        <span class="font-bold text-white group-hover:text-amber-400 block truncate">Staff Karyawan</span>
                        <span class="text-[10px] text-slate-400">ahmad@nusantara.com</span>
                    </button>
                </div>
            </div>

        </div>
        <p class="text-center text-xs text-slate-500 mt-6">
            &copy; <?php echo e(date('Y')); ?> <?php echo e(\App\Models\CompanySetting::get('company_name', 'PresensiPro')); ?> • Versi Enterprise
        </p>
    </div>

    <script>
        function setDemo(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
            document.getElementById('loginForm').submit();
        }

        function togglePass() {
            const input = document.getElementById('password');
            const icon = document.getElementById('passIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fa-regular fa-eye-slash text-sm';
            } else {
                input.type = 'password';
                icon.className = 'fa-regular fa-eye text-sm';
            }
        }
    </script>
</body>
</html>
<?php /**PATH D:\absensi-perusahaan\resources\views/auth/login.blade.php ENDPATH**/ ?>