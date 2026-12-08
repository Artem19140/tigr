<?php

namespace App\Http\Resources\Attempt;

use App\Http\Resources\ForeignNational\ForeignNationalResource;
use App\Models\Attempt;
use App\Modules\Attempt\ActiveAttemptRules;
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

    protected function filteredActions(array $actions): array
    {
        $filtered = [];

        foreach ($actions as $key => $action) {
            if (! $action['visible']) {
                continue;
            }

            $filtered[$key] = [
                'action' => $action['disabled']
                    ? null
                    : [
                        'url' => $action['url'],
                        'method' => $action['method'],
                    ],
            ];
        }

        return $filtered;
    }
    

    protected function actions(Attempt $attempt): array 
    {        

        return [
            'speaking' => [
                'visible' => $attempt->enrollment->exam->hasSpeaking(),

                'disabled' =>  app(AttemptSpeakingRules::class)
                    ->receiving($attempt)->isNotAvailable(),
                    
                'route' => fn () => [
                    'url' =>  route('attempts.speaking.show', [
                        'attempt' => $attempt,
                    ], false),
                    'method' => 'get'
                ],
                
                
            ],

            'recoveryCode' => [
                'visible' => true,
                'disabled' => app(ActiveAttemptRules::class)
                    ->check($attempt)->isNotAvailable(),
                'url' => fn () => route('enrollments.show.recovery-codes', [
                    'attempt' => $attempt->enrollment_id,
                ], false),
                'method' => 'get',
                    
            ],

            'destroy' => [
                'visible' => true,
                'disabled' => app(AttemptAnnullRules::class)
                    ->check($attempt)->isNotAvailable(),
                'url' => fn () =>  route('attempts.destroy', [
                    'attempt' => $attempt,
                ], false),
                'method' => 'delete',                
            ],
        ];
    }   
}