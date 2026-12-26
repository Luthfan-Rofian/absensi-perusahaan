<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\CompanySetting;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createEmployeeWithSetup(string $email = 'ahmad@test.com'): array
    {
        $branch = Branch::create([
            'name' => 'Kantor Pusat',
            'code' => 'JKT-HO',
            'latitude' => -6.198305,
            'longitude' => 106.822850,
            'radius_meters' => 200,
            'is_active' => true,
        ]);

        $dept = Department::create([
            'name' => 'IT',
            'code' => 'IT',
        ]);

        $shift = Shift::create([
            'name' => 'Regular',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'late_tolerance_minutes' => 15,
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'Ahmad Fauzi',
            'email' => $email,
            'password' => bcrypt('password123'),
            'role' => 'employee',
            'is_active' => true,
        ]);

        $employee = Employee::create([
            'user_id' => $user->id,
            'department_id' => $dept->id,
            'branch_id' => $branch->id,
            'shift_id' => $shift->id,
            'employee_code' => 'EMP-' . $user->id,
            'position' => 'Developer',
            'employment_status' => 'tetap',
            'annual_leave_quota' => 12,
            'is_active' => true,
        ]);

        return [$user, $employee, $branch, $dept, $shift];
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Presensi');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Manajemen');
    }

    public function test_employee_can_check_in_on_time_and_check_out(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 16, 7, 50, 0, 'Asia/Jakarta'));
        [$user, $employee] = $this->createEmployeeWithSetup();

        $response = $this->actingAs($user)->post('/absen-masuk', [
            'latitude' => -6.198305,
            'longitude' => 106.822850,
            'photo' => 'data:image/jpeg;base64,' . base64_encode('test-image'),
            'notes' => 'Hadir tepat waktu di kantor',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'status' => 'present',
            'late_minutes' => 0,
        ]);

        Carbon::setTestNow(Carbon::create(2026, 12, 16, 17, 15, 0, 'Asia/Jakarta'));

        $outResponse = $this->actingAs($user)->post('/absen-pulang', [
            'latitude' => -6.198305,
            'longitude' => 106.822850,
            'photo' => 'data:image/jpeg;base64,' . base64_encode('test-out-image'),
            'notes' => 'Pulang tepat waktu',
        ]);

        $outResponse->assertRedirect('/dashboard');
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'status' => 'present',
            'work_duration_minutes' => 565,
        ]);
    }

    public function test_employee_late_check_in_and_strict_geofence_rejection(): void
    {
        CompanySetting::set('strict_gps', '1');
        Carbon::setTestNow(Carbon::create(2026, 12, 16, 8, 35, 0, 'Asia/Jakarta'));
        [$user, $employee] = $this->createEmployeeWithSetup('late@test.com');

        // Outside geofence (~5 km away) should fail
        $outside = $this->actingAs($user)->post('/absen-masuk', [
            'latitude' => -6.250000,
            'longitude' => 106.850000,
            'photo' => 'data:image/jpeg;base64,' . base64_encode('test-image'),
        ]);
        $outside->assertSessionHas('error');
        $this->assertDatabaseCount('attendances', 0);

        // Inside geofence at 08:35 (tolerance 15 mins -> 20 mins late)
        $inside = $this->actingAs($user)->post('/absen-masuk', [
            'latitude' => -6.198305,
            'longitude' => 106.822850,
            'photo' => 'data:image/jpeg;base64,' . base64_encode('test-image'),
        ]);
        $inside->assertRedirect('/dashboard');
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'status' => 'late',
            'late_minutes' => 20,
        ]);
    }
}
