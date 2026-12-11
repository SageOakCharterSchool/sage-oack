<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DatabaseBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $filename = "backup-" . Carbon::now()->format('Y-m-d') . ".gz";
        $backupPath = storage_path() . "/app/backup/" . $filename;

        // Read via config() rather than calling env() directly here: once
        // the app's config is cached (php artisan config:cache), Laravel
        // stops loading .env at runtime, and any env() call made outside a
        // config file silently returns null. config('database.backup.*')
        // was resolved from env() at cache-build time instead, so it still
        // works correctly whether or not config is cached.
        $backupConfig = config('database.backup');

        // Credentials go in a temporary MySQL option file instead of on the
        // command line: raw concatenation of the password into the shell
        // string breaks (sometimes silently) whenever it contains
        // shell-special characters, and a CLI password is also briefly
        // visible to anyone who can read the process list (`ps aux`).
        $optionFile = tempnam(sys_get_temp_dir(), 'mysqldump_');
        file_put_contents($optionFile, sprintf(
            "[client]\nuser=%s\npassword=%s\nhost=%s\n",
            $backupConfig['username'],
            $backupConfig['password'],
            $backupConfig['host']
        ));
        chmod($optionFile, 0600);

        $command = sprintf(
            'mysqldump --defaults-extra-file=%s %s | gzip > %s',
            escapeshellarg($optionFile),
            escapeshellarg($backupConfig['database']),
            escapeshellarg($backupPath)
        );

        $returnVar = NULL;
        $output = NULL;
        exec($command, $output, $returnVar);

        @unlink($optionFile);

        \Log::warning(
            'Running backup ' . date("Y-m-d H:i:s")
            . " returnVar=" . $returnVar
            . " <pre>" . print_r($output, true) . "</pre>"
        );
    }
}
