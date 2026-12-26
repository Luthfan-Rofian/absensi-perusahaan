@extends('layouts.app')

@section('title', 'Profil Pengguna')
@section('page_title', 'Pengaturan Profil Akun')
@section('page_subtitle', 'Kelola informasi identitas akun pribadi dan perbarui kata sandi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Profile Overview Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm flex items-center space-x-5">
        @if($user->avatar)
            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover shadow-lg border border-slate-200 shrink-0">
        @else
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-500 text-white font-extrabold text-2xl flex items-center justify-center shadow-lg shadow-brand-500/30 shrink-0">
                {{ substr($user->name, 0, 2) }}
            </div>
        @endif
        <div>
            <div class="flex items-center space-x-2">
                <h2 class="text-xl font-bold text-slate-800">{{ $user->name }}</h2>
                {!! $user->role_badge !!}
            </div>
            <p class="text-xs text-slate-500 mt-0.5">{{ $user->email }} • {{ $user->phone ?: 'Belum ada nomor telepon' }}</p>
            @if($employee)
                <p class="text-[11px] text-indigo-600 font-semibold mt-1">
                    {{ $employee->position }} • {{ $employee->department?->name ?? '-' }} ({{ $employee->branch?->name ?? '-' }})
                </p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Form Update Profile -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-800 pb-3 border-b border-slate-100 flex items-center">
                <i class="fa-regular fa-user mr-2 text-indigo-500"></i> Informasi Data Akun
            </h3>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Foto Profil (Opsional)</label>
                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Email *</label>
                    <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="081234567..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-500 text-white text-xs font-bold rounded-xl shadow-md shadow-brand-600/30 transition-all">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </div>

        <!-- Form Update Password -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-800 pb-3 border-b border-slate-100 flex items-center">
                <i class="fa-solid fa-lock mr-2 text-amber-500"></i> Perbarui Kata Sandi
            </h3>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kata Sandi Saat Ini *</label>
                    <input type="password" name="current_password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kata Sandi Baru *</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Ulangi Kata Sandi Baru *</label>
                    <input type="password" name="password_confirmation" required placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl shadow-md transition-all">
                        Ganti Kata Sandi
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection
