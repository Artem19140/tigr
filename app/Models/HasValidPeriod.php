<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

trait HasValidPeriod
{
    public function scopeValidAt(Builder $query, Carbon $date): Builder
    {
        return $query
            ->where('valid_from', '<=', $date)
            ->where('valid_to', '>', $date);
    }
}