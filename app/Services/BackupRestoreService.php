<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use ZipArchive;

class BackupRestoreService
{
    /**
     * Ordered tables respecting parent-child foreign key relationships.
     */
    private const TABLES = [
        'users',
        'departments',
        'branches',
        'shifts',
        'employees',
        'attendances',
        'leaves',
        'overtimes',
        'holidays',
        'company_settings',
        'audit_logs',
        'personal_access_tokens',
    ];

    public function backupDirectory(): string
    {
        $dir = storage_path('app/backups');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        return $dir;
    }

    /**
     * List all saved backup archives sorted newest first.
     */
    public function listBackups(): array
    {
        $dir = $this->backupDirectory();
        $files = File::files($dir);
        $backups = [];

        foreach ($files as $file) {
            if (strtolower($file->getExtension()) !== 'zip') {
                continue;
            }

            $manifest = $this->readManifestFromZip($file->getPathname());
            $backups[] = [
                'filename' => $file->getFilename(),
                'size_bytes' => $file->getSize(),
                'size_formatted' => $this->formatBytes($file->getSize()),
                'created_at' => date('Y-m-d H:i:s', $file->getMTime()),
                'manifest' => $manifest,
            ];
        }

        usort($backups, fn ($a, $b) => strcmp($b['filename'], $a['filename']));

        return $backups;
    }

