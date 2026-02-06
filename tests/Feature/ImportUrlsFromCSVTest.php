<?php

use App\Models\Url;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // The seeder imports 1000 users
    $this->seed();
});

/**
 * The file has invalid headers, no rows are importable
 */
test('Import fails when the CSV structure is invalid', function () {
    $filePath = storage_path('app/private/structure_ko.csv');

    $this->artisan('import:csv', ['filename' => $filePath])
        ->expectsOutputToContain('Import summary')
        ->expectsOutputToContain('0 urls imported successfully.')
        ->assertExitCode(\Illuminate\Console\Command::SUCCESS); // The command returns SUCCESS even if there are validation failures

    expect(Url::count())->toBe(0);
});

/**
 * Test import with a file whose structure is correct but contains non-importable rows.
 */
test('Import succeeds but skips rows with invalid data', function () {
    $filePath = storage_path('app/private/structure_ok_data_erronees.csv');

    $this->artisan('import:csv', ['filename' => $filePath])
        ->expectsOutputToContain('Import summary')
        ->expectsOutputToContain('996 urls imported successfully.')
        ->expectsOutputToContain('4 rows failed validation.')
        ->assertExitCode(\Illuminate\Console\Command::SUCCESS);

    expect(Url::count())->toBe(996);
});

/**
 * Test import with a file whose structure and data are 100% importable.
 */
test('Import succeeds when the CSV structure and data are valid', function () {
    $filePath = storage_path('app/private/structure_ok_data_ok.csv');

    $this->artisan('import:csv', ['filename' => $filePath])
        ->expectsOutputToContain('1000 urls imported successfully.')
        ->assertExitCode(\Illuminate\Console\Command::SUCCESS);

    expect(Url::count())->toBe(1000);
});
