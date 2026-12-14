<?php 

namespace App\Http\Controllers\Web\Report;

use Carbon\Carbon;

final readonly class FlatTableDto
{
    public function __construct(
        protected Carbon $dateFrom,
        protected Carbon $dateTo,
        protected int $examTypeId
    ){}

    public function getDateFrom(): Carbon
    {
        return $this->dateFrom;
    }

    public function getDateTo(): Carbon
    {
        return $this->dateTo;
    }

    public function getExamTypeId(): int
    {
        return $this->examTypeId;
    }
}