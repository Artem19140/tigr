<?php

namespace App\Models;

use App\Enums\TaskType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamType extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
        'is_active',
        'has_speaking_tasks',
        'tasks_count',
        'need_human_review',
        'min_mark',
        'protocol_name',
        'amount_in_words',
        'duration'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'has_speaking_tasks' => 'boolean',
        'need_human_review' => 'boolean',
    ];

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(Block::class, 'exam_type_id');
    }

    public function currentVersion()
    {
        return $this->version()
            ->whereBetween(now(), [
                'valid_from',
                'valid_to'
            ]);
    }
    
    public function versions()
    {
        return $this->hasMany(ExamTypeVersion::class);
    }

    public function version()
    {
        return $this->hasOne(ExamTypeVersion::class);
    }

    public function hasSpeakingTasks(): bool
    {
        return $this->blocks()
            ->whereHas(
                'subblocks.tasks', 
                fn($q) => $q->where('type', TaskType::Speaking)
            )->exists();
    }

    public function tasksCount(): int
    {
        return Task::query()
            ->whereHas('subblock.block.examType', function($q){
                return $q->where('id', $this->id);
            })
            ->count();
    }
    public function minMark()
    {
        return $this->blocks()
            ->sum('min_mark');
    }
    
    public function needHumanReview(): bool
    {
        return Task::query()
            ->whereHas('subblock.block.examType', function($q){
                return $q->where('id', $this->id);
            })
            ->manualReview()
            ->exists();
    }
}