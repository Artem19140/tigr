<?php

namespace App\Modules\Scheduler;

use App\Models\Attempt;
use App\Modules\ExamReview\FinilizeAttemptReview;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

class CloseAbandonedAttempts
{
    public function __construct(
        protected FinilizeAttemptReview $finilizeAttemptReview
    ) {}

    public function execute(): void
    {
        $now = Carbon::now();

        Attempt::query()
            ->where('expired_at', '<', $now)
            ->where('reviewed_at', null)
            ->with(['exam.type'])
            ->whereDoesntHave('exam.type.blocks.subblocks.tasks', 
                fn (Builder $q) => $q->manualReview()
            )
            ->get()
            ->each(function (Attempt $attempt) {
                $this->close($attempt);
            });
    }

    protected function close(Attempt $attempt): void
    {
        if ($attempt->finished_at === null) {
            $attempt->finished_at = $attempt->last_activity_at;
        }

        if ($attempt->canBeAutomaticallyFinalized()) {
            $this->finilizeAttemptReview->execute($attempt);
        } else {
            Log::warning('Tries to close automatically attempt with human review by cron', [
                'attempt_id' => $attempt->id,
            ]);
        }

        $attempt->save();
    }
}
