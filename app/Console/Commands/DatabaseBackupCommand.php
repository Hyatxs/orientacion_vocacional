<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DatabaseBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a database backup';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $database = config('database.connections.mysql.database');
            $username = 'backup_user_apoed';
            $password = 'apoed_2025#USER/ANGEL';
            $host = 'localhost';

            // Corregido: Usar 'backups' en lugar de 'backup' para consistencia
            $backupPath = storage_path('app/backups');

            if (!file_exists($backupPath)) {
                mkdir($backupPath, 0755, true); // Cambiado a 0755 por seguridad
            }

            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            $fullPath = $backupPath . '/' . $filename;

            // Corregido: Usar $fullPath en lugar de $backupPath en el comando
            $command = "/opt/lampp/bin/mysqldump --user={$username} --password={$password} --host={$host} {$database} > {$fullPath}";

            exec($command, $output, $returnVar);

            if ($returnVar !== 0) {
                $this->error('Backup failed: ' . implode('\n', $output));
                return 1;
            }

            $this->info("Backup created successfully at: {$fullPath}");
            return 0;
        } catch (\Throwable $th) {
            $this->error('Error: ' . $th->getMessage());
            return 1;
        }
    }
}
