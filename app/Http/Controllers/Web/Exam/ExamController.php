<?php

namespace App\Http\Controllers\Web\Exam;

use App\Enums\BusinessCode;
use App\Enums\ExamDateOption;
use App\Enums\HttpMethod;
use App\Exceptions\BusinessException;
use App\Http\Requests\Exam\ExamIndexRequest;
use App\Http\Requests\Exam\ExamPostRequest;
use App\Http\Resources\Address\AddressResource;
use App\Http\Resources\Employee\EmployeeResource;
use App\Http\Resources\Exam\ExamEditResource;
use App\Http\Resources\Exam\ExamIndexResource;
use App\Http\Resources\Exam\ExamResource;
use App\Http\Resources\ExamType\ExamTypeResource;
use App\Models\Exam;
use App\Modules\Exam\CancelExam;
use App\Modules\Exam\CreateExam;
use App\Modules\Exam\ExamCancellRules;
use App\Modules\Exam\ExamCreateData;
use App\Modules\Exam\ExamEditRules;
use App\Modules\Exam\ExamViewBuilder;
use App\Modules\Exam\GetExams;
use App\Modules\Exam\UpdateExam;
use App\Modules\ExamDocument\ExamDocumentBuilder;
use App\Modules\Shared\Endpoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\RouteAttributes\Attributes\Delete;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Post;
use Spatie\RouteAttributes\Attributes\Put;
use Spatie\RouteAttributes\Attributes\Where;

#[Middleware('auth:web')]
#[Where('exam', '[0-9]+')]

class ExamController
{
    #[Get('exams', 'exams.index')]
    #[Authorize('viewAny', Exam::class)]
    public function index(
        ExamIndexRequest $request,
        GetExams $getExams
    ): Response {
        
        $employee = $request->user();
        $dto = $request->toDto();

        $exams = $getExams->execute(
            $dto,
            $employee
        );

        Inertia::flash([
            'filters' => $dto->toFilters(),
            'dateOptions' => array_map(fn (ExamDateOption $item) => [
                'value' => $item->value,
                'label' => $item->label(),
            ], ExamDateOption::cases()),
        ]);

        return Inertia::render('Exam/Index', [
            'exams' => ExamIndexResource::collection($exams),
            'actions' => [
                'create' => $employee->can('create', Exam::class)
                    ?   Endpoint::get(route('exams.create'))->toArray()
                    :   null,
                'index' => Endpoint::get(route('exams.index'))->toArray()
            ]
        ]);
    }

    #[Authorize('view', 'exam')]
    #[Get('exams/{exam}', 'exams.show')]
    public function show(
        Request $request,
        Exam $exam,
        ExamViewBuilder $builder
    ): Response {
        $employee = $request->user();

        $exam = $builder->execute($exam, $employee);

        return Inertia::render('Exam/View', [
            'exam' => new ExamResource($exam),
            'actions' => [
                'edit' => [
                    'url' => $employee->can('update', $exam)
                        ? route('exams.edit', [
                            'exam' => $exam,
                        ], false)
                        : null,
                    'disabled' => ! app(ExamEditRules::class)->check($exam)->available,
                ],
                'destroy' => [
                    'url' => $employee->can('delete', $exam)
                        ? route('exams.destroy', [
                            'exam' => $exam,
                        ], false)
                        : null,
                    'disabled' => ! app(ExamCancellRules::class)->check($exam)->available,
                ],
            ],
            'documents' => app(ExamDocumentBuilder::class)->build($exam, $request->user()),
            'reviewStatus' => BusinessCode::ExamOnReview->value,
            'updateCountersUrl' => $exam->session && $exam->group
                ? route('exams.update.counters', [
                    'exam' => $exam,
                ], false)
                : null,
        ]);

    }

    #[Authorize('create', Exam::class)]
    #[Post('exams', 'exams.store')]
    public function store(
        ExamPostRequest $request,
        CreateExam $createExam
    ): JsonResponse {

        $createExam->execute(
            $request->toDto(),
            $request->user()
        );

        return response()->json();
    }

    #[Get('exams/create', 'exams.create')]
    #[Authorize('create', Exam::class)]
    public function create(
        ExamCreateData $builder
    ): Response {

        $createData = $builder->execute();

        return Inertia::render('Exam/Create', [
            'addresses' => AddressResource::collection($createData['addresses']),
            'examTypes' => ExamTypeResource::collection($createData['examTypes']),
            'examiners' => EmployeeResource::collection($createData['examiners']),
            'actions' => [
                'back' => new Endpoint(
                    url: url()->previous(route('exams.index', [], false)),
                )->toArray(),
                'store' => new Endpoint(
                    url: route('exams.store', [], false),
                    method: HttpMethod::POST
                )->toArray(),
            ]
        ]);
    }

    #[Get('exams/{exam}/edit', 'exams.edit')]
    #[Authorize('update', 'exam')]
    public function edit(
        Exam $exam,
        ExamCreateData $builder
    ): Response {

        $createData = $builder->execute();
        $exam->load('examiners');

        return Inertia::render('Exam/Edit', [
            'exam' => new ExamEditResource($exam),
            'addresses' => AddressResource::collection($createData['addresses']),
            'examTypes' => ExamTypeResource::collection($createData['examTypes']),
            'examiners' => EmployeeResource::collection($createData['examiners']),
            'backUrl' => route('exams.show', [
                'exam' => $exam,
            ], false),
            'updateUrl' => route('exams.update', [
                'exam' => $exam,
            ], false),
            'actions' => [
                'back' => new Endpoint(
                    url:  route('exams.show', ['exam' => $exam]),
                )->toArray(),
                'update' => new Endpoint(
                    url: route('exams.update', ['exam' => $exam]),
                    method: HttpMethod::PUT
                )->toArray(),
            ]
        ]);
    }

    #[Put('exams/{exam}', 'exams.update')]
    #[Authorize('update', 'exam')]
    public function update(
        ExamPostRequest $request,
        Exam $exam,
        UpdateExam $updateExam
    ): RedirectResponse {

        $updateExam->execute($exam, $request->toDto());

        return redirect()->route('exams.show', [
            'exam' => $exam,
        ]);
    }

    #[Delete('exams/{exam}', 'exams.destroy')]
    #[Authorize('delete', 'exam')]
    public function destroy(
        Request $request,
        Exam $exam,
        CancelExam $cancelExam
    ): RedirectResponse {

        $request->validate([
            'reason' => ['required', 'string'],
        ]);

        $cancelExam->execute(
            $exam,
            $request->string('reason')
        );

        return redirect()->route('exams.show', [
            'exam' => $exam,
        ]);
    }

    #[Put('exams/{exam}/counters', 'exams.update.counters')]
    #[Authorize('view', 'exam')]
    public function updateCounters(
        Request $request,
        Exam $exam,
    ) {
        $request->validate([
            'session' => ['required', 'integer', 'min:1'],
            'group' => ['required', 'integer', 'min:1'],
        ]);

        if (! $exam->session || ! $exam->group) {
            throw new BusinessException(
                BusinessCode::ExamPending
            );
        }

        $exam->update([
            'session' => $request->input('session'),
            'group' => $request->input('group'),
        ]);

        return response()->noContent();
    }
}
