<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\CompanySetting;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\Overtime;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Build normalized report dataset shared by index, CSV export, and print views.
     */
    private function buildReportData(Request $request): array
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $departmentId = $request->input('department_id');
        $branchId = $request->input('branch_id');
        $employeeId = $request->input('employee_id');

        $employeesQuery = Employee::with(['user', 'department', 'branch'])
            ->where('is_active', true);

        if ($departmentId) {
            $employeesQuery->where('department_id', $departmentId);
        }
        if ($branchId) {
            $employeesQuery->where('branch_id', $branchId);
        }
        if ($employeeId) {
            $employeesQuery->where('id', $employeeId);
        }

        $employees = $employeesQuery->get();

        $holidayDates = Holiday::whereBetween('date', [$startDate, $endDate])
            ->pluck('date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->all();

        $totalWorkDays = 0;
        if (Carbon::parse($startDate)->lte(Carbon::parse($endDate))) {
            foreach (CarbonPeriod::create($startDate, $endDate) as $day) {
                if (!$day->isWeekend() && !in_array($day->toDateString(), $holidayDates, true)) {
                    $totalWorkDays++;
                }
            }
        }

        $reports = [];
        foreach ($employees as $emp) {
            $attendances = Attendance::where('employee_id', $emp->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->get();

            $overtimeHours = round((float) Overtime::where('employee_id', $emp->id)
                ->where('status', 'approved')
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('duration_hours'), 1);

            $present = $attendances->where('status', 'present')->count();
            $late = $attendances->where('status', 'late')->count();
            $early = $attendances->where('status', 'early_leave')->count();
            $wfh = $attendances->where('status', 'wfh')->count();
            $sick = $attendances->where('status', 'sick')->count();
            $leave = $attendances->where('status', 'leave')->count();
            $permission = $attendances->where('status', 'permission')->count();

            $totalAttended = $present + $late + $early + $wfh;
            $absent = max(0, $totalWorkDays - ($totalAttended + $sick + $leave + $permission));

            $lateMinutes = (int) $attendances->sum('late_minutes');
            $workMinutes = (int) $attendances->sum('work_duration_minutes');
            $workHours = round($workMinutes / 60, 1);
            $pct = $totalWorkDays > 0 ? min(100, (int) round(($totalAttended / $totalWorkDays) * 100)) : 0;

            $reports[] = [
                'employee' => $emp,
                'present' => $present,
                'late' => $late,
                'early' => $early,
                'wfh' => $wfh,
                'sick' => $sick,
                'leave' => $leave,
                'permission' => $permission,
                'absent' => $absent,
                'total_attended' => $totalAttended,
                'late_minutes' => $lateMinutes,
                'work_hours' => $workHours,
                'overtime_hours' => $overtimeHours,
                'attendance_pct' => $pct,
                'pct' => $pct,
            ];
        }

        return compact('reports', 'startDate', 'endDate', 'departmentId', 'branchId', 'employeeId', 'totalWorkDays');
    }

    public function index(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['departments'] = Department::all();
        $data['branches'] = Branch::where('is_active', true)->get();
        $data['allEmployees'] = Employee::with('user')->where('is_active', true)->get();

        return view('reports.index', $data);
    }

    /**
     * Export attendance recap to CSV (Excel compatible)
     */
    public function exportCsv(Request $request)
    {
        $data = $this->buildReportData($request);
        $reports = $data['reports'];
        $startDate = $data['startDate'];
        $endDate = $data['endDate'];
        $totalWorkDays = $data['totalWorkDays'];

        $fileName = 'Rekap_Absensi_' . $startDate . '_sd_' . $endDate . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($reports, $totalWorkDays) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'NIK / Kode',
                'Nama Karyawan',
                'Departemen',
                'Kantor Cabang',
                'Hadir Tepat Waktu',
                'Terlambat',
                'Pulang Cepat',
                'WFH',
                'Sakit',
                'Cuti',
                'Izin',
                'Alpa / Tanpa Keterangan',
                'Total Hari Kerja',
                'Total Menit Telat',
                'Total Jam Kerja',
                'Jam Lembur Disetujui',
                'Persentase Kehadiran (%)',
            ]);

            $no = 1;
            foreach ($reports as $r) {
                $emp = $r['employee'];
                fputcsv($handle, [
                    $no++,
                    $emp->employee_code,
                    $emp->user->name,
                    $emp->department?->name ?? '-',
                    $emp->branch?->name ?? '-',
                    $r['present'],
                    $r['late'],
                    $r['early'],
                    $r['wfh'],
                    $r['sick'],
                    $r['leave'],
                    $r['permission'],
                    $r['absent'],
                    $totalWorkDays,
                    $r['late_minutes'],
                    $r['work_hours'],
                    $r['overtime_hours'],
                    $r['attendance_pct'] . '%',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Print-friendly monthly sheet view
     */
    public function print(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['companyName'] = CompanySetting::get('company_name', 'PT Nusantara Solusindo Mandiri');

        return view('reports.print', $data);
    }
}
