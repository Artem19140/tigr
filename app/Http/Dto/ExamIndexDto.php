<?php

namespace App\Http\Dto;

use Carbon\Carbon;

final readonly class ExamIndexDto
{
    public function __construct(
        public ?int $id,
        public ?int $addressId,
        public ?int $examTypeId,
        public ?Carbon $dateFrom,
        public ?Carbon $dateTo,
        public ?string $dateOption
    ) {}

    public function toFilters()
    {
        return [
            'id' => $this->id,
            'addressId' => $this->addressId,
            'examTypeId' => $this->examTypeId,
            'dateFrom' => $this->dateFrom?->format('Y-m-d'),
            'dateTo' => $this->dateTo?->format('Y-m-d'),
            'dateOption' => $this->dateOption,
        ];
    }
}
