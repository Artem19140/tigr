<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'content',
    'task_variant_id',
    'valid_from',
    'valid_to'
])]

class TaskVariantVersion extends Model
{
    use HasValidPeriod;

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_to' => 'datetime'
    ];
}
