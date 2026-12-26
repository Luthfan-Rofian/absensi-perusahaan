<?php

namespace Tests\Feature;

use App\Models\CompanySetting;
use App\Models\Department;
use App\Models\User;
use App\Services\BackupRestoreService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class BackupRestoreTest extends TestCase
{
    use RefreshDatabase;

    private string $tempBackupDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempBackupDir = storage_path('app/backups');
        if (is_dir($this->tempBackupDir)) {
            foreach (File::files($this->tempBackupDir) as $f) {
                if (str_contains($f->getFilename(), 'test') || str_starts_with($f->getFilename(), 'presensipro_backup_') || str_starts_with($f->getFilename(), 'auto_pre_restore_')) {
                    File::delete($f->getPathname());
                }
            }
        }
    }

    public function test_employee_cannot_access_backup_restore(): void
    {
        $employee = User::create([
            'name' => 'Staff',
            'email' => 'staff@test.com',
            'password' => bcrypt('password123'),
            'role' => 'employee',
            'is_active' => true,
        ]);

        $this->actingAs($employee)->get('/backup-restore')->assertStatus(403);
    }

    public function test_admin_can_create_download_upload_restore_and_delete_backup(): void
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        Department::create(['name' => 'Engineering', 'code' => 'ENG']);
        CompanySetting::set('company_name', 'PT Maju Jaya');
        Storage::disk('public')->put('test_media/sample.txt', 'hello-selfie');

        // 1. Page loads
        $this->actingAs($admin)->get('/backup-restore')->assertStatus(200)->assertSee('Backup &amp; Restore', false);

        // 2. Create backup
        $this->actingAs($admin)->post('/backup-restore/create')->assertRedirect('/backup-restore');

        $backups = app(BackupRestoreService::class)->listBackups();
        $this->assertNotEmpty($backups);
        $backupFile = $backups[0]['filename'];
        $backupPath = app(BackupRestoreService::class)->getBackupPath($backupFile);

        // 3. Mutate data & delete media file to simulate update/wipe
        Department::create(['name' => 'Temporary', 'code' => 'TMP']);
        Department::where('code', 'ENG')->delete();
        CompanySetting::set('company_name', 'PT Berubah');
        Storage::disk('public')->delete('test_media/sample.txt');

        $this->assertDatabaseMissing('departments', ['code' => 'ENG']);
        $this->assertFalse(Storage::disk('public')->exists('test_media/sample.txt'));

        // 4. Upload & Restore from backup zip
        $tempCopy = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'upload_' . $backupFile;
        copy($backupPath, $tempCopy);
        $uploaded = new UploadedFile($tempCopy, $backupFile, 'application/zip', null, true);

        $this->actingAs($admin)->post('/backup-restore/restore-upload', [
            'backup_file' => $uploaded,
        ])->assertRedirect('/backup-restore')->assertSessionHas('success');

        // 5. Verify original data & media file restored, temporary record removed
        $this->assertDatabaseHas('departments', ['code' => 'ENG', 'name' => 'Engineering']);
        $this->assertDatabaseMissing('departments', ['code' => 'TMP']);
        $this->assertEquals('PT Maju Jaya', CompanySetting::get('company_name'));
        $this->assertTrue(Storage::disk('public')->exists('test_media/sample.txt'));
        $this->assertEquals('hello-selfie', Storage::disk('public')->get('test_media/sample.txt'));

        // 6. Verify auto_pre_restore safety backup was created
        $afterBackups = app(BackupRestoreService::class)->listBackups();
        $hasAuto = collect($afterBackups)->contains(fn ($b) => str_starts_with($b['filename'], 'auto_pre_restore_'));
        $this->assertTrue($hasAuto);

        // 7. Download & Delete backup
        $dl = $this->actingAs($admin)->get("/backup-restore/download/{$backupFile}");
        $dl->assertStatus(200);

        $this->actingAs($admin)->delete("/backup-restore/{$backupFile}")->assertRedirect();

        // Cleanup test artifacts
        Storage::disk('public')->deleteDirectory('test_media');
        foreach (app(BackupRestoreService::class)->listBackups() as $b) {
            if (str_starts_with($b['filename'], 'auto_pre_restore_') || str_starts_with($b['filename'], 'presensipro_backup_')) {
                File::delete(app(BackupRestoreService::class)->getBackupPath($b['filename']));
            }
        }
    }

    public function test_invalid_zip_is_rejected_without_losing_data(): void
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin2@test.com',
            'password' => bcrypt('password123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        Department::create(['name' => 'Finance', 'code' => 'FIN']);

        $badZipPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'bad_backup.zip';
        $zip = new ZipArchive();
        $zip->open($badZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('hello.txt', 'not a backup');
        $zip->close();

        $uploaded = new UploadedFile($badZipPath, 'bad_backup.zip', 'application/zip', null, true);

        $this->actingAs($admin)->post('/backup-restore/restore-upload', [
            'backup_file' => $uploaded,
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('departments', ['code' => 'FIN']);
        @unlink($badZipPath);
    }
}
