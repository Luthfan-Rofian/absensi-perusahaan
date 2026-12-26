@extends('layouts.app')

@section('title', 'Pengajuan Lembur')
@section('page_title', 'Pengajuan Lembur Kerja')
@section('page_subtitle', 'Ajukan waktu kerja tambahan di luar jam shift standar')

@section('content')
<div class="space-y-6" x-data="{ showModal: false }">

    <!-- Action Header -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-800">Manajemen Jam Kerja Lembur</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pastikan Anda telah berkoordinasi dengan atasan sebelum mengajukan lembur kerja.</p>
            </div>
        </div>

        <button @click="showModal = true" class="w-full sm:w-auto px-6 py-3.5 bg-cyan-600 hover:bg-cyan-500 text-white font-extrabold text-xs rounded-2xl shadow-lg shadow-cyan-600/30 transition-all flex items-center justify-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Ajukan Lembur Baru</span>
        </button>
    </div>

    <!-- Overtimes History Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">Daftar Pengajuan Lembur Saya</h3>
            <span class="text-xs text-slate-400">Total: {{ $overtimes->total() }} Pengajuan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal Lembur</th>
                        <th class="px-5 py-3.5">Jam Mulai</th>
                        <th class="px-5 py-3.5">Jam Selesai</th>
                        <th class="px-5 py-3.5">Total Durasi</th>
                        <th class="px-5 py-3.5">Alasan Lembur</th>
                        <th class="px-5 py-3.5">Ringkasan Tugas</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($overtimes as $o)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-slate-800">
                            {{ $o->date->translatedFormat('l, d M Y') }}
                        </td>
                        <td class="px-5 py-3.5 font-mono font-bold text-slate-700">
                            {{ substr($o->start_time, 0, 5) }} WIB
                        </td>
                        <td class="px-5 py-3.5 font-mono font-bold text-slate-700">
                            {{ substr($o->end_time, 0, 5) }} WIB
                        </td>
                        <td class="px-5 py-3.5 font-extrabold text-indigo-600">
                            {{ $o->duration_hours }} Jam
                        </td>
                        <td class="px-5 py-3.5 max-w-xs truncate" title="{{ $o->reason }}">
                            {{ $o->reason }}
                        </td>
                        <td class="px-5 py-3.5 max-w-xs truncate text-slate-500" title="{{ $o->task_summary }}">
                            {{ $o->task_summary ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5">
                            {!! $o->status_badge !!}
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if($o->status === 'pending')
                            <form method="POST" action="{{ route('overtimes.destroy', $o) }}" onsubmit="return confirm('Hapus pengajuan lembur ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 text-rose-600 hover:bg-rose-50 rounded-lg text-xs font-semibold transition-colors">
                                    Batalkan
                                </button>
                            </form>
                            @else
                                <span class="text-slate-300">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12 text-slate-400">
                            <i class="fa-solid fa-clock text-4xl mb-2 text-slate-300 block"></i>
                            Anda belum pernah mengajukan lembur kerja.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($overtimes->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $overtimes->links() }}
        </div>
        @endif
    </div>

    <!-- MODAL FORM PENGAJUAN LEMBUR -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl p-6" @click.outside="showModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-base font-bold text-slate-800">Form Pengajuan Lembur Kerja</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form method="POST" action="{{ route('overtimes.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Lembur</label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jam Mulai Lembur</label>
                        <input type="time" name="start_time" required value="17:30" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jam Selesai Lembur</label>
                        <input type="time" name="end_time" required value="20:30" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alasan Lembur</label>
                    <input type="text" name="reason" required placeholder="Contoh: Menyelesaikan target rilis modul absensi" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Rincian Pekerjaan yang Dikerjakan</label>
                    <textarea name="task_summary" rows="3" placeholder="Sebutkan deliverables atau tugas spesifik selama lembur..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <button type="button" @click="showModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-cyan-600 text-white rounded-xl text-xs font-bold shadow-md shadow-cyan-600/30">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
