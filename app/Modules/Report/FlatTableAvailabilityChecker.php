<?php

namespace App\Modules\Report;

use App\Enums\BusinessCode;
use App\Exceptions\BusinessException;
use App\Http\Controllers\Web\Report\FlatTableDto;
use App\Models\Attempt;
use App\Support\CenterTimezoneResolver;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class FlatTableAvailabilityChecker
{
    public function execute(
       FlatTableDto $dto
    ): void {
        $period = $this->getPeriod(
            $dto->getDateFrom(),
            $dto->getDateTo()
        );

        if ($this->hasNoDataFor($period, $dto->getExamTypeId())) {
            throw new BusinessException(
                BusinessCode::NoData
            );
        }
    }

    protected function getPeriod(
        Carbon $dateFrom,
        Carbon $dateTo
    ): array {
        $timeZone = CenterTimezoneResolver::resolve();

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
