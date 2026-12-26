@extends('layouts.app')

@section('title', 'Profil Karyawan Belum Dihubungkan')

@section('content')
<div class="max-w-xl mx-auto my-12 bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm text-center">
    <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-3xl mx-auto mb-4">
        <i class="fa-solid fa-user-gear"></i>
    </div>
    <h2 class="text-xl font-bold text-slate-800">Akun Pengguna Belum Terhubung dengan Data Karyawan</h2>
    <p class="text-xs sm:text-sm text-slate-500 mt-2 mb-6">
        Akun Anda terdaftar sebagai administrator sistem namun belum dihubungkan ke data master karyawan dan kantor cabang.
    </p>
    <a href="{{ route('employees.index') }}" class="inline-flex items-center px-5 py-2.5 bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs rounded-xl shadow-sm transition-colors">
        <i class="fa-solid fa-users mr-2"></i> Buka Manajemen Karyawan
    </a>
</div>
@endsection
