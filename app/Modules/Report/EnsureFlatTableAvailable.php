<?php

namespace App\Modules\Report;

use App\Enums\BusinessCode;
use App\Exceptions\BusinessException;
use App\Models\Attempt;
use App\Modules\Shared\CenterData;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class EnsureFlatTableAvailable
{
    public function execute(
        Carbon $dateFrom,
        Carbon $dateTo,
        int $examTypeId
    ): void {
        $period = $this->getPeriod(
            $dateFrom,
            $dateTo
        );

        if ($this->hasNoDataFor($period, $examTypeId)) {
            throw new BusinessException(
                BusinessCode::NoData
            );
        }
    }

    protected function getPeriod(
        Carbon $dateFrom,
        Carbon $dateTo
    ): array {
        $timeZone = CenterData::timeZone();

        $begin = $dateFrom->copy()->setTimezone(
            $timeZone
        )->startOfDay()->utc();

        $end = $dateTo->copy()->setTimezone(
            $timeZone
        )->endOfDay()->utc();

        return [
            $begin,
            $end,
        ];
    }

    protected function hasNoDataFor(array $period, int $examTypeId): bool
    {
        return ! Attempt::query()
            ->whereBetween('created_at', $period)
            ->whereNotNull('reviewed_at')
            ->whereHas('exam.type', 
                fn(Builder $q) => $q->where('id', $examTypeId)
            )
            ->exists();
    }
}
