<?php

namespace App\Modules\ForeignNational\Dto;

use App\Models\ForeignNationalDocument;

class NecessaryDataFilledDto
{
    public function __construct(
        protected bool $needFill,
        protected array $emptyFields
    ){}

    public function needFill(): bool 
    {
        return $this->needFill;
    }

    public function emptyFields(): array 
    {
        return $this->emptyFields;
    }

    public function toArray(): array
    {
        return [
            'needFill' => $this->needFill(),
            'emptyFields' => $this->labels()
        ];
    }

    // protected function labels()
    // {
    //     return implode(', ', 
    //         array_map(fn (string $item) => $this->getLabel($item), $this->emptyFields())
    //     );
    // }

    protected function labels()
    {
        return array_map(
            fn (string $item) => $this->getLabel($item), 
            $this->emptyFields()
        );
    }

    protected function getLabel(string $key): string
    {
        return match($key){
            ForeignNationalDocument::PASSPORT => 'скан паспорта',
            ForeignNationalDocument::PASSPORT_TRANSLATE => 'скан перевода паспорта',
            'passport_number' => 'номер паспорта',
            'passport_series' => 'серия паспорта',
            default => '-'
        };
    }
}