<?php

namespace App\Http\Controllers\Web\ExamConduct;

use App\Http\Resources\Exam\ExamConductResource;
use App\Models\Exam;
use App\Modules\Exam\ExamGoingRules;
use App\Modules\ExamConduct\ProtocolCommentRules;
use App\Modules\ExamConduct\UpdateProtocolComment;
use App\Modules\ForeignNational\NecessaryDataFilledChecker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Prefix;
use Spatie\RouteAttributes\Attributes\Put;

#[Middleware('auth:web')]
#[Authorize('conduct', 'exam')]
#[Prefix('exams')]

class ExamConductController
{
    #[Get('{exam}/conduct', 'exams.conduct')]
    public function show(
        Exam $exam,
        ExamGoingRules $goingRules,
        ProtocolCommentRules $protocolCommentRules
    ): Response {

        $exam->load([
            'enrollments' => [
                'foreignNational' => fn($q) => $q->withExists(
                    NecessaryDataFilledChecker::relationsLoadExists()
                ),
                'attempt',
            ],
            'type',
        ]);

        $exam->enrollments = $exam->enrollments
            ->sortBy('foreignNational.surname_normalized');

        $exam->loadExists([
            'attempts as active_attempts_exists' => function ($query) {
                $query->active();
            },
            'attempts',
            'enrollments',
            'enrollments as enrollments_with_no_attempts_exists' => function ($query) {
                return $query->whereDoesntHave('attempt');
            },
        ]);

        return Inertia::render('ExamConduct/View', [
            'exam' => new ExamConductResource($exam),
            'polling' => $goingRules->check($exam)->isAvailable(),
            'actions' => [
            
            ],
            'comment' => [
                'url' => route('exams.protocol-comments.update', [
                    'exam' => $exam,
                ], false),
                'availability' => [
                    'disabled' => $protocolCommentRules
                        ->check($exam)->isNotAvailable(),
                ],
            ],
        ]);
    }

    #[Put('{exam}/protocol-comments', 'exams.protocol-comments.update')]
    public function protocolCommentUpdate(
        Request $request,
        Exam $exam,
        UpdateProtocolComment $updateProtocolComment
    ): RedirectResponse {

        $request->validate([
            'protocolComment' => ['required', 'string'],
        ]);

        $updateProtocolComment->execute(
            $exam,
            $request->input('protocolComment')
        );

        Inertia::flash([
            'success' => 'Комментарий обновлен',
        ]);

        return redirect()->route('exams.conduct', [
            'exam' => $exam,
        ]);
    }
}
