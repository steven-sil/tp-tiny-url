<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportRun extends Model
{
    protected $fillable = [
        'user_id',
        'success_count',
        'failure_count',
        'error_count',
    ];
}
