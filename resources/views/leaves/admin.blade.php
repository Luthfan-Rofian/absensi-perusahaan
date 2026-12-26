@extends('layouts.app')

@section('title', 'Persetujuan Cuti & Izin')
@section('page_title', 'Persetujuan Cuti, Sakit & Izin')
@section('page_subtitle', 'Verifikasi dan proses permohonan ketidakhadiran karyawan')

@section('content')
<div class="space-y-6" x-data="{ rejectModal: false, activeLeaveId: '', approveModal: false }">

    <!-- Status Tabs & Counters -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-sm flex flex-wrap items-center justify-between gap-4">
        
        <div class="flex items-center space-x-2">
            <a href="{{ route('leaves.admin', ['status' => 'all']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua
            </a>
            <a href="{{ route('leaves.admin', ['status' => 'pending']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center {{ $status === 'pending' ? 'bg-amber-500 text-white' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                <span>Menunggu</span>
                <span class="ml-1.5 px-1.5 py-0.2 bg-white/20 rounded-full text-[10px]">{{ $pendingCount }}</span>
            </a>
            <a href="{{ route('leaves.admin', ['status' => 'approved']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'approved' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                Disetujui ({{ $approvedCount }})
            </a>
            <a href="{{ route('leaves.admin', ['status' => 'rejected']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $status === 'rejected' ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                Ditolak ({{ $rejectedCount }})
            </a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('leaves.admin') }}" class="flex items-center space-x-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama karyawan..." 
                   class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:outline-none">
            <button type="submit" class="px-3.5 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

    </div>

    <!-- Leaves Approvals Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Karyawan</th>
                        <th class="px-5 py-3.5">Departemen</th>
                        <th class="px-5 py-3.5">Jenis Permohonan</th>
                        <th class="px-5 py-3.5">Periode Tanggal</th>
                        <th class="px-5 py-3.5">Durasi</th>
                        <th class="px-5 py-3.5">Alasan</th>
                        <th class="px-5 py-3.5">Lampiran Dokumen</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leaves as $l)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-slate-900 block">{{ $l->employee->user->name }}</span>
                            <span class="text-[11px] text-slate-400 font-mono">{{ $l->employee->employee_code }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-medium text-slate-700">
                            {{ $l->employee->department?->name ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5 font-bold text-slate-800">
                            {{ $l->type_label }}
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="block font-semibold text-slate-800">{{ $l->start_date->translatedFormat('d M Y') }}</span>
                            <span class="text-[11px] text-slate-400">s/d {{ $l->end_date->translatedFormat('d M Y') }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-bold text-indigo-600">
                            {{ $l->total_days }} Hari
                        </td>
                        <td class="px-5 py-3.5 max-w-xs truncate" title="{{ $l->reason }}">
                            {{ $l->reason }}
                        </td>
                        <td class="px-5 py-3.5">
                            @if($l->attachment)
                                <a href="{{ asset('storage/' . $l->attachment) }}" target="_blank" class="inline-flex items-center text-brand-600 hover:text-brand-700 font-semibold">
                                    <i class="fa-solid fa-paperclip mr-1"></i> Buka File
                                </a>
                            @else
                                <span class="text-slate-400">Tidak Ada</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            {!! $l->status_badge !!}
                            @if($l->approval_notes)
                                <p class="text-[10px] text-slate-400 mt-0.5 truncate max-w-[150px]" title="{{ $l->approval_notes }}">
                                    Ket: {{ $l->approval_notes }}
                                </p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if($l->status === 'pending')
                            <div class="flex items-center justify-end space-x-2">
                                <form method="POST" action="{{ route('leaves.approve', $l) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg text-xs font-bold shadow-sm transition-colors">
                                        Setujui
                                    </button>
                                </form>

                                <button type="button" @click="rejectModal = true; activeLeaveId = '{{ $l->id }}'" 
                                        class="px-3 py-1 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg text-xs font-bold transition-colors">
                                    Tolak
                                </button>
                            </div>
                            @else
                            <span class="text-slate-400 text-[11px]">
                                Oleh: {{ $l->approver?->name ?? 'HR' }}
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-12 text-slate-400">
                            <i class="fa-solid fa-inbox text-4xl mb-2 text-slate-300 block"></i>
                            Tidak ada permohonan cuti atau izin dalam daftar ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leaves->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $leaves->links() }}
        </div>
        @endif
    </div>

    <!-- MODAL PENOLAKAN -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl p-6" @click.outside="rejectModal = false">
            <h3 class="text-base font-bold text-slate-800 mb-2">Tolak Permohonan Cuti/Izin</h3>
            <p class="text-xs text-slate-500 mb-4">Mohon berikan alasan penolakan agar karyawan mendapatkan penjelasan yang jelas.</p>

            <form :action="'{{ url('persetujuan-cuti') }}/' + activeLeaveId + '/reject'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alasan Penolakan</label>
                    <textarea name="approval_notes" rows="3" required placeholder="Contoh: Jadwal proyek mendesak, kuota staf minim di departemen" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 text-white rounded-xl text-xs font-bold">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