    /**
     * Create a complete ZIP archive containing database JSON snapshot + public storage files.
     */
    public function createBackup(string $prefix = 'presensipro_backup'): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak tersedia.');
        }

        $filename = $prefix . '_' . date('Ymd_His') . '.zip';
        $zipPath = $this->backupDirectory() . DIRECTORY_SEPARATOR . $filename;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file arsip backup.');
        }

        $tablesData = [];
        $counts = [];

        foreach (self::TABLES as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $rows = DB::table($table)->get()->map(fn ($r) => (array) $r)->all();
            $tablesData[$table] = $rows;
            $counts[$table] = count($rows);
        }

        $manifest = [
            'app' => 'PresensiPro',
            'laravel_version' => app()->version(),
            'php_version' => PHP_VERSION,
            'db_connection' => config('database.default'),
            'created_at' => now()->toIso8601String(),
            'record_counts' => $counts,
        ];

        $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $zip->addFromString('database.json', json_encode($tablesData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Add raw SQLite file if using sqlite
        $dbPath = config('database.connections.sqlite.database');
        if (config('database.default') === 'sqlite' && $dbPath && $dbPath !== ':memory:' && is_file($dbPath)) {
            $zip->addFile($dbPath, 'raw_database.sqlite');
        }

        // Add uploaded public storage files (selfies, avatars, leave attachments)
        $publicStorage = storage_path('app/public');
        if (is_dir($publicStorage)) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($publicStorage, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($iterator as $file) {
                if (!$file->isFile()) {
                    continue;
                }
                $realFile = $file->getRealPath();
                $relative = ltrim(str_replace($publicStorage, '', $realFile), '\\/');
                $relative = str_replace('\\', '/', $relative);
                $zip->addFile($realFile, 'storage/' . $relative);
            }
        }

        $zip->close();

        AuditLog::record('BACKUP_CREATED', "Membuat arsip backup sistem: {$filename}");

        return [
            'filename' => $filename,
            'path' => $zipPath,
            'manifest' => $manifest,
        ];
    }

    /**
     * Restore database records and storage files from a backup ZIP archive.
     */
    public function restoreFromZip(string $zipPath, bool $createSafetyBackup = true): array
    {
        if (!is_file($zipPath)) {
            throw new RuntimeException('File backup tidak ditemukan.');
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            throw new RuntimeException('File backup tidak valid atau korup (bukan arsip ZIP yang sah).');
        }

        $manifestRaw = $zip->getFromName('manifest.json');
        $databaseRaw = $zip->getFromName('database.json');

        if ($manifestRaw === false || $databaseRaw === false) {
            $zip->close();
            throw new RuntimeException('Struktur arsip backup tidak valid: manifest.json atau database.json tidak ditemukan.');
        }

        $manifest = json_decode($manifestRaw, true);
        $tablesData = json_decode($databaseRaw, true);

        if (!is_array($manifest) || ($manifest['app'] ?? null) !== 'PresensiPro' || !is_array($tablesData)) {
            $zip->close();
            throw new RuntimeException('File backup bukan berasal dari sistem PresensiPro atau format JSON rusak.');
        }

        if ($createSafetyBackup) {
            $this->createBackup('auto_pre_restore');
        }

        $driver = DB::getDriverName();
        $restoredCounts = [];

        try {
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = OFF');
            } elseif ($driver === 'mysql') {
                DB::statement('SET FOREIGN_KEY_CHECKS = 0');
            }

            DB::transaction(function () use ($tablesData, $driver, &$restoredCounts) {
                // Delete in reverse order to satisfy relationships
                foreach (array_reverse(self::TABLES) as $table) {
                    if (Schema::hasTable($table)) {
                        DB::table($table)->delete();
                    }
                }

                // Insert in parent-first order, filtering to existing schema columns for forward-compatible updates
                foreach (self::TABLES as $table) {
                    if (!Schema::hasTable($table) || empty($tablesData[$table]) || !is_array($tablesData[$table])) {
                        $restoredCounts[$table] = 0;
                        continue;
                    }

                    $allowedColumns = array_flip(Schema::getColumnListing($table));
                    $rows = [];
                    $maxId = 0;

                    foreach ($tablesData[$table] as $row) {
                        if (!is_array($row)) {
                            continue;
                        }
                        $filtered = array_intersect_key($row, $allowedColumns);
                        if (isset($filtered['id']) && is_numeric($filtered['id'])) {
                            $maxId = max($maxId, (int) $filtered['id']);
                        }
                        if (!empty($filtered)) {
                            $rows[] = $filtered;
                        }
                    }

                    foreach (array_chunk($rows, 200) as $chunk) {
                        DB::table($table)->insert($chunk);
                    }

                    if ($driver === 'sqlite' && $maxId > 0 && Schema::hasTable('sqlite_sequence')) {
                        $exists = DB::table('sqlite_sequence')->where('name', $table)->exists();
                        if ($exists) {
                            DB::table('sqlite_sequence')->where('name', $table)->update(['seq' => $maxId]);
                        } else {
                            DB::table('sqlite_sequence')->insert(['name' => $table, 'seq' => $maxId]);
                        }
                    }

                    $restoredCounts[$table] = count($rows);
                }
            });
        } finally {
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = ON');
            } elseif ($driver === 'mysql') {
                DB::statement('SET FOREIGN_KEY_CHECKS = 1');
            }
        }

        // Restore storage/app/public files safely
        $publicStorage = storage_path('app/public');
        if (!File::exists($publicStorage)) {
            File::makeDirectory($publicStorage, 0755, true);
        }

        $restoredFiles = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entryName = $zip->getNameIndex($i);
            if (!str_starts_with($entryName, 'storage/') || str_ends_with($entryName, '/')) {
                continue;
            }

            $relative = substr($entryName, strlen('storage/'));
            $relative = str_replace(['\\', '..'], ['/', ''], $relative);
            $relative = ltrim($relative, '/');
            if ($relative === '') {
                continue;
            }

            $targetPath = $publicStorage . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
            $targetDir = dirname($targetPath);
            if (!File::exists($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }

            $contents = $zip->getFromIndex($i);
            if ($contents !== false) {
                file_put_contents($targetPath, $contents);
                $restoredFiles++;
            }
        }

        $zip->close();

        AuditLog::record('RESTORE_COMPLETED', 'Berhasil memulihkan backup sistem (' . array_sum($restoredCounts) . " record, {$restoredFiles} file media).");

        return [
            'manifest' => $manifest,
            'restored_counts' => $restoredCounts,
            'restored_files' => $restoredFiles,
        ];
    }

    public function getBackupPath(string $filename): string
    {
        $safe = basename($filename);
        $path = $this->backupDirectory() . DIRECTORY_SEPARATOR . $safe;

        if (!str_ends_with(strtolower($safe), '.zip') || !is_file($path)) {
            throw new RuntimeException('File backup tidak ditemukan.');
        }

        return $path;
    }

    public function deleteBackup(string $filename): void
    {
        $path = $this->getBackupPath($filename);
        File::delete($path);
        AuditLog::record('BACKUP_DELETED', "Menghapus arsip backup: {$filename}");
    }

    private function readManifestFromZip(string $zipPath): ?array
    {
        if (!class_exists(ZipArchive::class)) {
            return null;
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            return null;
        }

        $raw = $zip->getFromName('manifest.json');
        $zip->close();

        if ($raw === false) {
            return null;
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return $bytes . ' B';
    }
}
