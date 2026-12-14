<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TaskVariant extends Model
{
    protected $fillable = [
        'id',
        'fipi_number',
        'content',
        'task_id',
        'is_active',
        'group_number'
    ];

    protected $casts = [
        'content' => 'array',
    ];

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'task_variant_id');
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    // public function attemptsAnswers(): HasMany{
    //     return $this->hasMany(AttemptAnswer::class, 'task_variant_id');
    // }

    public function attemptAnswers(): HasOne
    {
        return $this->hasOne(AttemptAnswer::class, 'task_variant_id');
    }

    public function versions(): HasMany 
    {
        return $this->hasMany(TaskVariantVersion::class);
    }
    
    public function version(): HasOne
    {
        return $this->hasOne(TaskVariantVersion::class);
    }
}
