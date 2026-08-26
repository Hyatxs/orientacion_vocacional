<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class BackupController extends Controller
{
    public function createBackup()
    {
        try {
            Artisan::call('db:backup');
            return back()->with('success', 'Backup created successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }
    public function download()
    {
        $latestBackup = $this->getLatestBackup();

        if (!$latestBackup) {
            return back()->with('error', 'No backup files found');
        }

        return response()->download($latestBackup['path'])->deleteFileAfterSend();
    }

    public static function getLatestBackup()
    {
        $backupFiles = glob(storage_path('app/backups/backup_*.sql'));

        if (empty($backupFiles)) {
            return null;
        }

        $latestFile = collect($backupFiles)
            ->sortByDesc(fn($file) => filemtime($file))
            ->first();

        return [
            'path' => $latestFile,
            'name' => basename($latestFile)
        ];
    }
}
