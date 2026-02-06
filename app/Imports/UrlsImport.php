<?php

namespace App\Imports;

use App\Models\Url;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class UrlsImport implements ToModel, WithValidation, WithHeadingRow, SkipsOnFailure, SkipsOnError
{
    use Importable, SkipsFailures, SkipsErrors;

    protected int $successCount = 0;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row): Url
    {
        // Incremented only for successfully validated rows
        $this->successCount++;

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

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }
}
