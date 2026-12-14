<?php

namespace App\Modules\ExamReview;

use App\Models\Attempt;
use App\Modules\ExamSession\CheckPassingThresholds;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FinilizeAttemptReview
{
    public function __construct(
        protected CheckPassingThresholds $checkPassingThresholds
    ) {}

    public function execute(Attempt $attempt): Attempt
    {
        $attempt->total_mark = $attempt->attemptAnswers()->sum('mark');
        //need_versioning
        $attempt->load([
            // 'attemptAnswers' => fn(HasMany $q) => $q
            //     ->with([
            //         'taskVariant' => fn(HasOne $q) => $q
            //             ->with([
            //                 'version' => fn(HasOne $q) => $q->validAt($attempt->started_at),
            //                 'task' => fn(HasOne $q) => $q
            //                     ->with([
            //                         'subblock' => fn(HasOne $q) => $q->validAt($attempt->started_at)
            //                     ])
            //             ])
            //     ])
            // ,
            'exam.type.blocks' => fn (HasMany $q) => $q
                ->with([
                    'version' => fn (HasOne $q) => $q->validAt($attempt->started_at),
                    'subblocks.version' => fn (HasOne $q) => $q->validAt($attempt->started_at),
                ]),

            'attemptAnswers.taskVariant.task.subblock',
        ]);

        $attempt->is_passed = $this->checkPassingThresholds->execute($attempt);

        $attempt->markAsChecked();
        $attempt->save();

        return $attempt;
    }
}
