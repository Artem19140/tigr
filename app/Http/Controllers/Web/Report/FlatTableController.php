<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Requests\Report\FlatTableRequest;
use App\Http\Resources\ExamType\ExamTypeCompactResource;
use App\Models\ExamType;
use App\Modules\Report\FlatTableAvailabilityChecker;
use App\Modules\Report\FlatTableGenerator;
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
        protected FlatTableAvailabilityChecker $checker
    ) {}

    #[Get('flat-table/download', 'reports.flat-table.download')]
    public function download(
        FlatTableRequest $request,
        FlatTableGenerator $flatTableGenerator
    ): StreamedResponse {

        $dto = $request->toDto();

        $this->checker->execute(
            $dto
        );

        $dateFrom = $dto->getDateFrom()->copy()->format('d.m.Y');
        $dateTo = $dto->getDateTo()->copy()->format('d.m.Y');

        $fileName = "Плоская_таблица_{$dateFrom}_{$dateTo}.csv";

        return response()->streamDownload(fn () =>
            $flatTableGenerator->execute(
                $dto
            ),
            $fileName,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
    }

    #[Get('flat-table/availability', 'reports.flat-table.availability')]
    public function availability(
        FlatTableRequest $request
    ): JsonResponse {
        $dto = $request->toDto();

        $this->checker->execute(
            $dto
        );

        return response()->json([
            'redirectUrl' => route('reports.flat-table.download', [
                'dateFrom' => $dto->getDateFrom()->copy()->format('Y-m-d'),
                'dateTo' => $dto->getDateTo()->copy()->format('Y-m-d'),
                'examTypeId' => $dto->getExamTypeId()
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
