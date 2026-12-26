<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShiftController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard or login
Route::get('/', fn () => redirect()->route('dashboard'));

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // ==========================================
    // EMPLOYEE SELF-SERVICE ATTENDANCE & LEAVES
    // ==========================================
    Route::get('/absen-masuk', [AttendanceController::class, 'showCheckIn'])->name('attendance.checkin');
    Route::post('/absen-masuk', [AttendanceController::class, 'processCheckIn'])->name('attendance.checkin.process');
    Route::get('/absen-pulang', [AttendanceController::class, 'showCheckOut'])->name('attendance.checkout');
    Route::post('/absen-pulang', [AttendanceController::class, 'processCheckOut'])->name('attendance.checkout.process');
    Route::get('/riwayat-absensi', [AttendanceController::class, 'myAttendance'])->name('attendance.my');

    // Leaves (Cuti / Izin / Sakit)
    Route::get('/pengajuan-cuti', [LeaveController::class, 'index'])->name('leaves.index');
    Route::post('/pengajuan-cuti', [LeaveController::class, 'store'])->name('leaves.store');
    Route::delete('/pengajuan-cuti/{leave}', [LeaveController::class, 'destroy'])->name('leaves.destroy');

    // Overtimes (Lembur)
    Route::get('/pengajuan-lembur', [OvertimeController::class, 'index'])->name('overtimes.index');
    Route::post('/pengajuan-lembur', [OvertimeController::class, 'store'])->name('overtimes.store');
    Route::delete('/pengajuan-lembur/{overtime}', [OvertimeController::class, 'destroy'])->name('overtimes.destroy');

    // ==========================================
    // MANAGEMENT (Admin, HR, & Manager)
    // ==========================================
    Route::middleware('role:super_admin,admin_hr,manager')->group(function () {
        // Attendance Monitoring
        Route::get('/kelola-absensi', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/kelola-absensi/manual', [AttendanceController::class, 'manualStore'])->name('attendance.manual');
        Route::delete('/kelola-absensi/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');

        // Leave Approvals
        Route::get('/persetujuan-cuti', [LeaveController::class, 'adminIndex'])->name('leaves.admin');
        Route::post('/persetujuan-cuti/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('/persetujuan-cuti/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');

        // Overtime Approvals
        Route::get('/persetujuan-lembur', [OvertimeController::class, 'adminIndex'])->name('overtimes.admin');
        Route::post('/persetujuan-lembur/{overtime}/approve', [OvertimeController::class, 'approve'])->name('overtimes.approve');
        Route::post('/persetujuan-lembur/{overtime}/reject', [OvertimeController::class, 'reject'])->name('overtimes.reject');

        // Reports & Recaps
        Route::get('/laporan-absensi', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan-absensi/export', [ReportController::class, 'exportCsv'])->name('reports.export');
        Route::get('/laporan-absensi/print', [ReportController::class, 'print'])->name('reports.print');
    });

    // ==========================================
    // SUPER ADMIN & HR ADMIN ONLY
    // ==========================================
    Route::middleware('role:super_admin,admin_hr')->group(function () {
        // Employees CRUD
        Route::resource('employees', EmployeeController::class);
        Route::post('/employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('employees.toggle-status');

        // Master Data
        Route::resource('departments', DepartmentController::class)->except(['create', 'show', 'edit']);
        Route::resource('branches', BranchController::class)->except(['create', 'show', 'edit']);
        Route::resource('shifts', ShiftController::class)->except(['create', 'show', 'edit']);
        Route::resource('holidays', HolidayController::class)->except(['create', 'show', 'edit']);

        // System Settings & Audit Logs
        Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/pengaturan', [SettingController::class, 'update'])->name('settings.update');

        // Backup & Restore
        Route::get('/backup-restore', [BackupController::class, 'index'])->name('backups.index');
        Route::post('/backup-restore/create', [BackupController::class, 'create'])->name('backups.create');
        Route::get('/backup-restore/download/{filename}', [BackupController::class, 'download'])->name('backups.download');
        Route::post('/backup-restore/restore-upload', [BackupController::class, 'restoreUpload'])->name('backups.restore.upload');
        Route::post('/backup-restore/restore/{filename}', [BackupController::class, 'restoreExisting'])->name('backups.restore.existing');
        Route::delete('/backup-restore/{filename}', [BackupController::class, 'destroy'])->name('backups.destroy');
    });

    // Safe public-disk media serving fallback (useful when storage symlink is unavailable on Windows)
    Route::get('/storage/{path}', function (string $path) {
        $base = realpath(storage_path('app/public'));
        $full = realpath(storage_path('app/public/' . $path));
        if (!$base || !$full || !str_starts_with($full, $base) || !is_file($full)) {
            abort(404);
        }
        return response()->file($full);
    })->where('path', '.*')->name('storage.public');
});
