<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Leave;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    /**
     * Employee list of leaves
     */
    public function index()
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $leaves = Leave::where('employee_id', $employee->id)->latest()->paginate(15);
        $remainingQuota = $employee->remaining_leave_quota;

        return view('leaves.index', compact('leaves', 'remainingQuota', 'employee'));
    }

    /**
     * Employee store leave request
     */
    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $validated = $request->validate([
            'type' => ['required', 'in:cuti,sakit,izin,wfh,dinas'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $totalDays = (int) $startDate->diffInDays($endDate) + 1;

        if ($validated['type'] === 'cuti' && $totalDays > $employee->remaining_leave_quota) {
            return back()->with('error', "Sisa cuti Anda tidak mencukupi ({$employee->remaining_leave_quota} hari tersisa, Anda mengajukan {$totalDays} hari).")->withInput();
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leaves/' . date('Y/m'), 'public');
        }

        $leave = Leave::create([
            'employee_id' => $employee->id,
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'],
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        AuditLog::record('REQUEST_LEAVE', "Pengajuan {$leave->type_label} oleh {$employee->user->name} ({$totalDays} hari)");

        return redirect()->route('leaves.index')->with('success', 'Pengajuan berhasil dikirim dan menunggu persetujuan HR/Manager.');
    }

    /**
     * Admin/Manager Leave Approvals List
     */
    public function adminIndex(Request $request)
    {
        $status = $request->input('status', 'all');
        $type = $request->input('type');
        $search = $request->input('search');

        $query = Leave::with(['employee.user', 'employee.department', 'approver']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($type) {
            $query->where('type', $type);
        }

        if ($search) {
            $query->whereHas('employee.user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        $leaves = $query->latest()->paginate(20)->withQueryString();

        $pendingCount = Leave::where('status', 'pending')->count();
        $approvedCount = Leave::where('status', 'approved')->count();
        $rejectedCount = Leave::where('status', 'rejected')->count();

        return view('leaves.admin', compact('leaves', 'status', 'type', 'search', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    /**
     * Approve leave request
     */
    public function approve(Request $request, Leave $leave)
    {
        $notes = $request->input('approval_notes');

        $leave->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approval_notes' => $notes,
            'approved_at' => now(),
        ]);

        // Auto-create/update attendance records for the dates of leave
        $period = CarbonPeriod::create($leave->start_date, $leave->end_date);
        $statusMap = [
            'cuti' => 'leave',
            'sakit' => 'sick',
            'izin' => 'permission',
            'wfh' => 'wfh',
            'dinas' => 'wfh',
        ];
        $attStatus = $statusMap[$leave->type] ?? 'leave';

        foreach ($period as $date) {
            $d = $date->toDateString();
            Attendance::updateOrCreate(
                [
                    'employee_id' => $leave->employee_id,
                    'date' => $d,
                ],
                [
                    'branch_id' => $leave->employee->branch_id,
                    'shift_id' => $leave->employee->shift_id,
                    'status' => $attStatus,
                    'in_notes' => "[Disetujui: {$leave->type_label}] " . $leave->reason,
                ]
            );
        }

        AuditLog::record('APPROVE_LEAVE', "Menyetujui pengajuan {$leave->type_label} {$leave->employee->user->name}");

        return back()->with('success', "Pengajuan {$leave->type_label} karyawan telah disetujui.");
    }

    /**
     * Reject leave request
     */
    public function reject(Request $request, Leave $leave)
    {
        $request->validate(['approval_notes' => ['required', 'string', 'max:500']]);

        $leave->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approval_notes' => $request->input('approval_notes'),
            'approved_at' => now(),
        ]);

        AuditLog::record('REJECT_LEAVE', "Menolak pengajuan {$leave->type_label} {$leave->employee->user->name}");

        return back()->with('info', "Pengajuan {$leave->type_label} ditolak.");
    }

    /**
     * Employee cancel leave
     */
    public function destroy(Leave $leave)
    {
        if ($leave->employee_id !== Auth::user()->employee?->id && !Auth::user()->canManage()) {
            abort(403);
        }

        if ($leave->status !== 'pending' && !Auth::user()->isAdmin()) {
            return back()->with('error', 'Hanya pengajuan dengan status pending yang dapat dibatalkan.');
        }

        $leave->delete();
        AuditLog::record('CANCEL_LEAVE', "Membatalkan pengajuan {$leave->type_label}");

        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }
}
