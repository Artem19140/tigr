<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Answer extends Model
{
    protected $fillable = [
        'id',
        'content',
        'is_correct',
        'task_variant_id',
        'order',
        'file_path',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'content' => 'array',
    ];

    public function taskVariant(): BelongsTo
    {
        return $this->belongsTo(TaskVariant::class, 'task_variant_id');
    }

    public function versions(): HasMany 
    {
        return $this->hasMany(AnswerVersion::class);
    }
    
    public function version(): HasOne
    {
        return $this->hasOne(AnswerVersion::class);
    }
}
