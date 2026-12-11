<?php

namespace App\Http\Controllers\Web\Report;

use Carbon\Carbon;

final readonly class FrdoDto
{
    public function __construct(
        protected string $type,
        protected Carbon $date
    ){}

    public function getType(): string 
    {
        return $this->type;
    }
    
    public function getDate(): Carbon
    {
        return $this->date;
    }
}