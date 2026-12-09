<?php

namespace App\Modules\Report;

use App\Enums\ReportType;
use App\Enums\TaskType;
use App\Events\ReportGenerated;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Support\CsvWriter;
use App\Support\TimezoneProvider;
use Carbon\Carbon;

class FlatTableGenerator
{
    public function __construct(
        protected CsvWriter $csvWriter
    ) {}

    public function execute(
        Carbon $dateFrom,
        Carbon $dateTo,
        int $examTypeId
    ) {
        $this->csvWriter->setHeaders($this->headers());
        $strNumber = 1;
        $attemptsCount = 0;
        $period = $this->getPeriod(
            $dateFrom,
            $dateTo
        );

        Attempt::query()
            ->whereHas('exam.type', 
                fn($q) => $q->where('id', $examTypeId)
            )
            
            ->with([
                'foreignNational:id',
                'exam' => fn( $q) => $q
                    ->select(['id', 'exam_type_id'])
                    ->with('type:id,level'),

                'attemptAnswers' => [
                    'taskVariant.task',
                    'answer',
                ],
            ])

            ->whereBetween('created_at', $period)

            ->whereNotNull('reviewed_at')

            ->chunkById(300, function ($attempts) use (&$strNumber, &$attemptsCount) {
                foreach ($attempts as $attempt) {
                    $attemptsCount ++;
                    $answers = $attempt->attemptAnswers
                        ->sortBy(
                            fn (AttemptAnswer $a) => $a->taskVariant->task->order
                        );

                    foreach ($answers as $answer) {
                        $taskVariant = $answer->taskVariant;
                        $task = $taskVariant?->task;

                        $answerInTable = $this->resolveAnswer(
                            $task->type,
                            $answer
                        );

                        $this->csvWriter->writeRow([
                            $strNumber,
                            $attempt->exam->level(),
                            $attempt->foreign_national_id,
                            $attempt->id,
                            $taskVariant->task->order,
                            $taskVariant->fipi_number,
                            $answerInTable,
                            $answer->mark ?? 0,
                            $attempt->total_mark,
                            $attempt->isPassed() ? 'да' : 'нет',
                        ]);
                        $strNumber ++;
                    }
                }
            });

        event(new ReportGenerated(ReportType::FlatTable, [
            'period' => [
                'from' => $dateFrom->copy()->format('d.m.Y'),
                'to' => $dateTo->copy()->format('d.m.Y'),
            ],
            'rows' => $strNumber,
            'attempts' => $attemptsCount 
        ]));
    }

    protected function headers(): array
    {
        return [
            'StrNumber',
            'Level',
            'ParticipantID',
            'HumanTestID',
            'TaskNumber',
            'TaskID',
            'Answer',
            'Mark',
            'TotalMark',
            'Resolution',
        ];
    }

    protected function getPeriod(
        Carbon $dateFrom,
        Carbon $dateTo
    ): array {
        $timeZone = TimezoneProvider::provide();

        return [
            $dateFrom->copy()->setTimezone($timeZone)->startOfDay()->utc(),
            $dateTo->copy()->setTimezone($timeZone)->endOfDay()->utc(),
        ];
    }

    protected function resolveAnswer(
        TaskType $type,
        AttemptAnswer $answer
    ): mixed{
        return match($type){
            TaskType::SingleChoice => $answer->answer['order'] ?? '',
            TaskType::SingleInput => $answer->answer,
            default => ''
        };
    }
    
}
