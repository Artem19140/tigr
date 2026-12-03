<?php

namespace App\Http\Dto;

final readonly class ForeignNationalIndexDto
{
    public function __construct(
        public ?int $id,
        public ?string $surname,
        public ?string $name,
        public ?string $patronymic,
        public ?string $passportSeries,
        public ?string $passportNumber,
        public ?int $perPage,
    ) {}

    public function toFilters()
    {
        return [
            'id' => $this->id,
            'surname' => $this->surname,
            'name' => $this->name,
            'patronymic' => $this->patronymic,
            'passportSeries' => $this->passportSeries,
            'passportNumber' => $this->passportNumber,
            'perPage' => $this->perPage,
        ];
    }
}
