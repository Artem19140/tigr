<?php

namespace App\Http\Controllers\Web\ExamConduct;

use App\Http\Resources\Exam\ExamConductResource;
use App\Models\Enrollment;
use App\Models\Exam;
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
        Exam $exam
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

        $exam->enrollments->each(function (Enrollment $enrollment) use (
            $exam
        ) {
            $enrollment->setRelation('exam', $exam);
            $enrollment->attempt?->setRelation('exam', $exam);
        });

        return Inertia::render('ExamConduct/View', [
            'exam' => new ExamConductResource($exam),
            'commentUrl' => route('exams.protocol-comments.edit', [
                'exam' => $exam,
            ], false),
            'polling' => $exam->needPolling(),
            'comment' => [
                'url' => route('exams.protocol-comments.edit', [
                    'exam' => $exam,
                ], false),
                'availability' => [
                    'disabled' => app(ProtocolCommentRules::class)->check($exam)->isNotAvailable(),
                ],
            ],
        ]);
    }

    #[Get('{exam}/protocol-comments/edit', 'exams.protocol-comments.edit')]
    public function protocolCommentEdit(Exam $exam)
    {
        return Inertia::render('ExamConduct/ProtocolComment', [
            'exam' => [
                'id' => $exam->id,
                'comment' => $exam->protocol_comment,
                'shortName' => $exam->shortName(),
                'date' => $exam->beginTimeLocal()->format('H:i d.m.Y'),
            ],

            'updateUrl' => route('exams.protocol-comments.update', [
                'exam' => $exam,
            ], false),

            'backUrl' => route('exams.conduct', [
                'exam' => $exam,
            ], false),
            'editTtlDays' => Exam::PROTOCOL_COMMENT_EDIT_TTL_DAYS,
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
