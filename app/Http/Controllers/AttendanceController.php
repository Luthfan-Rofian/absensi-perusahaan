<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function __construct(protected AttendanceService $attendanceService)
    {
    }

    /**
     * Admin/HR Attendance Management List
     */
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $departmentId = $request->input('department_id');
        $branchId = $request->input('branch_id');
        $status = $request->input('status');
        $search = $request->input('search');

        $query = Attendance::with(['employee.user', 'employee.department', 'employee.shift', 'branch'])
            ->where('date', $date);

        if ($departmentId) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $departmentId));
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($sub) use ($search) {
                $sub->whereHas('employee.user', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('employee', fn ($q) => $q->where('employee_code', 'like', "%{$search}%"));
            });
        }

        $attendances = $query->latest('check_in_at')->paginate(25)->withQueryString();

        $departments = Department::all();
        $branches = Branch::where('is_active', true)->get();

        // Summary for filtered date
        $summaryQuery = Attendance::where('date', $date);
        $totalPresent = (clone $summaryQuery)->whereIn('status', ['present', 'late', 'early_leave', 'wfh'])->count();
        $totalLate = (clone $summaryQuery)->where('status', 'late')->count();
        $totalSick = (clone $summaryQuery)->where('status', 'sick')->count();
        $totalLeave = (clone $summaryQuery)->where('status', 'leave')->count();

        return view('attendance.index', compact(
            'attendances',
            'date',
            'departments',
            'branches',
            'departmentId',
            'branchId',
            'status',
            'search',
            'totalPresent',
            'totalLate',
            'totalSick',
            'totalLeave'
        ));
    }

    /**
     * Employee's Personal Attendance History
     */
    public function myAttendance(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Data profil karyawan Anda belum lengkap.');
        }

        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        $attendances = Attendance::with(['branch', 'shift'])
            ->where('employee_id', $employee->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->get();

        $presentDays = $attendances->whereIn('status', ['present', 'late', 'early_leave', 'wfh'])->count();
        $lateDays = $attendances->where('status', 'late')->count();
        $totalMinutes = $attendances->sum('work_duration_minutes');
        $totalHours = round($totalMinutes / 60, 1);

        return view('attendance.my', compact(
            'employee',
            'attendances',
            'month',
            'year',
            'presentDays',
            'lateDays',
            'totalHours'
        ));
    }

    /**
     * Show Live Check In Page (Camera + Geolocation)
     */
    public function showCheckIn()
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $today = Carbon::today()->toDateString();
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if ($todayAttendance && $todayAttendance->check_in_at) {
            return redirect()->route('dashboard')->with('info', 'Anda sudah melakukan absen masuk hari ini pukul ' . $todayAttendance->check_in_at->format('H:i') . ' WIB.');
        }

        $branch = $employee->branch;
        $shift = $employee->shift;

        return view('attendance.check_in', compact('employee', 'branch', 'shift'));
    }

    /**
     * Process Check In
     */
    public function processCheckIn(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Profil karyawan tidak ditemukan.'], 404);
        }

        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'photo' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
            'is_wfh' => ['nullable', 'boolean'],
        ]);

        try {
            $attendance = $this->attendanceService->checkIn($employee, $data);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Absen masuk berhasil dicatat! Status: ' . ($attendance->status === 'late' ? 'Terlambat' : 'Tepat Waktu'),
                    'attendance' => $attendance,
                ]);
            }

            return redirect()->route('dashboard')->with('success', 'Absen masuk berhasil! Status: ' . ($attendance->status === 'late' ? 'Terlambat' : 'Tepat Waktu'));
        } catch (\Illuminate\Validation\ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first();
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg)->withInput();
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Show Live Check Out Page (Camera + Geolocation)
     */
    public function showCheckOut()
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Profil karyawan tidak ditemukan.');
        }

        $today = Carbon::today()->toDateString();
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if (!$todayAttendance || !$todayAttendance->check_in_at) {
            return redirect()->route('dashboard')->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }

        if ($todayAttendance->check_out_at) {
            return redirect()->route('dashboard')->with('info', 'Anda sudah melakukan absen pulang hari ini pukul ' . $todayAttendance->check_out_at->format('H:i') . ' WIB.');
        }

        $branch = $employee->branch;
        $shift = $employee->shift;

        return view('attendance.check_out', compact('employee', 'branch', 'shift', 'todayAttendance'));
    }

    /**
     * Process Check Out
     */
    public function processCheckOut(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Profil karyawan tidak ditemukan.'], 404);
        }

        $data = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'photo' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $attendance = $this->attendanceService->checkOut($employee, $data);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Absen pulang berhasil dicatat! Terima kasih atas kerja keras Anda hari ini.',
                    'attendance' => $attendance,
                ]);
            }

            return redirect()->route('dashboard')->with('success', 'Absen pulang berhasil! Terima kasih atas kerja keras Anda.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first();
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg)->withInput();
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Admin manual attendance entry
     */
    public function manualStore(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'status' => ['required', 'in:present,late,early_leave,leave,sick,permission,wfh,absent'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $employee = Employee::findOrFail($data['employee_id']);

        $checkInAt = !empty($data['check_in_time']) ? Carbon::parse($data['date'] . ' ' . $data['check_in_time']) : null;
        $checkOutAt = !empty($data['check_out_time']) ? Carbon::parse($data['date'] . ' ' . $data['check_out_time']) : null;

        $workMinutes = ($checkInAt && $checkOutAt) ? (int) $checkInAt->diffInMinutes($checkOutAt) : 0;

        Attendance::updateOrCreate(
            ['employee_id' => $employee->id, 'date' => $data['date']],
            [
                'branch_id' => $employee->branch_id,
                'shift_id' => $employee->shift_id,
                'check_in_at' => $checkInAt,
                'check_out_at' => $checkOutAt,
                'status' => $data['status'],
                'in_notes' => $data['notes'] ? '[Manual Admin] ' . $data['notes'] : '[Input Manual Admin]',
                'work_duration_minutes' => $workMinutes,
            ]
        );

        AuditLog::record('MANUAL_ATTENDANCE', "Admin input absensi manual untuk {$employee->user->name} tanggal {$data['date']}");

        return back()->with('success', 'Data absensi berhasil disimpan secara manual.');
    }

    /**
     * Admin delete attendance
     */
    public function destroy(Attendance $attendance)
    {
        $name = $attendance->employee?->user?->name ?? 'Karyawan';
        $date = $attendance->date;
        $attendance->delete();

        AuditLog::record('DELETE_ATTENDANCE', "Hapus data absensi {$name} tanggal {$date}");

        return back()->with('success', 'Data absensi berhasil dihapus.');
    }
}
