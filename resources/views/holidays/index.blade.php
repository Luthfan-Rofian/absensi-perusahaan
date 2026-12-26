@extends('layouts.app')

@section('title', 'Hari Libur Nasional & Perusahaan')
@section('page_title', 'Master Kalender Hari Libur')
@section('page_subtitle', 'Kalender hari libur nasional dan cuti bersama resmi perusahaan')

@section('content')
<div class="space-y-6" x-data="{ createModal: false, editModal: false, activeHoliday: { id: '', name: '', date: '', description: '' } }">

    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-slate-800">Kalender Hari Libur Nasional & Perusahaan</h3>
            <p class="text-xs text-slate-500">Total: {{ $holidays->count() }} Hari Libur Terdaftar</p>
        </div>
        <button @click="createModal = true" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-500 text-white rounded-2xl text-xs font-bold shadow-md shadow-brand-600/30 flex items-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Hari Libur</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Nama Hari Libur</th>
                        <th class="px-5 py-3.5">Keterangan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($holidays as $h)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-bold font-mono text-slate-800 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 bg-rose-50 text-rose-700 rounded-lg">
                                <i class="fa-solid fa-calendar-day mr-1.5"></i> {{ $h->date->translatedFormat('l, d F Y') }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 font-bold text-slate-900">
                            {{ $h->name }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-500">
                            {{ $h->description ?: '-' }}
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                            <button type="button"
                                    @click='activeHoliday = { id: "{{ $h->id }}", name: @json($h->name), date: "{{ $h->date->format("Y-m-d") }}", description: @json($h->description ?? "") }; editModal = true'
                                    class="p-1.5 text-slate-400 hover:text-brand-600 rounded-lg hover:bg-brand-50" title="Edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </button>
                            <form method="POST" action="{{ route('holidays.destroy', $h) }}" onsubmit="return confirm('Hapus hari libur {{ addslashes($h->name) }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50" title="Hapus">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-8 text-slate-400">Belum ada hari libur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL CREATE -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl p-6" @click.outside="createModal = false">
            <h3 class="text-base font-bold text-slate-800 mb-4">Tambah Hari Libur</h3>
            <form method="POST" action="{{ route('holidays.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Libur *</label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Hari Libur *</label>
                    <input type="text" name="name" required placeholder="Contoh: HUT Kemerdekaan RI" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Keterangan Tambahan</label>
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
            <h3 class="text-base font-bold text-slate-800 mb-4">Edit Hari Libur</h3>
            <form :action="'{{ url('holidays') }}/' + activeHoliday.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Libur *</label>
                    <input type="date" name="date" x-model="activeHoliday.date" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Hari Libur *</label>
                    <input type="text" name="name" x-model="activeHoliday.name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Keterangan Tambahan</label>
                    <textarea name="description" x-model="activeHoliday.description" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold shadow-md shadow-brand-600/30">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
