<?php

namespace App\Console\Commands;

use App\Imports\UrlsImport;
use App\Models\ImportRun;
use App\Models\User;
use Illuminate\Console\Command;

class ImportUrlsFromCSV extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:csv
                            {filename : CSV file to import}
                            {--user=1 : User ID to notify when import finishes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import urls from CSV file';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filename = $this->argument('filename');

        if (! file_exists($filename)) {
            $this->error("File not found: $filename");
            return static::FAILURE;
        }

        $userId = (int) $this->option('user');

        $user = User::find($userId);

        if (! $user) {
            $this->error("User not found: $userId");
            return static::FAILURE;
        }

        $run = ImportRun::create([
            'user_id' => $userId,
        ]);

        $this->info("Queuing import for file: $filename");

        (new UrlsImport($user, $run))->queue($filename);

        $this->info('Import has been queued successfully.');
        $this->info("You will receive a notification email to {$user->email} once the import is complete.");

        return static::SUCCESS;
    }
}
