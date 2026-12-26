@extends('layouts.app')

@section('title', 'Laporan & Rekap Absensi')
@section('page_title', 'Rekapitulasi & Laporan Kehadiran')
@section('page_subtitle', 'Analisis komprehensif kehadiran karyawan, jam kerja, lembur, keterlambatan, dan ekspor data')

@section('content')
<div class="space-y-6">

    <!-- Filter Bar Card -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
        <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Departemen</label>
                <select name="department_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                    <option value="">Semua Departemen</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ $departmentId == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kantor Cabang</label>
                <select name="branch_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Karyawan</label>
                <select name="employee_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                    <option value="">Semua Karyawan</option>
                    @foreach($allEmployees as $emp)
                        <option value="{{ $emp->id }}" {{ $employeeId == $emp->id ? 'selected' : '' }}>{{ $emp->user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 py-2 px-4 bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center justify-center">
                    <i class="fa-solid fa-filter mr-1.5"></i> Terapkan
                </button>
                <a href="{{ route('reports.index') }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl" title="Reset">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>

        <!-- Actions Toolbar -->
        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs text-slate-500">
                Periode: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }}</strong> s/d <strong class="text-slate-800">{{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</strong> • Total Hari Kerja Efektif (Non-Libur): <strong class="text-indigo-600">{{ $totalWorkDays }} Hari</strong>
            </div>

            <div class="flex items-center space-x-2">
                <a href="{{ route('reports.export', request()->all()) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center">
                    <i class="fa-solid fa-file-excel mr-1.5"></i> Ekspor Excel (CSV)
                </a>
                <a href="{{ route('reports.print', request()->all()) }}" target="_blank" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center">
                    <i class="fa-solid fa-print mr-1.5"></i> Cetak / Print PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Comprehensive Recap Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3.5">Karyawan</th>
                        <th class="px-4 py-3.5">Departemen</th>
                        <th class="px-3 py-3.5 text-center text-emerald-700">Tepat Waktu</th>
                        <th class="px-3 py-3.5 text-center text-amber-700">Terlambat</th>
                        <th class="px-3 py-3.5 text-center text-blue-700">WFH</th>
                        <th class="px-3 py-3.5 text-center text-pink-700">Sakit</th>
                        <th class="px-3 py-3.5 text-center text-purple-700">Cuti</th>
                        <th class="px-3 py-3.5 text-center text-indigo-700">Izin</th>
                        <th class="px-3 py-3.5 text-center text-rose-700">Alpa</th>
                        <th class="px-4 py-3.5 text-center">Menit Telat</th>
                        <th class="px-4 py-3.5 text-center">Total Jam</th>
                        <th class="px-4 py-3.5 text-center text-cyan-700">Lembur</th>
                        <th class="px-4 py-3.5 text-right">% Hadir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $r)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 py-3.5">
                            <span class="font-bold text-slate-900 block">{{ $r['employee']->user->name }}</span>
                            <span class="text-[11px] text-slate-400 font-mono">{{ $r['employee']->employee_code }}</span>
                        </td>
                        <td class="px-4 py-3.5 font-medium text-slate-700">
                            {{ $r['employee']->department?->name ?? '-' }}
                        </td>
                        <td class="px-3 py-3.5 text-center font-bold text-emerald-600 bg-emerald-50/40">
                            {{ $r['present'] }}
                        </td>
                        <td class="px-3 py-3.5 text-center font-bold text-amber-600 bg-amber-50/40">
                            {{ $r['late'] }}
                        </td>
                        <td class="px-3 py-3.5 text-center font-medium text-blue-600">
                            {{ $r['wfh'] }}
                        </td>
                        <td class="px-3 py-3.5 text-center font-medium text-pink-600">
                            {{ $r['sick'] }}
                        </td>
                        <td class="px-3 py-3.5 text-center font-medium text-purple-600">
                            {{ $r['leave'] }}
                        </td>
                        <td class="px-3 py-3.5 text-center font-medium text-indigo-600">
                            {{ $r['permission'] }}
                        </td>
                        <td class="px-3 py-3.5 text-center font-bold text-rose-600 bg-rose-50/40">
                            {{ $r['absent'] }}
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono">
                            {{ $r['late_minutes'] > 0 ? $r['late_minutes'] . ' m' : '-' }}
                        </td>
                        <td class="px-4 py-3.5 text-center font-bold text-slate-800">
                            {{ $r['work_hours'] }} Jam
                        </td>
                        <td class="px-4 py-3.5 text-center font-bold text-cyan-600">
                            {{ $r['overtime_hours'] > 0 ? $r['overtime_hours'] . ' Jam' : '-' }}
                        </td>
                        <td class="px-4 py-3.5 text-right font-extrabold {{ $r['attendance_pct'] >= 90 ? 'text-emerald-600' : ($r['attendance_pct'] >= 75 ? 'text-amber-600' : 'text-rose-600') }}">
                            {{ $r['attendance_pct'] }}%
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="13" class="text-center py-10 text-slate-400">
                            Tidak ada data karyawan yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
