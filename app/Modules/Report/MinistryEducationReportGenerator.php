<?php

namespace App\Modules\Report;

use App\Enums\ReportType;
use App\Events\ReportGenerated;
use App\Models\Attempt;
use App\Support\CsvWriter;
use Carbon\Carbon;

class MinistryEducationReportGenerator
{
    public function __construct(
        protected CsvWriter $csvWriter
    ) {}

    public function execute(
        Carbon $dateFrom,
        Carbon $dateTo
    ) {
        $this->csvWriter->setHeaders($this->headers());
        $this->writeRows($dateFrom, $dateTo);
        event(new ReportGenerated(ReportType::MinEducation, [
            'period' => [
                'from' => $dateFrom->format('d.m.Y'),
                'to' => $dateTo->format('d.m.Y'),
            ],
        ]));
    }

    protected function headers(): array
    {
        return [
            'Серия и номер документа, удостоверяющего личность гражданина (без пробелов)',
            'Дата проведения экзамена',
            'Статус сдачи',
            'Экзамен на уровень, соответствующий цели получения:',
        ];
    }

    protected function writeRows(
        Carbon $dateFrom,
        Carbon $dateTo
    ): void {
        Attempt::query()
            ->select([
                'id', 
                'foreign_national_id', 
                'exam_id', 
                'is_passed', 
                'annulled_at'
            ])
            
            ->whereBetween('created_at', [
                $dateFrom,
                $dateTo,
            ])

            ->with(['foreignNational', 'exam.type'])

            ->chunkById(200, function ($attempts) {
                foreach ($attempts as $attempt) {
                    $foreignNational = $attempt->foreignNational;
                    $exam = $attempt->exam;
                    $this->csvWriter->writeRow([
                        ($foreignNational->passport_series ?? '').($foreignNational->passport_number ?? ''),
                        $exam->begin_time->copy()->format('d.m.Y'),
                        $attempt->isPassed() ? 'Сдал' : 'Не сдал',
                        $exam->certificateName(),
                    ]);
                }
            });
    }
}
