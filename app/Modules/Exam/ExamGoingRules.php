<?php

namespace App\Modules\Exam;

use App\Enums\BusinessCode;
use App\Models\Exam;
use App\Modules\Shared\RuleResult;

class ExamGoingRules
{
    public function check(Exam $exam)
    {
        if($exam->isCancelled()){
            return RuleResult::fail(
                BusinessCode::ExamCancelled
            );
        }

        if($exam->begin_time->isFuture()){
            return RuleResult::fail(
                BusinessCode::ExamPending
            );
        }
        
        if( $exam->hasNoEnrollment()){
            return RuleResult::fail(
                BusinessCode::EnrollmentNotExists
            );
        }
    
        if(
            $exam->enrollments_with_no_attempts_exists
                &&
            ! $exam->codesTtlExpired()
        ){
            RuleResult::success();
        }
        
        if($exam->hasNoAttempts()){
            return RuleResult::fail(
                BusinessCode::AttemptsNotExists
            );
        }
        if(! $exam->hasActiveAttempts()){
            return RuleResult::fail(
                BusinessCode::ActiveAttemptsNotExists
            );
        }

        return RuleResult::success();
    }
}