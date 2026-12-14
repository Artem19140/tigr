<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Attributes\Fillable;

use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'amount',
    'duration',
    'exam_type_id',
    'valid_from',
    'valid_to'
])]
class ExamTypeVersion extends Model
{
    use HasValidPeriod;
    protected $casts = [
        'valid_from' => 'datetime',
        'valid_to' => 'datetime'
    ];
}
