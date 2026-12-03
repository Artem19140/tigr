<?php

namespace App\Http\Resources\Exam;

use App\Modules\ExamDocument\ExamDocumentBuilder;
use App\Support\DateTimeFormatter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isMyExams = $request->routeIs('my-exams.index');

        return [
            'id' => $this->id,
            'beginTime' => $isMyExams
                ? $this->resource->beginTimeLocal()->format('H:i')
                : DateTimeFormatter::format($this->resource->beginTimeLocal()),
            'capacity' => $this->capacity,
            'shortName' => $this->whenLoaded('type', fn () => $this->shortName()),
            'enrollmentsCount' => $this->whenCounted('enrollments_count'),
            'isCancelled' => $this->isCancelled(),
            'show' => [
                'url' => route('exams.show', [
                    'exam' => $this->resource,
                ], false),
                'method' => 'get',
            ],
            $this->mergeWhen($isMyExams, fn () => [
                'documents' => app(ExamDocumentBuilder::class)->build(
                    $this->resource,
                    $request->user()
                ),
            ]),
        ];
    }
}
