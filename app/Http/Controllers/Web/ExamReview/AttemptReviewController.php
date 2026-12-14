<?php

namespace App\Http\Controllers\Web\ExamReview;

use App\Http\Resources\Attempt\AttemptReviewResource;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Modules\ExamReview\FinishManualReview;
use App\Modules\ExamReview\RateAttemptAnswer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Inertia\Inertia;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Post;
use Spatie\RouteAttributes\Attributes\Prefix;
use Spatie\RouteAttributes\Attributes\Put;
use Spatie\RouteAttributes\Attributes\ScopeBindings;

#[Middleware('auth:web')]
#[Authorize('attempts.employee-access', 'attempt')]
#[Prefix('attempts')]
class AttemptReviewController
{
    #[Get('{attempt}/review', 'attempts.review')]
    public function show(Attempt $attempt)
    {
        $attempt->load([
            'taskVariants' => fn (BelongsToMany $q) =>
                $q->whereHas('task', 
                    fn (Builder $q)  => $q->manualReview()
                )
                ->withWhereHas('attemptAnswers', 
                    fn($q) => $q->where('attempt_id', $attempt->id)
                )
                ->with([
                    'version' => fn(HasOne  $q) => $q->validAt($attempt->started_at),
                    'answers.version' => fn(HasOne  $q) => $q->validAt($attempt->started_at),
                    'task',
                ])
        ]);

        $attempt->taskVariants = $attempt
            ->taskVariants
            ->sortBy('task.order');

        return Inertia::render('ExamReview/AttemptReview', [
            'attempt' => new AttemptReviewResource($attempt),
            'finishUrl' => route('attempts.review.finish', [
                'attempt' => $attempt,
            ], false),
            'backUrl' => route('exams.review', [
                'exam' => $attempt->exam_id,
            ], false),
        ]);
    }

    #[Post('{attempt}/review/finish', 'attempts.review.finish')]
    public function finish(
        Attempt $attempt,
        FinishManualReview $finishManualReview
    ): RedirectResponse {

        $attempt = $finishManualReview
            ->execute($attempt);

        return redirect()->route('exams.review', [
            'exam' => $attempt->exam,
        ]);
    }

    #[Put('{attempt}/answers/{attempt_answer}/rate', 'attempts.answers.rate')]
    #[ScopeBindings()]
    public function rateAnswer(
        Request $request,
        Attempt $attempt,
        AttemptAnswer $attemptAnswer,
        RateAttemptAnswer $rateAttemptAnswer
    ): RedirectResponse {
        $request->validate([
            'mark' => ['required', 'integer', 'min:0'],
        ]);

        $attemptAnswer = $rateAttemptAnswer->execute(
            $attemptAnswer,
            $request->input('mark')
        );

        Inertia::flash([
            'status' => 'ok',
        ]);

        return back();
    }
}
