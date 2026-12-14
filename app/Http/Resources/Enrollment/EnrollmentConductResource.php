<?php

namespace App\Http\Resources\Enrollment;

use App\Http\Resources\Attempt\AttemptConductResource;
use App\Http\Resources\ForeignNational\ForeignNationalResource;
use App\Modules\Attempt\ActiveAttemptRules;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentConductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $hasActiveAttempt = app(ActiveAttemptRules::class)
            ->check($this->attempt)->isAvailable();

        return [
            'id' => $this->resource->id,
            'foreignNational' => new ForeignNationalResource($this->whenLoaded('foreignNational')),
            'attempt' => new AttemptConductResource($this->whenLoaded('attempt')),
            'actions' => [
                'recoveryCode' => [
                    'url' => $hasActiveAttempt
                        ? route('enrollments.show.recovery-codes', [
                            'enrollment' => $this->resource,
                            'exam' => $this->resource->exam_id,
                        ])
                        : null,
                ],
            ],
        ];
    }
}
