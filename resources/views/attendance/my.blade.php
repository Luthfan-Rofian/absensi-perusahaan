@extends('layouts.app')

@section('title', 'Riwayat Absensi Saya')
@section('page_title', 'Riwayat Absensi Saya')
@section('page_subtitle', 'Rekap data kehadiran bulanan dan catatan waktu kerja pribadi')

@section('content')
<div class="space-y-6">

    <!-- Month Picker & Stats -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <form method="GET" action="{{ route('attendance.my') }}" class="flex items-center space-x-3 w-full sm:w-auto">
            <select name="month" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>

            <select name="year" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800">
                @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="px-4 py-2 bg-brand-600 hover:bg-brand-500 text-white rounded-xl text-xs font-bold transition-colors">
                Tampilkan
            </button>
        </form>

        <!-- Quick Counters -->
        <div class="flex items-center space-x-4 text-xs">
            <div class="text-right">
                <span class="text-slate-400 block text-[11px] font-bold uppercase">Kehadiran</span>
                <span class="font-bold text-emerald-600 text-sm">{{ $presentDays }} Hari</span>
            </div>
            <div class="h-8 border-l border-slate-200"></div>
            <div class="text-right">
                <span class="text-slate-400 block text-[11px] font-bold uppercase">Terlambat</span>
                <span class="font-bold text-amber-600 text-sm">{{ $lateDays }} Kali</span>
            </div>
            <div class="h-8 border-l border-slate-200"></div>
            <div class="text-right">
                <span class="text-slate-400 block text-[11px] font-bold uppercase">Jam Kerja</span>
                <span class="font-bold text-indigo-600 text-sm">{{ $totalHours }} Jam</span>
            </div>
        </div>

    </div>

    <!-- Attendance Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Shift Kerja</th>
                        <th class="px-5 py-3.5">Jam Masuk</th>
                        <th class="px-5 py-3.5">Jam Pulang</th>
                        <th class="px-5 py-3.5">Total Jam Kerja</th>
                        <th class="px-5 py-3.5">Keterlambatan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($attendances as $att)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-slate-900">
                            {{ $att->date->translatedFormat('l, d M Y') }}
                        </td>
                        <td class="px-5 py-3.5 font-medium text-slate-700">
                            {{ $att->shift?->name ?? 'Regular Pagi' }}
                        </td>
                        <td class="px-5 py-3.5 font-mono font-bold text-slate-800">
                            {{ $att->check_in_time_formatted }} WIB
                        </td>
                        <td class="px-5 py-3.5 font-mono text-slate-700">
                            {{ $att->check_out_time_formatted }} WIB
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">
                            {{ $att->work_duration_formatted }}
                        </td>
                        <td class="px-5 py-3.5">
                            @if($att->late_minutes > 0)
                                <span class="text-amber-600 font-bold font-mono">+{{ $att->late_minutes }} mnt</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            {!! $att->status_badge !!}
                        </td>
                        <td class="px-5 py-3.5 text-slate-500 max-w-xs truncate" title="{{ $att->in_notes ?? $att->out_notes }}">
                            {{ $att->in_notes ?: ($att->out_notes ?: '-') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12 text-slate-400">
                            <i class="fa-regular fa-calendar-xmark text-4xl mb-2 text-slate-300 block"></i>
                            Tidak ada catatan presensi pada bulan ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
