<?php

namespace App\Modules\ExamSession;

use App\Enums\TaskType;
use App\Models\Attempt;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExamSessionAttemptBuilder
{
    public function build(Attempt $attempt): Attempt
    {

        $attempt->load([
            'taskVariants' => fn (BelongsToMany  $q) => 
                $q->with([
                    'version' => fn(HasOne  $q) => $q->validAt($attempt->started_at),
                    'attemptAnswers' => fn(HasOne  $q) => $q->where('attempt_id', $attempt->id),
                    'answers' => fn (HasMany $q) => $q
                        ->with(['version' => fn(HasOne $q) => $q->validAt($attempt->started_at)])
                        ->orderBy('order'),
                ])
                ->withWhereHas('task', fn($q) => $q->where('type', '<>', TaskType::Speaking)),
            'foreignNational'
        ]);

        $attempt->taskVariants = $attempt->taskVariants->sortBy('task.order');

        return $attempt;

    }
}
