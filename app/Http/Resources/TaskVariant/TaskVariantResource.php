<?php

namespace App\Http\Resources\TaskVariant;

use App\Http\Resources\Answer\AnswerResource;
use App\Http\Resources\AttemptAnswer\AttemptAnswerResource;
use App\Modules\TaskVariant\ContentTransformer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskVariantResource extends JsonResource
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
            'content' => app(ContentTransformer::class)
                ->transform(
                    $this->content,
                    $this->attemptAnswers,
                    $request->user()
                ),

            'order' => $this->whenLoaded('task', fn () => $this->task->order),
            'type' => $this->whenLoaded('task', fn () => $this->task->type),
            'mark' => $this->whenLoaded('task', fn () => $this->task->mark),

            'answers' => AnswerResource::collection(
                $this->whenLoaded('answers')
            ),

            'attemptAnswer' => $this->whenLoaded(
                'attemptAnswers',
                fn () => new AttemptAnswerResource($this->attemptAnswers)
            ),

            'description' => $this->whenLoaded('task', fn () => $this->task->description),
            'postscriptum' => $this->whenLoaded('task', fn () => $this->task->postscriptum),

            'groupNumber' => $this->group_number,
            'fipiNumber' => $this->fipi_number,
        ];
    }
}
