<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UpdatePasswordsFromSFTP extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:updatepasswords';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update passwords from SFTP file';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $contents = Storage::disk('sftp')->allFiles(env('SFTP_ROOT'));
        $response = new StreamedResponse;
        foreach ($contents as $content) {
            if ($content == 'idm-sensitive-exports/google-students-passwords.csv') {
                Storage::disk('local')->put($content, Storage::disk('sftp')->get($content));
            }
        }
        //dd($files);
        return Command::SUCCESS;
    }
}
