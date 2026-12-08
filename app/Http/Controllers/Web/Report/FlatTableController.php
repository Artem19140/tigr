<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Requests\Report\FlatTableRequest;
use App\Http\Resources\ExamType\ExamTypeCompactResource;
use App\Models\ExamType;
use App\Modules\Report\EnsureFlatTableAvailable;
use App\Modules\Report\FlatTableGenerator;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Livewire\Attributes\Authorize;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Prefix;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Middleware('web')]
#[Prefix('reports')]
#[Authorize('reports.flat-table')]
class FlatTableController
{
    public function __construct(
        protected EnsureFlatTableAvailable $ensureGenerationAvailable
    ) {}

    #[Get('flat-table/download', 'reports.flat-table.download')]
    public function download(
        FlatTableRequest $request,
        FlatTableGenerator $flatTableGenerator
    ): StreamedResponse {
        $dateFrom = Carbon::parse($request->validated('dateFrom'));
        $dateTo = Carbon::parse($request->validated('dateTo'));

        $this->ensureGenerationAvailable->execute(
            $dateFrom,
            $dateTo,
            $request->validated('examTypeId')
        );

        $fileName = "Плоская_таблица_{$dateFrom->format('d.m.Y')}_{$dateTo->format('d.m.Y')}.csv";

        return response()->streamDownload(function () use (
            $flatTableGenerator,
            $dateFrom,
            $dateTo,
            $request
        ) {
            $flatTableGenerator->execute(
                $dateFrom,
                $dateTo,
                $request->validated('examTypeId')
            );
        },
            $fileName,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
    }

    #[Get('flat-table/availability', 'reports.flat-table.availability')]
    public function availability(
        FlatTableRequest $request
    ): JsonResponse {
        $this->ensureGenerationAvailable->execute(
            Carbon::parse($request->input('dateFrom')),
            Carbon::parse($request->input('dateTo')),
            $request->input('examTypeId')
        );

        return response()->json([
            'redirectUrl' => route('reports.flat-table.download', [
                'dateFrom' => $request->validated('dateFrom'),
                'dateTo' => $request->validated('dateTo'),
                'examTypeId' => $request->validated('examTypeId')
            ]),
        ]);
    }

    #[Get('flat-table', 'reports.flat-table')]
    public function view(): Response
    {
        return Inertia::render('Report/FlatTable', [
            'availabilityUrl' => route('reports.flat-table.availability'),
            'examTypes' => ExamTypeCompactResource::collection(ExamType::all())
        ]);
    }
}
