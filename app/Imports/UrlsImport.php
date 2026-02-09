<?php

namespace App\Imports;

use App\Models\ImportRun;
use App\Models\Url;
use App\Models\User;
use App\Notifications\ImportFinishedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\AfterChunk;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Validators\Failure;

class UrlsImport implements
    ToModel,
    WithChunkReading,
    WithValidation,
    WithHeadingRow,
    WithEvents,
    SkipsOnFailure,
    SkipsOnError,
    ShouldQueue
{
    use Importable, SkipsFailures, SkipsErrors;

    protected int $chunkSuccess = 0;
    protected int $chunkFailures = 0;
    protected int $chunkErrors = 0;

    public function __construct(
        protected User $user,
        protected ImportRun $run
    ) {
    }

    public function onFailure(Failure ...$failures): void
    {
        $this->chunkFailures += count($failures);
    }

    public function onError(\Throwable $e): void
    {
        $this->chunkErrors++;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row): Url
    {
        // Incremented only for successfully validated rows
        $this->chunkSuccess++;

        return new Url([
            'url' => (string) $row['url'],
            'slug' => (string) $row['slug'],
            'user_id' => (int) $row['user_id'],
        ]);
    }

    public function rules(): array
    {
        return [
            'url' => ['required', 'url'],
            'slug' => ['required', 'string', 'max:255', 'unique:urls,slug'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function registerEvents(): array
    {
        return [
            AfterChunk::class => function () {
                $this->run->increment('success_count', $this->chunkSuccess);
                $this->run->increment('failure_count', $this->chunkFailures);
                $this->run->increment('error_count', $this->chunkErrors);
            },
            AfterImport::class => function () {
                $this->run->refresh();

                $this->user->notify(new ImportFinishedNotification(
                    success: $this->run->success_count,
                    failures: $this->run->failure_count,
                    errors: $this->run->error_count,
                ));
            },
        ];
    }
}
