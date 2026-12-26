<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\Overtime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        if ($user->canManage()) {
            return $this->adminDashboard($today);
        }

        return $this->employeeDashboard($user, $today);
    }

    protected function adminDashboard(string $today)
    {
        $totalEmployees = Employee::where('is_active', true)->count();

        $todayAttendances = Attendance::with(['employee.user', 'employee.department', 'branch'])
            ->where('date', $today)
            ->get();

        $presentCount = $todayAttendances->whereIn('status', ['present', 'late', 'early_leave', 'wfh'])->count();
        $onTimeCount = $todayAttendances->where('status', 'present')->count();
        $lateCount = $todayAttendances->where('status', 'late')->count();
        $wfhCount = $todayAttendances->where('status', 'wfh')->count();

        $todayLeaves = Leave::where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $absentCount = max(0, $totalEmployees - ($presentCount + $todayLeaves));
        $attendanceRate = $totalEmployees > 0 ? round(($presentCount / $totalEmployees) * 100) : 0;

        $pendingLeaves = Leave::with(['employee.user'])->where('status', 'pending')->latest()->take(5)->get();
        $pendingOvertimes = Overtime::with(['employee.user'])->where('status', 'pending')->latest()->take(5)->get();

        $recentAttendances = Attendance::with(['employee.user', 'employee.department', 'branch'])
            ->where('date', $today)
            ->whereNotNull('check_in_at')
            ->latest('check_in_at')
            ->take(10)
            ->get();

        // 7-day trend data for chart
        $chartDates = [];
        $chartPresent = [];
        $chartLate = [];

        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i)->toDateString();
            $label = Carbon::parse($d)->translatedFormat('D, d M');
            $chartDates[] = $label;

            $dayAtt = Attendance::where('date', $d)->get();
            $chartPresent[] = $dayAtt->whereIn('status', ['present', 'wfh'])->count();
            $chartLate[] = $dayAtt->where('status', 'late')->count();
        }

        $departments = Department::withCount(['employees' => fn ($q) => $q->where('is_active', true)])->get();
        $branches = Branch::where('is_active', true)->withCount(['employees' => fn ($q) => $q->where('is_active', true)])->get();

        return view('dashboard.admin', compact(
            'totalEmployees',
            'presentCount',
            'onTimeCount',
            'lateCount',
            'wfhCount',
            'todayLeaves',
            'absentCount',
            'attendanceRate',
            'pendingLeaves',
            'pendingOvertimes',
            'recentAttendances',
            'chartDates',
            'chartPresent',
            'chartLate',
            'departments',
            'branches'
        ));
    }

    protected function employeeDashboard($user, string $today)
    {
        $employee = $user->employee;

        if (!$employee) {
            return view('dashboard.no_employee');
        }

        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        $shift = $employee->shift;
        $branch = $employee->branch;

        // Current month stats
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $monthAttendances = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->get();

        $monthPresent = $monthAttendances->whereIn('status', ['present', 'late', 'early_leave', 'wfh'])->count();
        $monthLate = $monthAttendances->where('status', 'late')->count();
        $totalWorkMinutes = $monthAttendances->sum('work_duration_minutes');
        $totalWorkHours = round($totalWorkMinutes / 60, 1);

        $recentAttendances = Attendance::where('employee_id', $employee->id)
            ->latest('date')
            ->take(7)
            ->get();

        $pendingLeaves = Leave::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->get();

        return view('dashboard.employee', compact(
            'employee',
            'todayAttendance',
            'shift',
            'branch',
            'monthPresent',
            'monthLate',
            'totalWorkHours',
            'recentAttendances',
            'pendingLeaves'
        ));
    }
}
