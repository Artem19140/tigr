<?php

namespace App\Modules\ForeignNational;

use App\Enums\BusinessCode;
use App\Exceptions\BusinessException;
use App\Http\Controllers\Web\ForeignNational\ExportDto;
use App\Models\ForeignNational;
use App\Support\CsvWriter;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Support\ActivityLogger;

class ForeignNationalExporter
{
    public function __construct(
        protected CsvWriter $csvWriter,
        protected ActivityLogger $logger
    ) {}

    public function execute(
        ExportDto $dto
    ): void {
        $this->csvWriter->setHeaders($this->headers());

        $count = 0;
        $this->baseQuery(
            $dto
        )
            ->chunkById(1000, function ($items) use (&$count) {
                foreach ($items as $i) {
                    $this->csvWriter->writeRow([
                        $i->surname,
                        $i->name,
                        $i->patronymic,
                        $i->citizenship,
                        $i->passport_series,
                        $i->passport_number,
                    ]);

                    $count++;
                }
            });

        $this->logger
            ->event('foreign-nationals-export')
            ->withProperties([
                'dateFrom' => $dto->dateFrom()->toString(), 
                'dateTo' => $dto->dateTo()->toString(),
                'citizenship' => $dto->citizenship()
            ])
            ->log('foreign-nationals-export');
    }

    public function ensureAvailable(
        ExportDto $dto
    ): void {
        $dataNotExists = ! $this->baseQuery(
            $dto
        )->exists();

        if($dataNotExists) {
            throw new BusinessException(
                BusinessCode::NoData,
                [],
                'foreign-national-export'
            );
        }
    }
    
    protected function baseQuery(
        ExportDto $dto
    ) {
        return ForeignNational::query()
            ->select([
                'id', 
                'surname', 
                'name', 
                'patronymic', 
                'citizenship', 
                'passport_series', 
                'passport_number'
            ])

            ->when($dto->citizenship(), fn (Builder $query, string $citizenship) =>
                $query->where('citizenship', $citizenship)
            )

            ->whereBetween('created_at', [$dto->dateFrom(), $dto->dateTo()]);
    }
    

    protected function headers(): array
    {
        return [
            'Фамилия',
            'Имя',
            'Отчество',
            'Гражданство',
            'Серия паспорта',
            'Номер паспорта',
        ];
    }
}
