<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'min_mark',
    'block_id',
    'valid_from',
    'valid_to'
])]
class BlockVersion extends Model
{
    use HasValidPeriod;
    protected $casts = [
        'valid_from' => 'datetime',
        'valid_to' => 'datetime'
    ];
}
