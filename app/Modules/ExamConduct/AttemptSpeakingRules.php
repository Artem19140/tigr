<?php

namespace App\Modules\ExamConduct;

use App\Enums\BusinessCode;
use App\Models\Attempt;
use App\Modules\Shared\RuleResult;

class AttemptSpeakingRules
{
    public function start(Attempt $attempt): RuleResult
    {
        $failed = $this->baseCheck($attempt);

        if ($failed) {
            return $failed;
        }

        if ($this->speakingStarted($attempt)) {
            return RuleResult::fail(
                BusinessCode::SpeakingAlreadyStarted
            );
        }

        return RuleResult::success();
    }

    public function finish(Attempt $attempt): RuleResult
    {
        $failed = $this->baseCheck($attempt);

        if ($failed) {
            return $failed;
        }

        if (! $this->speakingStarted($attempt)) {
            return RuleResult::fail(
                BusinessCode::SpeakingNotStarted
            );
        }

        if ($this->speakingFinished($attempt)) {
            return RuleResult::fail(
                BusinessCode::SpeakingAlreadyFinished
            );
        }

        return RuleResult::success();
    }

    public function receiving(Attempt $attempt): RuleResult
    {
        $failed = $this->baseCheck($attempt);

        if ($failed) {
            return $failed;
        }

        return RuleResult::success();
    }

    protected function baseCheck(Attempt $attempt): ?RuleResult
    {
        if ($this->hasNoSpeaking($attempt)) {
            return RuleResult::fail(
                BusinessCode::AttemptHasNoSpeaking
            );
        }

        if ($this->isNotToday($attempt)) {
            return RuleResult::fail(
                BusinessCode::SpeakingUnavailable
            );
        }

        if ($attempt->isAnnulled()) {
            return RuleResult::fail(
                BusinessCode::AttemptAnnulled
            );
        }

        return null;
    }

    protected function hasNoSpeaking(Attempt $attempt): bool
    {
        return ! $attempt->enrollment->exam->hasSpeaking();
    }

    protected function isNotToday(Attempt $attempt): bool
    {
        return ! $attempt->created_at->isToday();
    }

    protected function speakingStarted(Attempt $attempt): bool
    {
        return $attempt->speaking_started_at !== null;
    }

    protected function speakingFinished(Attempt $attempt): bool
    {
        return $attempt->speaking_finished_at !== null;
    }
}
