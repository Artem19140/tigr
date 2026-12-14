<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'answer_id',
    'content',
    'valid_to',
    'valid_from'
])]
class AnswerVersion extends Model
{
    use HasValidPeriod;
    protected $casts = [
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
        'content' => 'array'
    ];
}
