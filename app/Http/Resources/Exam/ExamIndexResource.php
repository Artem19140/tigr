<?php

namespace App\Http\Resources\Exam;

use App\Modules\ExamDocument\ExamDocumentBuilder;
use App\Modules\Shared\Endpoint;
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
        $isMyExamsRoute = $request->routeIs('my-exams.index');

        return [
            'id' => $this->id,
            'beginTime' => $isMyExamsRoute
                ? $this->resource->beginTimeLocal()->format('H:i')
                : DateTimeFormatter::format($this->resource->beginTimeLocal()),
                
            'capacity' => $this->capacity,
            'shortName' => $this->whenLoaded('type', fn () => $this->shortName()),
            'enrollmentsCount' => $this->whenCounted('enrollments_count'),
            'isCancelled' => $this->isCancelled(),

            'show' => new Endpoint(
                url: route('exams.show', [
                    'exam' => $this->resource,
                ], false)
            )->toArray(),

            $this->mergeWhen($isMyExamsRoute, fn () => [
                'documents' => app(ExamDocumentBuilder::class)->build(
                    $this->resource,
                    $request->user()
                ),
            ]),
        ];
    }
}
