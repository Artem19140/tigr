<?php

namespace App\Http\Resources\Attempt;

use App\Http\Resources\ForeignNational\ForeignNationalResource;
use App\Modules\ExamConduct\AttemptAnnullRules;
use App\Modules\ExamConduct\AttemptSpeakingRules;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttemptConductResource extends JsonResource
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

            'foreignNational' => new ForeignNationalResource(
                $this->whenLoaded('foreignNational')
            ),

            'startedAt' => $this->started_at_local?->toIso8601String(),
            'finishedAt' => $this->finished_at_local?->toIso8601String(),
            'speakingFinishedAt' => $this->resource->speaking_finished_at,
            'speakingStartedAt' => $this->resource->speaking_started_at,
            'annulledAt' => $this->annulled_at,

            'availability' => [
                'annul' => app(AttemptAnnullRules::class)->check($this->resource)->isAvailable(),
                'speaking' => app(AttemptSpeakingRules::class)->receiving($this->resource)->isAvailable(),
            ],

            'actions' => [
                'destroy' => [
                    'url' => route('attempts.destroy', [
                        'attempt' => $this->resource,
                    ], false),
                    'disabled' => ! app(AttemptAnnullRules::class)
                        ->check($this->resource)->isAvailable(),
                ],
                'speaking' => [
                    'url' => route('attempts.speaking.show', [
                        'attempt' => $this->resource,
                    ], false),

                    'disabled' => ! app(AttemptSpeakingRules::class)
                        ->receiving($this->resource)->isAvailable(),
                ],
            ],

        ];
    }
}