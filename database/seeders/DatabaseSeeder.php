<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\CompanySetting;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\Overtime;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Company Settings
        CompanySetting::set('company_name', 'PT Nusantara Solusindo Mandiri');
        CompanySetting::set('company_email', 'hr@nusantara-tech.co.id');
        CompanySetting::set('company_phone', '(021) 5790-1234');
        CompanySetting::set('company_address', 'Gedung Graha Mandiri Lt. 15, Jl. Imam Bonjol No. 61, Jakarta Pusat 10310');
        CompanySetting::set('strict_gps', '0'); // Set default flexible for demo so user can test checkin from anywhere
        CompanySetting::set('require_photo', '1');
        CompanySetting::set('default_leave_quota', '12');

        // 2. Branches
        $branchJkt = Branch::create([
            'name' => 'Kantor Pusat Jakarta (Graha Mandiri)',
            'code' => 'JKT-HO',
            'address' => 'Jl. Imam Bonjol No. 61, Menteng, Jakarta Pusat',
            'latitude' => -6.1983050,
            'longitude' => 106.8228500,
            'radius_meters' => 150,
            'is_active' => true,
        ]);

        $branchBdg = Branch::create([
            'name' => 'Bandung Tech Hub (Dago)',
            'code' => 'BDG-01',
            'address' => 'Jl. Ir. H. Juanda No. 120, Dago, Bandung',
            'latitude' => -6.8927000,
            'longitude' => 107.6105000,
            'radius_meters' => 200,
            'is_active' => true,
        ]);

        $branchSby = Branch::create([
            'name' => 'Surabaya Commercial Office',
            'code' => 'SBY-01',
            'address' => 'Jl. Pemuda No. 31-37, Surabaya',
            'latitude' => -7.2654000,
            'longitude' => 112.7482000,
            'radius_meters' => 150,
            'is_active' => true,
        ]);

        // 3. Departments
        $deptIT = Department::create([
            'name' => 'Information Technology & Engineering',
            'code' => 'IT',
            'description' => 'Software development, infrastructure, dan security teknologi perusahaan.',
        ]);

        $deptHR = Department::create([
            'name' => 'Human Resources & General Affairs',
            'code' => 'HR',
            'description' => 'Pengelolaan talenta, rekrutmen, absensi, dan kesejahteraan karyawan.',
        ]);

        $deptFin = Department::create([
            'name' => 'Finance & Accounting',
            'code' => 'FIN',
            'description' => 'Pengelolaan anggaran, pembukuan, payroll, dan pajak.',
        ]);

        $deptMkt = Department::create([
            'name' => 'Sales & Digital Marketing',
            'code' => 'MKT',
            'description' => 'Pengembangan pasar, akuisisi klien, dan promosi digital.',
        ]);

        $deptOps = Department::create([
            'name' => 'Operations & Client Success',
            'code' => 'OPS',
            'description' => 'Operasional harian dan pendampingan layanan klien.',
        ]);

        // 4. Shifts
        $shiftReguler = Shift::create([
            'name' => 'Regular Pagi (08:00 - 17:00)',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'late_tolerance_minutes' => 15,
            'is_night_shift' => false,
            'description' => 'Shift kerja standar hari Senin s/d Jumat.',
            'is_active' => true,
        ]);

        $shiftSiang = Shift::create([
            'name' => 'Shift Siang (13:00 - 21:00)',
            'start_time' => '13:00',
            'end_time' => '21:00',
            'late_tolerance_minutes' => 15,
            'is_night_shift' => false,
            'description' => 'Shift siang operasional dan customer support.',
            'is_active' => true,
        ]);

        $shiftWfh = Shift::create([
            'name' => 'Fleksibel / WFH (09:00 - 18:00)',
            'start_time' => '09:00',
            'end_time' => '18:00',
            'late_tolerance_minutes' => 30,
            'is_night_shift' => false,
            'description' => 'Shift khusus karyawan remote dan WFH.',
            'is_active' => true,
        ]);

        // 5. Users & Employees
        // Password for all demo accounts: password123
        $defaultPassword = Hash::make('password123');

        // Super Admin
        User::create([
            'name' => 'Pratama Wicaksana (Super Admin)',
            'email' => 'admin@nusantara.com',
            'password' => $defaultPassword,
            'role' => 'super_admin',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        // Admin HR
        $userHr = User::create([
            'name' => 'Dewi Sartika (HR Admin)',
            'email' => 'hr@nusantara.com',
            'password' => $defaultPassword,
            'role' => 'admin_hr',
            'phone' => '081234567891',
            'is_active' => true,
        ]);

        Employee::create([
            'user_id' => $userHr->id,
            'department_id' => $deptHR->id,
            'branch_id' => $branchJkt->id,
            'shift_id' => $shiftReguler->id,
            'employee_code' => 'EMP-2024-001',
            'nip' => '199005122020122001',
            'position' => 'HR Operations Specialist',
            'join_date' => '2023-01-10',
            'employment_status' => 'tetap',
            'gender' => 'P',
            'phone' => '081234567891',
            'address' => 'Jl. Tebet Barat Dalam No. 14, Jakarta Selatan',
            'annual_leave_quota' => 12,
            'is_active' => true,
        ]);

        // Manager IT
        $userManager = User::create([
            'name' => 'Budi Santoso, S.Kom (IT Manager)',
            'email' => 'manager.it@nusantara.com',
            'password' => $defaultPassword,
            'role' => 'manager',
            'phone' => '081234567892',
            'is_active' => true,
        ]);

        $empManager = Employee::create([
            'user_id' => $userManager->id,
            'department_id' => $deptIT->id,
            'branch_id' => $branchJkt->id,
            'shift_id' => $shiftReguler->id,
            'employee_code' => 'EMP-2024-002',
            'nip' => '198808202018031002',
            'position' => 'Engineering Manager',
            'join_date' => '2022-03-01',
            'employment_status' => 'tetap',
            'gender' => 'L',
            'phone' => '081234567892',
            'address' => 'Jl. Kalibata Raya No. 45, Jakarta Selatan',
            'annual_leave_quota' => 12,
            'is_active' => true,
        ]);

        // Staff Employees
        $staffData = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@nusantara.com',
                'code' => 'EMP-2024-003',
                'nip' => '199403152021011003',
                'position' => 'Senior Fullstack Developer',
                'dept' => $deptIT,
                'branch' => $branchJkt,
                'shift' => $shiftReguler,
                'gender' => 'L',
                'phone' => '081298765431',
                'address' => 'Cilandak Timur, Pasar Minggu, Jakarta Selatan',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@nusantara.com',
                'code' => 'EMP-2024-004',
                'nip' => '199611222022042004',
                'position' => 'Product Designer (UI/UX)',
                'dept' => $deptIT,
                'branch' => $branchBdg,
                'shift' => $shiftWfh,
                'gender' => 'P',
                'phone' => '081298765432',
                'address' => 'Jl. Tubagus Ismail No. 8, Bandung',
            ],
            [
                'name' => 'Dian Pratama',
                'email' => 'dian@nusantara.com',
                'code' => 'EMP-2024-005',
                'nip' => '199705142023021005',
                'position' => 'QA & Test Automation Engineer',
                'dept' => $deptIT,
                'branch' => $branchJkt,
                'shift' => $shiftReguler,
                'gender' => 'L',
                'phone' => '081298765433',
                'address' => 'Jl. Cipinang Muara No. 19, Jakarta Timur',
            ],
            [
                'name' => 'Maya Anggraini',
                'email' => 'maya@nusantara.com',
                'code' => 'EMP-2024-006',
                'nip' => '199507192021082006',
                'position' => 'Senior Financial Analyst',
                'dept' => $deptFin,
                'branch' => $branchJkt,
                'shift' => $shiftReguler,
                'gender' => 'P',
                'phone' => '081298765434',
                'address' => 'Jl. Rawamangun Muka No. 7, Jakarta Timur',
            ],
            [
                'name' => 'Rizky Ramadhan',
                'email' => 'rizky@nusantara.com',
                'code' => 'EMP-2024-007',
                'nip' => '199801102023061007',
                'position' => 'Digital Marketing Lead',
                'dept' => $deptMkt,
                'branch' => $branchSby,
                'shift' => $shiftReguler,
                'gender' => 'L',
                'phone' => '081298765435',
                'address' => 'Jl. Gubeng Kertajaya No. 12, Surabaya',
            ],
            [
                'name' => 'Nadia Putri',
                'email' => 'nadia@nusantara.com',
                'code' => 'EMP-2024-008',
                'nip' => '199909282024012008',
                'position' => 'Client Success Specialist',
                'dept' => $deptOps,
                'branch' => $branchJkt,
                'shift' => $shiftSiang,
                'gender' => 'P',
                'phone' => '081298765436',
                'address' => 'Jl. Kemang Raya No. 22, Jakarta Selatan',
            ],
        ];

        $employees = [];
        $employees[] = $empManager;

        foreach ($staffData as $s) {
            $u = User::create([
                'name' => $s['name'],
                'email' => $s['email'],
                'password' => $defaultPassword,
                'role' => 'employee',
                'phone' => $s['phone'],
                'is_active' => true,
            ]);

            $emp = Employee::create([
                'user_id' => $u->id,
                'department_id' => $s['dept']->id,
                'branch_id' => $s['branch']->id,
                'shift_id' => $s['shift']->id,
                'employee_code' => $s['code'],
                'nip' => $s['nip'],
                'position' => $s['position'],
                'join_date' => '2023-06-01',
                'employment_status' => 'tetap',
                'gender' => $s['gender'],
                'phone' => $s['phone'],
                'address' => $s['address'],
                'annual_leave_quota' => 12,
                'is_active' => true,
            ]);

            $employees[] = $emp;
        }

        // 6. Generate Historical Attendance Records for Past 14 Days
        $startDate = Carbon::today()->subDays(13);
        $endDate = Carbon::today();
        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            // Skip weekends
            if ($date->isWeekend()) {
                continue;
            }

            $dateStr = $date->toDateString();
            $isToday = $date->isToday();

            foreach ($employees as $idx => $emp) {
                // If today, keep Ahmad Fauzi (emp index 1) without attendance so user can test live check-in!
                if ($isToday && $emp->user->email === 'ahmad@nusantara.com') {
                    continue;
                }

                // Random variations for realism
                $seed = ($idx * 17 + $date->day) % 10;
                
                if ($seed === 8 && !$isToday) {
                    // Sick
                    Attendance::create([
                        'employee_id' => $emp->id,
                        'branch_id' => $emp->branch_id,
                        'shift_id' => $emp->shift_id,
                        'date' => $dateStr,
                        'status' => 'sick',
                        'in_notes' => 'Izin Sakit (Demam / Flu)',
                    ]);
                    continue;
                }

                if ($seed === 9 && !$isToday) {
                    // Leave / Cuti
                    Attendance::create([
                        'employee_id' => $emp->id,
                        'branch_id' => $emp->branch_id,
                        'shift_id' => $emp->shift_id,
                        'date' => $dateStr,
                        'status' => 'leave',
                        'in_notes' => 'Cuti Tahunan Pribadi',
                    ]);
                    continue;
                }

                $shiftStart = Carbon::parse($dateStr . ' ' . ($emp->shift->start_time ?? '08:00'));
                $shiftEnd = Carbon::parse($dateStr . ' ' . ($emp->shift->end_time ?? '17:00'));

                $isLate = ($seed === 3 || $seed === 7);
                $lateMins = $isLate ? rand(16, 45) : 0;
                $checkIn = (clone $shiftStart)->addMinutes($isLate ? $lateMins : -rand(5, 25));
                $checkOut = $isToday ? null : (clone $shiftEnd)->addMinutes(rand(5, 60));

                $workMins = $checkOut ? (int) $checkIn->diffInMinutes($checkOut) : 0;
                $status = $isLate ? 'late' : ($emp->shift->name === 'Fleksibel / WFH (09:00 - 18:00)' ? 'wfh' : 'present');

                $branchLat = $emp->branch->latitude;
                $branchLng = $emp->branch->longitude;

                Attendance::create([
                    'employee_id' => $emp->id,
                    'branch_id' => $emp->branch_id,
                    'shift_id' => $emp->shift_id,
                    'date' => $dateStr,
                    'check_in_at' => $checkIn,
                    'check_out_at' => $checkOut,
                    'in_latitude' => $branchLat + (rand(-10, 10) / 100000),
                    'in_longitude' => $branchLng + (rand(-10, 10) / 100000),
                    'in_distance_meters' => rand(12, 85),
                    'in_photo' => null,
                    'in_notes' => 'Absen Masuk Mobile Web GPS',
                    'out_latitude' => $checkOut ? ($branchLat + (rand(-10, 10) / 100000)) : null,
                    'out_longitude' => $checkOut ? ($branchLng + (rand(-10, 10) / 100000)) : null,
                    'out_distance_meters' => $checkOut ? rand(15, 90) : null,
                    'out_notes' => $checkOut ? 'Absen Pulang Harian' : null,
                    'status' => $status,
                    'late_minutes' => $lateMins,
                    'work_duration_minutes' => $workMins,
                    'ip_address' => '127.0.0.1',
                    'device_info' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0',
                ]);
            }
        }

        // 7. Sample Leaves (Pending & Approved)
        Leave::create([
            'employee_id' => $employees[1]->id, // Ahmad
            'type' => 'cuti',
            'start_date' => Carbon::today()->addDays(5)->toDateString(),
            'end_date' => Carbon::today()->addDays(6)->toDateString(),
            'total_days' => 2,
            'reason' => 'Keperluan urusan keluarga di kampung halaman.',
            'status' => 'pending',
        ]);

        Leave::create([
            'employee_id' => $employees[2]->id, // Siti
            'type' => 'wfh',
            'start_date' => Carbon::today()->addDays(2)->toDateString(),
            'end_date' => Carbon::today()->addDays(2)->toDateString(),
            'total_days' => 1,
            'reason' => 'Perbaikan instalasi internet rumah dan pendampingan keluarga.',
            'status' => 'pending',
        ]);

        Leave::create([
            'employee_id' => $employees[3]->id, // Dian
            'type' => 'cuti',
            'start_date' => Carbon::today()->subDays(5)->toDateString(),
            'end_date' => Carbon::today()->subDays(4)->toDateString(),
            'total_days' => 2,
            'reason' => 'Libur tahunan bersama keluarga.',
            'status' => 'approved',
            'approved_by' => $userHr->id,
            'approval_notes' => 'Disetujui. Selamat berlibur!',
            'approved_at' => Carbon::today()->subDays(6),
        ]);

        // 8. Sample Overtime
        Overtime::create([
            'employee_id' => $employees[1]->id, // Ahmad
            'date' => Carbon::today()->toDateString(),
            'start_time' => '17:30',
            'end_time' => '20:30',
            'duration_hours' => 3.0,
            'reason' => 'Deploy sprint release v2.4 dan database maintenance.',
            'task_summary' => 'Menyelesaikan modul reporting and integration tests.',
            'status' => 'pending',
        ]);

        // 9. National Holidays
        $holidays = [
            ['name' => 'Tahun Baru Masehi 2026', 'date' => '2026-01-01', 'desc' => 'Tahun Baru Masehi'],
            ['name' => 'Isra Miraj Nabi Muhammad SAW', 'date' => '2026-01-16', 'desc' => 'Hari Libur Keagamaan'],
            ['name' => 'Tahun Baru Imlek 2577 Kongzili', 'date' => '2026-02-17', 'desc' => 'Tahun Baru Imlek'],
            ['name' => 'Hari Suci Nyepi', 'date' => '2026-03-20', 'desc' => 'Tahun Baru Saka 1948'],
            ['name' => 'Hari Raya Idul Fitri 1447 H (Hari 1)', 'date' => '2026-03-21', 'desc' => 'Hari Raya Idul Fitri'],
            ['name' => 'Hari Raya Idul Fitri 1447 H (Hari 2)', 'date' => '2026-03-22', 'desc' => 'Hari Raya Idul Fitri'],
            ['name' => 'Wafat Isa Al Masih', 'date' => '2026-04-03', 'desc' => 'Jumat Agung'],
            ['name' => 'Hari Buruh Internasional', 'date' => '2026-05-01', 'desc' => 'May Day'],
            ['name' => 'Kenaikan Isa Al Masih', 'date' => '2026-05-14', 'desc' => 'Hari Kenaikan'],
            ['name' => 'Hari Lahir Pancasila', 'date' => '2026-06-01', 'desc' => 'Hari Lahir Pancasila'],
            ['name' => 'Hari Kemerdekaan RI Ke-81', 'date' => '2026-08-17', 'desc' => 'HUT RI Ke-81'],
            ['name' => 'Hari Raya Natal', 'date' => '2026-12-25', 'desc' => 'Kelahiran Yesus Kristus'],
        ];

        foreach ($holidays as $h) {
            Holiday::create([
                'name' => $h['name'],
                'date' => $h['date'],
                'description' => $h['desc'],
            ]);
        }

        AuditLog::record('SEED_DATABASE', 'Sistem absensi diinisialisasi dengan data master dan demo lengkap.');
    }
}
