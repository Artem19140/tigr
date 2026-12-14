<?php

namespace App\Http\Dto;

use Carbon\Carbon;

class MinistryEducationDto
{
    public function __construct(
        public Carbon $dateFrom,
        public Carbon $dateTo,
        public bool $lastWeek
    ) {}
}
