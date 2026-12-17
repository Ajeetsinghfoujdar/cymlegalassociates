<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackupPlatformCommand extends Command
{
    protected $signature = 'cyd:backup';
    protected $description = 'Create an automated JSON backup of CYM Legal Associates database tables into private storage.';

    public function handle(): int
    {
        $tables = [
            'users', 'roles', 'permissions', 'clients', 'leads', 'enquiries',
            'advocates', 'cases', 'case_updates', 'appointments', 'tasks',
            'invoices', 'payments', 'seminars', 'seminar_registrations',
            'campaigns', 'consent_records', 'audit_logs',
        ];

        $payload = ['backed_up_at' => now()->toIso8601String(), 'tables' => []];
        foreach ($tables as $table) {
            if (DB::getSchemaBuilder()->hasTable($table)) {
                $payload['tables'][$table] = DB::table($table)->get()->toArray();
            }
        }

        $filename = 'backups/cym-backup-' . now()->format('Ymd-His') . '.json';
        Storage::disk('private')->put($filename, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->info("Backup saved to private disk: {$filename}");
        return self::SUCCESS;
    }
}
