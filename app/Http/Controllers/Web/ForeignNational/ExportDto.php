<?php 

namespace App\Http\Controllers\Web\ForeignNational;

use Carbon\Carbon;

final readonly class ExportDto
{
    public function __construct(
        protected Carbon $dateFrom,
        protected Carbon $dateTo,
        protected ?string $citizenship,
    ){}

    public function dateTo(): Carbon 
    {
        return $this->dateTo->copy();
    }
    
    public function dateFrom(): Carbon 
    {
        return $this->dateFrom->copy();
    }

    public function citizenship(): ?string 
    {
        return $this->citizenship;
    }
}