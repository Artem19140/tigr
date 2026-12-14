<?php

namespace App\Modules\ExamDocument;

use App\Enums\ExamDocument;
use App\Events\ExamDocumentGenerated;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Block;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Subblock;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExamStatementDataBuilder
{
    public function build(
        Exam $exam
    ): array {
        $this->loadRelations($exam);
        event(new ExamDocumentGenerated($exam, ExamDocument::Statement));

        return [
            'headers' => $this->getHeaders($exam),
            'rows' => $this->getRows($exam),
        ];
    }

    public function loadRelations(Exam $exam): void
    {
        //need_versioning
        $exam->loadMissing([
            'type' => [
                'blocks' => fn (HasMany $q) => 
                    $q->orderBy('order')
                        ->with([
                            'subblocks' => fn(HasMany $q) => $q->orderBy('order')
                                ->with(['version' => fn(HasOne $q) => $q->validAt($exam->begin_time)])
                        ]),
            ], 
            'enrollments' => [
                'attempt.attemptAnswers.taskVariant.task',
                'foreignNational',
            ],
        ]);

        $exam->enrollments = $exam->enrollments
            ->sortBy('foreignNational.surname_normalized');
    }

    protected function getAttemptResultStatus(?Attempt $attempt): string
    {
        if (! $attempt) {
            return 'н/я';
        }

        if ($attempt->isAnnulled()) {
            return 'Справка';
        }

        return $attempt->isPassed() ? 'Сертификат' : 'Справка';
    }

    protected function getHeaders(Exam $exam): array
    {
        $headers = [
            [
                'label' => 'ФИО',
                'rowspan' => 2,
                'shortVersion' => true,
            ],
            [
                'label' => 'ФИО латиница',
                'rowspan' => 2,
            ],
            [
                'label' => 'Паспортные данные',
                'rowspan' => 2,
                'shortVersion' => true,
            ],
            [
                'label' => 'Гражданство',
                'rowspan' => 2,
            ],
            [
                'label' => 'Время экзамена',
                'colspan' => 2,
                'childrens' => [
                    [
                        'label' => 'Начала',
                    ],
                    [
                        'label' => 'Конца',
                    ],
                ],
            ],
        ];

        if ($exam->hasSpeaking()) {
            $headers[] = [
                'label' => 'Время устной части',
                'colspan' => 2,
                'childrens' => [
                    [
                        'label' => 'Начала',
                    ],
                    [
                        'label' => 'Конца',
                    ],
                ],
            ];
        }

        $blocksHeaders = $exam->type->blocks->map(function (Block $block) {
            
            $reportableSubblocks = $block->subblocks
                ->filter(fn(Subblock $subblock) => $subblock->minMark())
                ->map(function (Subblock $subblock) {
                    return [
                        'label' => $subblock->name,
                    ];
                });

            $hasMultipleSubblocks = $block->subblocks->count() > 1;

            if ($hasMultipleSubblocks) {
                $reportableSubblocks->push(['label' => 'Общий балл']);
            }

            return [
                'label' => $block->name,
                'childrens' => $hasMultipleSubblocks
                    ? $reportableSubblocks->values()->all()
                    : [],
                'colspan' => $hasMultipleSubblocks
                    ? $reportableSubblocks->count()
                    : 1,
                'rowspan' => $hasMultipleSubblocks ? 1 : 2,
                'shortVersion' => true,
            ];

        })->toArray();

        $resultsHeaders = [
            [
                'label' => 'Общий балл',
                'rowspan' => 2,
                'shortVersion' => true,
            ],
            [
                'label' => 'Результат (документ)',
                'rowspan' => 2,
                'shortVersion' => true,
            ],
        ];

        return [
            ...$headers, 
            ...$blocksHeaders, 
            ...$resultsHeaders
        ];
    }

    protected function getRows(Exam $exam): array
    {
        $rows = [];

        $rows = $exam->enrollments
            ->map(function (Enrollment $enrollment) use ($exam) {
                $attempt = $enrollment->attempt;

                $answers = $attempt?->attemptAnswers ?? collect();

                $answersBySubblock = $answers->groupBy(
                    fn (AttemptAnswer $answer) => $answer->taskVariant?->task?->subblock_id
                );

                $row = [
                    'fullName' => [
                        'value' => $enrollment->foreignNational->full_name,
                        'shortVersion' => true,
                    ],
                    'fullNameLatin' => [
                        'value' => $enrollment->foreignNational->full_name_latin,
                        'key' => 'fullNameLatin',
                    ],
                    'fullPassport' => [
                        'value' => $enrollment->foreignNational->full_passport,
                        'shortVersion' => true,
                    ],
                    'citizenship' => [
                        'value' => $enrollment->foreignNational->citizenship,
                    ],
                    'startedAt' => [
                        'value' => $attempt?->started_at_local?->format('H:i'),
                    ],
                    'finishedAt' => [
                        'value' => $attempt?->finished_at_local?->format('H:i'),
                    ],
                ];

                if ($exam->hasSpeaking()) {
                    $row[] = [
                        'value' => $attempt?->speaking_started_at_local?->format('H:i'),
                    ];

                    $row[] = [
                        'value' => $attempt?->speaking_finished_at_local?->format('H:i'),
                    ];
                }

                $marksByBlocks = $exam->type->blocks
                    ->map(function (Block $block) use ($answersBySubblock, $attempt) {
                        $result = [];

                        $subblocksMarks = $block->subblocks
                            ->map(function (Subblock $subblock) use ($answersBySubblock, $attempt) {
                                return [
                                    'total' => $attempt
                                        ? $answersBySubblock
                                            ->get($subblock->id, collect())
                                            ->sum('mark')
                                        : '',
  
                                    'min_mark' => $subblock->minMark(), 
                                ];
                            });

                        if ($block->subblocks->count() > 1) {
                            $result['total'] = $attempt ? $subblocksMarks->sum('total') : '';
                        }
                        //need_change
                        $result['subblocksMarks'] = $subblocksMarks
                            ->whereNotNull('min_mark')
                            ->values();

                        return $result;
                    });

                foreach ($marksByBlocks as $block) {
                    foreach ($block['subblocksMarks'] as $subblock) {
                        $row[] = [
                            'value' => $subblock['total'],
                            'shortVersion' => true,
                        ];
                    }

                    if (isset($block['total'])) {
                        $row[] = [
                            'value' => $block['total'],
                            'shortVersion' => true,
                        ];
                    }
                }

                $row = [
                    ...$row,
                    'totalMark' => [
                        'value' => $attempt ? ($attempt?->total_mark ?? 0) : '',
                        'shortVersion' => true,
                    ],
                    'result' => [
                        'value' => $this->getAttemptResultStatus($attempt),
                        'shortVersion' => true,
                    ],
                ];

                return $row;
            });

        return $rows->toArray();
    }
}
