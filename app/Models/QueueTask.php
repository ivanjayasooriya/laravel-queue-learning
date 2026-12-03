<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueTask extends Model
{
    protected $fillable = [
        'message',
        'status',
        'result',
        'error',
        'attempts',
        'simulate_failure',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'simulate_failure' => 'boolean',
            'processed_at' => 'datetime',
        ];
    }
}
