<?php

namespace Tests\Feature;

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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FullSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function seedCoreUsers(): array
    {
        $branch = Branch::create([
            'name' => 'Jakarta HQ',
            'code' => 'JKT',
            'latitude' => -6.198305,
            'longitude' => 106.822850,
            'radius_meters' => 150,
            'is_active' => true,
        ]);

        $dept = Department::create([
            'name' => 'Engineering',
            'code' => 'ENG',
        ]);

        $shift = Shift::create([
            'name' => 'Regular',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'late_tolerance_minutes' => 15,
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Admin HR',
            'email' => 'hr@test.com',
            'password' => bcrypt('password123'),
            'role' => 'admin_hr',
            'is_active' => true,
        ]);

        $manager = User::create([
            'name' => 'Manager IT',
            'email' => 'manager@test.com',
            'password' => bcrypt('password123'),
            'role' => 'manager',
            'is_active' => true,
        ]);

        $staffUser = User::create([
            'name' => 'Budi Staff',
            'email' => 'budi@test.com',
            'password' => bcrypt('password123'),
            'role' => 'employee',
            'is_active' => true,
        ]);

        $staffEmp = Employee::create([
            'user_id' => $staffUser->id,
            'department_id' => $dept->id,
            'branch_id' => $branch->id,
            'shift_id' => $shift->id,
            'employee_code' => 'EMP-010',
            'position' => 'Engineer',
            'employment_status' => 'tetap',
            'annual_leave_quota' => 12,
            'is_active' => true,
        ]);

        return compact('branch', 'dept', 'shift', 'admin', 'manager', 'staffUser', 'staffEmp');
    }

    public function test_role_authorization_blocks_employee_from_admin_pages(): void
    {
        $data = $this->seedCoreUsers();
        $staff = $data['staffUser'];

        $this->actingAs($staff)->get('/employees')->assertStatus(403);
        $this->actingAs($staff)->get('/pengaturan')->assertStatus(403);
        $this->actingAs($staff)->get('/kelola-absensi')->assertStatus(403);
        $this->actingAs($staff)->get('/laporan-absensi')->assertStatus(403);
    }

    public function test_admin_can_crud_master_data_and_employees(): void
    {
        $data = $this->seedCoreUsers();
        $admin = $data['admin'];

        // Create Department
        $this->actingAs($admin)->post('/departments', [
            'name' => 'Finance',
            'code' => 'FIN',
            'description' => 'Finance Dept',
        ])->assertRedirect();
        $this->assertDatabaseHas('departments', ['code' => 'FIN']);

        // Create Branch
        $this->actingAs($admin)->post('/branches', [
            'name' => 'Bandung Hub',
            'code' => 'BDG',
            'latitude' => -6.8927,
            'longitude' => 107.6105,
            'radius_meters' => 200,
        ])->assertRedirect();
        $this->assertDatabaseHas('branches', ['code' => 'BDG']);

        // Create Shift
        $this->actingAs($admin)->post('/shifts', [
            'name' => 'Night Shift',
            'start_time' => '22:00',
            'end_time' => '06:00',
            'late_tolerance_minutes' => 15,
            'is_night_shift' => 1,
        ])->assertRedirect();
        $this->assertDatabaseHas('shifts', ['name' => 'Night Shift', 'is_night_shift' => 1]);

        // Create Holiday
        $this->actingAs($admin)->post('/holidays', [
            'name' => 'Tahun Baru',
            'date' => '2026-01-01',
        ])->assertRedirect();
        $this->assertDatabaseHas('holidays', ['date' => '2026-01-01']);

        // Create Employee
        $this->actingAs($admin)->post('/employees', [
            'name' => 'Siti Baru',
            'email' => 'siti.baru@test.com',
            'password' => 'password123',
            'role' => 'employee',
            'employee_code' => 'EMP-099',
            'position' => 'UI Designer',
            'department_id' => $data['dept']->id,
            'branch_id' => $data['branch']->id,
            'shift_id' => $data['shift']->id,
            'employment_status' => 'kontrak',
            'gender' => 'P',
            'annual_leave_quota' => 12,
        ])->assertRedirect('/employees');
        $this->assertDatabaseHas('employees', ['employee_code' => 'EMP-099']);
    }

    public function test_leave_request_and_approval_syncs_attendance(): void
    {
        $data = $this->seedCoreUsers();
        $staff = $data['staffUser'];
        $staffEmp = $data['staffEmp'];
        $manager = $data['manager'];

        $this->actingAs($staff)->post('/pengajuan-cuti', [
            'type' => 'cuti',
            'start_date' => '2026-12-21',
            'end_date' => '2026-12-22',
            'reason' => 'Acara keluarga',
        ])->assertRedirect('/pengajuan-cuti');

        $leave = Leave::first();
        $this->assertNotNull($leave);
        $this->assertEquals(2, $leave->total_days);
        $this->assertEquals('pending', $leave->status);

        $this->actingAs($manager)->post("/persetujuan-cuti/{$leave->id}/approve", [
            'approval_notes' => 'Disetujui',
        ])->assertRedirect();

        $this->assertDatabaseHas('leaves', ['id' => $leave->id, 'status' => 'approved']);
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $staffEmp->id,
            'date' => '2026-12-21',
            'status' => 'leave',
        ]);
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $staffEmp->id,
            'date' => '2026-12-22',
            'status' => 'leave',
        ]);
    }

    public function test_overtime_request_and_approval_and_reports(): void
    {
        $data = $this->seedCoreUsers();
        $staff = $data['staffUser'];
        $manager = $data['manager'];

        $this->actingAs($staff)->post('/pengajuan-lembur', [
            'date' => '2026-12-16',
            'start_time' => '17:30',
            'end_time' => '20:30',
            'reason' => 'Release deployment',
            'task_summary' => 'Fix bug and deploy',
        ])->assertRedirect('/pengajuan-lembur');

        $overtime = Overtime::first();
        $this->assertEquals(3.0, $overtime->duration_hours);

        $this->actingAs($manager)->post("/persetujuan-lembur/{$overtime->id}/approve")
            ->assertRedirect();
        $this->assertDatabaseHas('overtimes', ['id' => $overtime->id, 'status' => 'approved']);

        // Reports Index, Export CSV, Print
        $this->actingAs($manager)->get('/laporan-absensi?start_date=2026-12-01&end_date=2026-12-31')
            ->assertStatus(200)
            ->assertSee('Budi Staff');

        $csvResponse = $this->actingAs($manager)->get('/laporan-absensi/export?start_date=2026-12-01&end_date=2026-12-31');
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $csvResponse->headers->get('Content-Type'));

        $this->actingAs($manager)->get('/laporan-absensi/print?start_date=2026-12-01&end_date=2026-12-31')
            ->assertStatus(200)
            ->assertSee('LAPORAN REKAPITULASI KEHADIRAN KARYAWAN');
    }

    public function test_sanctum_rest_api_endpoints_work_end_to_end(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 16, 7, 55, 0, 'Asia/Jakarta'));
        CompanySetting::set('require_photo', '0');
        $this->seedCoreUsers();

        // Login API
        $loginRes = $this->postJson('/api/v1/auth/login', [
            'email' => 'budi@test.com',
            'password' => 'password123',
            'device_name' => 'phpunit-mobile',
        ]);
        $loginRes->assertStatus(200)->assertJsonPath('success', true);
        $token = $loginRes->json('token');

        // Profile API
        $this->withToken($token)->getJson('/api/v1/me')
            ->assertStatus(200)
            ->assertJsonPath('data.email', 'budi@test.com');

        // Today Status before Check-in
        $this->withToken($token)->getJson('/api/v1/attendance/today')
            ->assertStatus(200)
            ->assertJsonPath('data.has_checked_in', false);

        // API Check-in
        $this->withToken($token)->postJson('/api/v1/attendance/check-in', [
            'latitude' => -6.198305,
            'longitude' => 106.822850,
            'notes' => 'API Check in',
        ])->assertStatus(201)->assertJsonPath('data.status', 'present');

        // API Check-out
        Carbon::setTestNow(Carbon::create(2026, 12, 16, 17, 5, 0, 'Asia/Jakarta'));
        $this->withToken($token)->postJson('/api/v1/attendance/check-out', [
            'latitude' => -6.198305,
            'longitude' => 106.822850,
            'notes' => 'API Check out',
        ])->assertStatus(200)->assertJsonPath('success', true);

        // API Attendance History
        $this->withToken($token)->getJson('/api/v1/attendance')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        // API Logout
        $this->withToken($token)->postJson('/api/v1/auth/logout')
            ->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_all_web_pages_render_without_errors(): void
    {
        $data = $this->seedCoreUsers();
        $admin = $data['admin'];
        $staff = $data['staffUser'];
        $emp = $data['staffEmp'];

        // Admin / HR pages
        foreach ([
            '/dashboard',
            '/kelola-absensi',
            '/persetujuan-cuti',
            '/persetujuan-lembur',
            '/laporan-absensi',
            '/employees',
            '/employees/create',
            "/employees/{$emp->id}",
            "/employees/{$emp->id}/edit",
            '/departments',
            '/branches',
            '/shifts',
            '/holidays',
            '/pengaturan',
            '/backup-restore',
            '/profile',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }

        // Employee self-service pages
        foreach ([
            '/dashboard',
            '/absen-masuk',
            '/riwayat-absensi',
            '/pengajuan-cuti',
            '/pengajuan-lembur',
            '/profile',
        ] as $url) {
            $this->actingAs($staff)->get($url)->assertStatus(200);
        }
    }
}
