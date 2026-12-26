<?php

namespace App\Http\Controllers;

use App\Services\BackupRestoreService;
use Illuminate\Http\Request;
use Throwable;

class BackupController extends Controller
{
    public function __construct(protected BackupRestoreService $backupService)
    {
    }

    public function index()
    {
        $backups = $this->backupService->listBackups();
        return view('backups.index', compact('backups'));
    }

    public function create(Request $request)
    {
        try {
            $result = $this->backupService->createBackup();

            if ($request->boolean('download')) {
                return response()->download($result['path'], $result['filename']);
            }

            return redirect()->route('backups.index')
                ->with('success', "Backup berhasil dibuat: {$result['filename']}");
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal membuat backup: ' . $e->getMessage());
        }
    }

    public function download(string $filename)
    {
        try {
            $path = $this->backupService->getBackupPath($filename);
            return response()->download($path, basename($filename));
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function restoreUpload(Request $request)
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'mimes:zip', 'max:102400'],
        ], [
            'backup_file.required' => 'Silakan pilih file arsip backup (.zip) terlebih dahulu.',
            'backup_file.mimes' => 'Format file backup harus berupa arsip .zip yang dibuat oleh PresensiPro.',
            'backup_file.max' => 'Ukuran file backup maksimal 100 MB.',
        ]);

        try {
            $uploadedPath = $request->file('backup_file')->getRealPath();
            $result = $this->backupService->restoreFromZip($uploadedPath, true);
            $totalRecords = array_sum($result['restored_counts']);

            return redirect()->route('backups.index')
                ->with('success', "Restore berhasil! {$totalRecords} data database dan {$result['restored_files']} file media dipulihkan. Backup pengaman otomatis juga telah dibuat sebelum restore.");
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal memulihkan backup: ' . $e->getMessage());
        }
    }

    public function restoreExisting(string $filename)
    {
        try {
            $path = $this->backupService->getBackupPath($filename);
            $result = $this->backupService->restoreFromZip($path, true);
            $totalRecords = array_sum($result['restored_counts']);

            return redirect()->route('backups.index')
                ->with('success', "Restore dari {$filename} berhasil! ({$totalRecords} record database & {$result['restored_files']} file media dipulihkan).");
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal memulihkan backup: ' . $e->getMessage());
        }
    }

    public function destroy(string $filename)
    {
        try {
            $this->backupService->deleteBackup($filename);
            return back()->with('success', "File backup {$filename} berhasil dihapus.");
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
