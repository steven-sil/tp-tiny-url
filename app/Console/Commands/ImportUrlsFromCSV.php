<?php

namespace App\Console\Commands;

use App\Imports\UrlsImport;
use Illuminate\Console\Command;
use Throwable;

class ImportUrlsFromCSV extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:csv {filename : CSV file to import}';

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

        $this->info("Importing from CSV: $filename");

        $import = new UrlsImport;

        try {
            $import->import($filename);
        } catch (Throwable $t) {
            $this->error('Import failed: ' . $t->getMessage());
            return static::FAILURE;
        }

        $failures = $import->failures();
        $errors = $import->errors();

        // Validation failures
        if ($failures->isNotEmpty()) {
            $this->newLine();
            $this->warn('Validation errors:');

            $failures->each(function ($failure) {
                $this->warn(sprintf(
                    'Row %d skipped (%s)',
                    $failure->row(),
                    implode(', ', $failure->errors())
                ));
            });
        }

        // Runtime errors
        if ($errors->isNotEmpty()) {
            $this->newLine();
            $this->warn('Runtime errors:');

            $errors->each(function ($error) {
                $this->warn($error->getMessage());
            });
        }

        // Summary
        $this->newLine();
        $this->info('Import summary');
        $this->line('----------------');
        $this->info($import->getSuccessCount() . ' urls imported successfully.');
        $this->warn($failures->count() . ' rows failed validation.');
        $this->warn($errors->count() . ' rows failed due to runtime errors.');

        return static::SUCCESS;
    }
}
