<?php

use App\Models\Url;
use App\Models\User;
use App\Notifications\ImportFinishedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Console\Command;

uses(RefreshDatabase::class);

beforeEach(function () {
    // The seeder imports 1000 users
    $this->seed();
});

/**
 * The file has invalid headers, no rows are importable
 */
test('Import fails when the CSV structure is invalid', function () {
    Notification::fake();

    $user = User::first();

    $filePath = storage_path('app/private/structure_ko.csv');

    $this->artisan('import:csv', [
        'filename' => $filePath,
        '--user' => $user->id,
    ])
        ->expectsOutputToContain('Import has been queued successfully.')
        ->assertExitCode(Command::SUCCESS);

    expect(Url::count())->toBe(0);

    Notification::assertSentTo($user, function (ImportFinishedNotification $notification) {
        return $notification->success === 0
            && $notification->failures === 1000
            && $notification->errors === 0;
    });
});

/**
 * Test import with a file whose structure is correct but contains non-importable rows.
 */
test('Import succeeds but skips rows with invalid data', function () {
    Notification::fake();

    $user = User::first();

    $filePath = storage_path('app/private/structure_ok_data_erronees.csv');

    $this->artisan('import:csv', [
        'filename' => $filePath,
        '--user' => $user->id,
    ])
        ->expectsOutputToContain('Import has been queued successfully.')
        ->assertExitCode(Command::SUCCESS);

    expect(Url::count())->toBe(996);

    Notification::assertSentTo($user, function (ImportFinishedNotification $notification) {
        return $notification->success === 996
            && $notification->failures === 4
            && $notification->errors === 0;
    });
});

/**
 * Test import with a file whose structure and data are 100% importable.
 */
test('Import succeeds when the CSV structure and data are valid', function () {
    Notification::fake();

    $user = User::first();

    $filePath = storage_path('app/private/structure_ok_data_ok.csv');

    $this->artisan('import:csv', [
        'filename' => $filePath,
        '--user' => $user->id,
    ])
        ->expectsOutputToContain('Import has been queued successfully.')
        ->assertExitCode(Command::SUCCESS);

    expect(Url::count())->toBe(1000);

    Notification::assertSentTo($user, function (ImportFinishedNotification $notification) {
        return $notification->success === 1000
            && $notification->failures === 0
            && $notification->errors === 0;
    });
});
