<?php

namespace App\Http\Resources\Exam;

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
        return [
            'id' => $this->id,
            'beginTime' => $request->routeIs('my-exams.index') 
                ?   $this->resource->beginTimeLocal()->format('H:i')
                :   DateTimeFormatter::format($this->resource->beginTimeLocal()),
            'capacity' => $this->capacity,
            'shortName' => $this->whenLoaded('type', fn () => $this->shortName()),
            'enrollmentsCount' => $this->whenCounted('enrollments_count'),
            'show' => [
                'url' => route('exams.show', [
                    'exam' => $this->resource
                ], false),
                'method' => 'get'
            ]
        ];
    }
}
