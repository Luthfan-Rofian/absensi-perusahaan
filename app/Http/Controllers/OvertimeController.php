<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Overtime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OvertimeController extends Controller
{
    public function index()
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $overtimes = Overtime::where('employee_id', $employee->id)->latest()->paginate(15);
        return view('overtimes.index', compact('overtimes', 'employee'));
    }

    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:500'],
            'task_summary' => ['nullable', 'string', 'max:1000'],
        ]);

        $start = Carbon::parse($validated['date'] . ' ' . $validated['start_time']);
        $end = Carbon::parse($validated['date'] . ' ' . $validated['end_time']);
        if ($end->lte($start)) {
            $end->addDay();
        }
        $durationHours = round($start->diffInMinutes($end) / 60, 2);

        $overtime = Overtime::create([
            'employee_id' => $employee->id,
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'duration_hours' => $durationHours,
            'reason' => $validated['reason'],
            'task_summary' => $validated['task_summary'],
            'status' => 'pending',
        ]);

        AuditLog::record('REQUEST_OVERTIME', "Pengajuan lembur oleh {$employee->user->name} tanggal {$validated['date']} ({$durationHours} jam)");

        return redirect()->route('overtimes.index')->with('success', 'Pengajuan lembur berhasil dikirim.');
    }

    public function adminIndex(Request $request)
    {
        $status = $request->input('status', 'all');
        $search = $request->input('search');

        $query = Overtime::with(['employee.user', 'employee.department', 'approver']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('employee.user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        $overtimes = $query->latest()->paginate(20)->withQueryString();

        $pendingCount = Overtime::where('status', 'pending')->count();
        $approvedCount = Overtime::where('status', 'approved')->count();
        $rejectedCount = Overtime::where('status', 'rejected')->count();

        return view('overtimes.admin', compact('overtimes', 'status', 'search', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    public function approve(Request $request, Overtime $overtime)
    {
        $overtime->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approval_notes' => $request->input('approval_notes'),
            'approved_at' => now(),
        ]);

        AuditLog::record('APPROVE_OVERTIME', "Menyetujui lembur {$overtime->employee->user->name} ({$overtime->duration_hours} jam)");

        return back()->with('success', 'Pengajuan lembur telah disetujui.');
    }

    public function reject(Request $request, Overtime $overtime)
    {
        $request->validate(['approval_notes' => ['required', 'string', 'max:500']]);

        $overtime->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approval_notes' => $request->input('approval_notes'),
            'approved_at' => now(),
        ]);

        AuditLog::record('REJECT_OVERTIME', "Menolak lembur {$overtime->employee->user->name}");

        return back()->with('info', 'Pengajuan lembur ditolak.');
    }

    public function destroy(Overtime $overtime)
    {
        if ($overtime->employee_id !== Auth::user()->employee?->id && !Auth::user()->canManage()) {
            abort(403);
        }

        $overtime->delete();
        AuditLog::record('CANCEL_OVERTIME', "Membatalkan pengajuan lembur");

        return back()->with('success', 'Pengajuan lembur berhasil dihapus.');
    }
}
